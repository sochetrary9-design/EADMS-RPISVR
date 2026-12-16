<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\StaffDocument;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\Department;
use App\Models\DocumentLog;
use App\Services\StaffPdfParserService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProfileController extends Controller
{
    /**
     * Check whether the authenticated user has HR/leadership profile management privileges.
     */
    private function isProfileManager(): bool
    {
        $role = Auth::user()?->role?->role_name;

        return in_array($role, ['admin', 'director', 'deputy_director', 'admin_staff'], true);
    }

    /**
     * Enforce HR profile management roles at controller level.
     */
    private function authorizeProfileManager(): void
    {
        if (!$this->isProfileManager()) {
            abort(403, __('You do not have permission to manage staff profiles.'));
        }
    }

    /**
     * Allow HR managers/leadership OR the profile owner themselves.
     */
    private function authorizeProfileOwnerOrManager(int $targetUserId): void
    {
        if ($this->isProfileManager() || (int) Auth::id() === $targetUserId) {
            return;
        }

        abort(403, __('You do not have permission to modify this staff profile.'));
    }

    /**
     * Validation rules shared across create, update, and quick-upload document actions.
     */
    private function staffDocumentValidationRules(bool $required = false): array
    {
        return [
            'documents'    => ($required ? 'required' : 'nullable') . '|array' . ($required ? '|min:1' : ''),
            'documents.*'  => ($required ? 'required' : 'nullable') . '|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'doc_types'    => 'nullable|array',
            'doc_types.*'  => ['nullable', Rule::in(array_keys(StaffDocument::DOC_TYPES))],
            'doc_titles'   => 'nullable|array',
            'doc_titles.*' => 'nullable|string|max:255',
        ];
    }

    /**
     * Persist uploaded categorized staff documents onto public storage and the staff_documents table.
     * Auto-fills profile fields when a CV / Profile Sheet PDF (or any PDF when $parseAnyPdf is true) is uploaded.
     *
     * @param  array<int, string>  $filledFields
     * @param  array<int, string>  $forceFields
     * @return array<int, string> Stored relative file paths for rollback cleanup on failure.
     */
    private function storeUploadedStaffDocuments(
        Request $request,
        UserProfile $profile,
        ?User $user = null,
        array &$filledFields = [],
        bool $parseAnyPdf = false,
        array $forceFields = []
    ): array {
        $files = $request->file('documents', []);
        if (!is_array($files) || count($files) === 0) {
            return [];
        }

        $types       = $request->input('doc_types', []);
        $titles      = $request->input('doc_titles', []);
        $storedPaths = [];
        $pdfsToParse = [];

        foreach ($files as $idx => $file) {
            if (!$file || !$file->isValid()) {
                continue;
            }

            $rawType = is_array($types) ? ($types[$idx] ?? 'cv_sheet') : 'cv_sheet';
            $docType = array_key_exists($rawType, StaffDocument::DOC_TYPES) ? $rawType : 'cv_sheet';

            $rawTitle      = is_array($titles) ? trim((string) ($titles[$idx] ?? '')) : '';
            $originalName  = $file->getClientOriginalName();
            $path          = $this->storeFileWithSafeUuid($file, 'staff_documents/' . $profile->profile_id, 'pdf');
            $storedPaths[] = $path;

            $document = StaffDocument::create([
                'profile_id'    => $profile->profile_id,
                'user_id'       => $profile->user_id,
                'doc_type'      => $docType,
                'title'         => $rawTitle !== '' ? $rawTitle : $originalName,
                'original_name' => $originalName,
                'file_path'     => $path,
                'mime_type'     => $file->getClientMimeType(),
                'file_size'     => $file->getSize(),
                'uploaded_by'   => Auth::id(),
            ]);

            if ($user && $document->isPdf() && ($document->doc_type === 'cv_sheet' || $parseAnyPdf)) {
                $pdfsToParse[] = [
                    'priority' => $document->doc_type === 'cv_sheet' ? 0 : 1,
                    'path'     => $path,
                    'name'     => $originalName,
                ];
            }
        }

        usort($pdfsToParse, static fn ($a, $b) => $a['priority'] <=> $b['priority']);

        foreach ($pdfsToParse as $pdfItem) {
            $filledFields = array_values(array_unique(array_merge(
                $filledFields,
                $this->autoFillFromPdfRelativePath($pdfItem['path'], $profile, $user, $pdfItem['name'], false, $forceFields)
            )));
            // Clear forced default-overrides after the first PDF has had a chance to set them
            $forceFields = [];
        }

        return $storedPaths;
    }

    /**
     * Store an uploaded file with a safe ASCII UUID filename on the public disk.
     */
    private function storeFileWithSafeUuid(UploadedFile $file, string $directory, string $fallbackExtension = 'pdf'): string
    {
        $rawExt  = (string) ($file->guessExtension() ?: $file->getClientOriginalExtension() ?: $fallbackExtension);
        $safeExt = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $rawExt) ?: $fallbackExtension);

        return $file->storeAs($directory, Str::uuid() . '.' . $safeExt, 'public');
    }

    /**
     * Parse a stored PDF file and fill profile fields on UserProfile and User.
     *
     * @param  array<int, string>  $forceFields
     * @return array<int, string>
     */
    private function autoFillFromPdfRelativePath(
        string $relativePath,
        UserProfile $profile,
        User $user,
        ?string $originalFilename = null,
        bool $overwriteExisting = false,
        array $forceFields = []
    ): array {
        if (!Storage::disk('public')->exists($relativePath)) {
            return [];
        }

        $parser = app(StaffPdfParserService::class);
        $parsed = $parser->parse(Storage::disk('public')->path($relativePath), $originalFilename ?? basename($relativePath));

        return count($parsed) > 0
            ? $parser->fillProfileFields($profile, $user, $parsed, $overwriteExisting, $forceFields)
            : [];
    }
    /**
     * Build the filtered Staff Directory query shared by index and export.
     */
    private function buildStaffDirectoryQuery(Request $request): Builder
    {
        $query = User::with(['role', 'department', 'profile'])
            ->whereHas('profile');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function (Builder $q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhereHas('profile', function (Builder $pq) use ($search) {
                      $pq->where('employee_id', 'LIKE', "%{$search}%")
                         ->orWhere('full_name_en', 'LIKE', "%{$search}%");
                  });
            });
        }

        if ($request->filled('department_id')) {
            $query->where('users.department_id', $request->input('department_id'));
        }

        return $query;
    }

    /**
     * Display a listing of the resource (Staff Directory).
     */
    public function index(Request $request)
    {
        $users       = $this->buildStaffDirectoryQuery($request)->orderBy('name')->paginate(24)->withQueryString();
        $departments = Department::orderBy(app()->getLocale() === 'en' ? 'name_en' : 'department_name')->get();

        return view('profiles.index', compact('users', 'departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorizeProfileManager();

        $usersWithoutProfile = User::doesntHave('profile')->orderBy('name')->get();
        $departments         = Department::orderBy(app()->getLocale() === 'en' ? 'name_en' : 'department_name')->get();
        $roles               = Role::orderBy('role_id')->get();
        $defaultRoleId       = Role::where('role_name', 'staff')->value('role_id') ?? $roles->first()?->role_id;

        return view('profiles.create', compact('usersWithoutProfile', 'departments', 'roles', 'defaultRoleId'));
    }

    /**
     * Store a newly created resource in storage (either linking an unlinked User or creating a new staff User directly).
     */
    public function store(Request $request)
    {
        $this->authorizeProfileManager();

        if (!$request->filled('employee_id') && $request->filled('employee_code')) {
            $request->merge(['employee_id' => $request->input('employee_code')]);
        }

        if (!$request->filled('staff_name') && $request->filled('full_name_kh')) {
            $request->merge(['staff_name' => $request->input('full_name_kh')]);
        }

        $hasSelectedExisting = $request->filled('user_id');

        $rules = array_merge([
            'employee_id'     => 'required|string|max:50|unique:user_profiles,employee_id',
            'phone'           => 'nullable|string|max:20',
            'phone_number'    => 'nullable|string|max:20',
            'address'         => 'nullable|string|max:500',
            'date_of_birth'   => 'nullable|date',
            'dob'             => 'nullable|date',
            'gender'          => ['nullable', Rule::in(['Male', 'Female', 'male', 'female', 'ប្រុស', 'ស្រី'])],
            'highest_degree'  => 'nullable|string|max:100',
            'specialization'  => 'nullable|string|max:150',
            'employment_type' => ['nullable', Rule::in(['មន្ត្រីរាជការ', 'មន្ត្រីកិច្ចសន្យា', 'គ្រូកិច្ចសន្យា', 'បុគ្គលិកអចិន្ត្រៃយ៍'])],
            'join_date'       => 'nullable|date',
            'avatar'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'cv_file'         => 'nullable|mimes:pdf|max:5120',
        ], $this->staffDocumentValidationRules());

        if ($hasSelectedExisting) {
            $rules['user_id']    = 'required|exists:users,user_id|unique:user_profiles,user_id';
            $rules['staff_name'] = 'nullable|string|max:150';
        } else {
            $rules['staff_name']    = 'required|string|max:150';
            $rules['department_id'] = 'required|exists:departments,department_id';
            $rules['role_id']       = 'nullable|exists:roles,role_id';
            $rules['role']          = 'nullable|exists:roles,role_name';
        }

        $validated = $request->validate($rules);
        $isDirect  = !$hasSelectedExisting;

        $genderProvided = !empty($validated['gender']);
        $genderRaw      = $genderProvided ? mb_strtolower(trim((string) $validated['gender']), 'UTF-8') : 'male';
        $gender         = in_array($genderRaw, ['female', 'ស្រី'], true) ? 'Female' : 'Male';
        $phone          = $validated['phone'] ?? ($validated['phone_number'] ?? null);
        $forceFields    = $genderProvided ? ['employment_type'] : ['gender', 'employment_type'];

        $profile = new UserProfile([
            'user_id'         => $isDirect ? null : (int) $validated['user_id'],
            'employee_id'     => trim((string) $validated['employee_id']),
            'phone'           => $phone,
            'address'         => $validated['address'] ?? null,
            'date_of_birth'   => $validated['date_of_birth'] ?? ($validated['dob'] ?? null),
            'gender'          => $gender,
            'highest_degree'  => $validated['highest_degree'] ?? null,
            'specialization'  => $validated['specialization'] ?? null,
            'employment_type' => $validated['employment_type'] ?? 'មន្ត្រីរាជការ',
            'join_date'       => $validated['join_date'] ?? null,
        ]);

        $storedAvatar = null;
        $storedCv = null;
        $storedDocs = [];
        $filledFields = [];

        try {
            DB::transaction(function () use ($request, $profile, $isDirect, $validated, $phone, $forceFields, &$storedAvatar, &$storedCv, &$storedDocs, &$filledFields) {
                if ($isDirect) {
                    $resolvedRoleId = !empty($validated['role_id'])
                        ? (int) $validated['role_id']
                        : (!empty($validated['role'])
                            ? (int) Role::where('role_name', $validated['role'])->value('role_id')
                            : (int) (Role::where('role_name', 'staff')->value('role_id') ?? Role::value('role_id')));

                    $user = $this->createStaffUserAccount(
                        $profile->employee_id,
                        trim((string) $validated['staff_name']),
                        (int) $validated['department_id'],
                        $resolvedRoleId,
                        $phone
                    );
                    $profile->user_id = $user->user_id;
                } else {
                    $user = User::findOrFail($profile->user_id);
                }

                if ($request->hasFile('avatar')) {
                    $storedAvatar = $request->file('avatar')->store('avatars', 'public');
                    $profile->avatar = $storedAvatar;
                    $user->avatar = $storedAvatar;
                    $user->save();
                }

                if ($request->hasFile('cv_file')) {
                    $cvFile = $request->file('cv_file');
                    $storedCv = $this->storeFileWithSafeUuid($cvFile, 'cvs', 'pdf');
                    $profile->cv_file = $storedCv;
                    $profile->cv_original_name = $cvFile->getClientOriginalName();
                }

                $profile->save();
                $storedDocs = $this->storeUploadedStaffDocuments($request, $profile, $user, $filledFields, true, $forceFields);

                if ($storedCv) {
                    $filledFields = array_values(array_unique(array_merge(
                        $filledFields,
                        $this->autoFillFromPdfRelativePath($storedCv, $profile, $user, $profile->cv_original_name, false, empty($storedDocs) ? $forceFields : [])
                    )));
                }

                DocumentLog::record(
                    Auth::id(),
                    'CREATE',
                    'user_profile',
                    null,
                    'បានបង្កើតប្រវត្តិរូបមន្ត្រី/គ្រូ អត្តលេខ៖ ' . $profile->employee_id
                );
            });
        } catch (\Throwable $e) {
            if ($storedAvatar) {
                Storage::disk('public')->delete($storedAvatar);
            }
            if ($storedCv) {
                Storage::disk('public')->delete($storedCv);
            }
            foreach ($storedDocs as $docPath) {
                Storage::disk('public')->delete($docPath);
            }
            throw $e;
        }

        $successMessage = __('Profile created successfully.');
        if (count($filledFields) > 0) {
            $successMessage .= ' (' . __('បានបំពេញទិន្នន័យស្វ័យប្រវត្តិ៖ ') . implode(', ', $filledFields) . ')';
        }

        return redirect()->route('profiles.show', $profile->user_id)->with('success', $successMessage);
    }

    /**
     * Display the specified resource.
     * Note: We use user_id as the route parameter to find the profile.
     */
    public function show($id)
    {
        $user = User::with(['role', 'department', 'profile.documents'])->findOrFail($id);
        
        if (!$user->profile) {
            return redirect()->route('profiles.create')->with('info', 'សូមបង្កើតប្រវត្តិរូបសម្រាប់មន្ត្រីនេះសិន។');
        }

        return view('profiles.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $this->authorizeProfileOwnerOrManager((int) $id);

        $user = User::with('profile.documents')->findOrFail($id);

        if (!$user->profile) {
            return redirect()->route('profiles.create')->with('info', __('Please create a profile for this staff member first.'));
        }

        return view('profiles.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $this->authorizeProfileOwnerOrManager((int) $id);

        $user = User::with('profile')->findOrFail($id);
        $profile = $user->profile;

        if (!$profile) {
            return redirect()->route('profiles.create')->with('info', __('Please create a profile for this staff member first.'));
        }

        $isManager = $this->isProfileManager();

        $validated = $request->validate(array_merge([
            'employee_id'     => [
                $isManager ? 'required' : 'nullable',
                'string',
                'max:50',
                Rule::unique('user_profiles')->ignore($profile->profile_id, 'profile_id'),
            ],
            'phone'           => 'nullable|string|max:20',
            'phone_number'    => 'nullable|string|max:20',
            'address'         => 'nullable|string|max:500',
            'date_of_birth'   => 'nullable|date',
            'dob'             => 'nullable|date',
            'gender'          => ['required', Rule::in(['Male', 'Female', 'male', 'female', 'ប្រុស', 'ស្រី'])],
            'highest_degree'  => 'nullable|string|max:100',
            'specialization'  => 'nullable|string|max:150',
            'employment_type' => ['nullable', Rule::in(['មន្ត្រីរាជការ', 'មន្ត្រីកិច្ចសន្យា', 'គ្រូកិច្ចសន្យា', 'បុគ្គលិកអចិន្ត្រៃយ៍'])],
            'join_date'       => 'nullable|date',
            'avatar'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'cv_file'         => 'nullable|mimes:pdf|max:5120',
        ], $this->staffDocumentValidationRules()));

        $genderRaw = mb_strtolower(trim((string) $validated['gender']), 'UTF-8');
        $gender    = in_array($genderRaw, ['female', 'ស្រី'], true) ? 'Female' : 'Male';

        $profile->fill([
            'employee_id'     => $isManager ? ($validated['employee_id'] ?? $profile->employee_id) : $profile->employee_id,
            'phone'           => $validated['phone'] ?? ($validated['phone_number'] ?? $profile->phone),
            'address'         => $validated['address'] ?? $profile->address,
            'date_of_birth'   => $validated['date_of_birth'] ?? ($validated['dob'] ?? $profile->date_of_birth),
            'gender'          => $gender,
            'highest_degree'  => $validated['highest_degree'] ?? $profile->highest_degree,
            'specialization'  => $validated['specialization'] ?? $profile->specialization,
            'employment_type' => $isManager ? ($validated['employment_type'] ?? $profile->employment_type ?? 'មន្ត្រីរាជការ') : ($profile->employment_type ?? 'មន្ត្រីរាជការ'),
            'join_date'       => $isManager ? ($validated['join_date'] ?? $profile->join_date) : $profile->join_date,
        ]);

        $oldAvatar = $profile->avatar;
        $oldCv = $profile->cv_file;
        $newAvatar = null;
        $newCv = null;
        $storedDocs = [];
        $filledFields = [];

        try {
            DB::transaction(function () use ($request, $user, $profile, &$newAvatar, &$newCv, &$storedDocs, &$filledFields) {
                if ($request->hasFile('avatar')) {
                    $newAvatar = $request->file('avatar')->store('avatars', 'public');
                    $profile->avatar = $newAvatar;
                    $user->avatar = $newAvatar;
                    $user->save();
                }

                if ($request->hasFile('cv_file')) {
                    $cvFile = $request->file('cv_file');
                    $newCv = $this->storeFileWithSafeUuid($cvFile, 'cvs', 'pdf');
                    $profile->cv_file = $newCv;
                    $profile->cv_original_name = $cvFile->getClientOriginalName();
                }

                $profile->save();
                $storedDocs = $this->storeUploadedStaffDocuments($request, $profile, $user, $filledFields);

                if ($newCv) {
                    $filledFields = array_values(array_unique(array_merge(
                        $filledFields,
                        $this->autoFillFromPdfRelativePath($newCv, $profile, $user, $profile->cv_original_name)
                    )));
                }

                DocumentLog::record(
                    Auth::id(),
                    'UPDATE',
                    'user_profile',
                    null,
                    'បានកែប្រែប្រវត្តិរូបមន្ត្រី/គ្រូ អត្តលេខ៖ ' . $profile->employee_id
                );
            });
        } catch (\Throwable $e) {
            if ($newAvatar) {
                Storage::disk('public')->delete($newAvatar);
            }
            if ($newCv) {
                Storage::disk('public')->delete($newCv);
            }
            foreach ($storedDocs as $docPath) {
                Storage::disk('public')->delete($docPath);
            }
            throw $e;
        }

        if ($newAvatar && $oldAvatar && $oldAvatar !== $newAvatar) {
            Storage::disk('public')->delete($oldAvatar);
        }
        if ($newCv && $oldCv && $oldCv !== $newCv) {
            Storage::disk('public')->delete($oldCv);
        }

        $successMessage = __('Profile updated successfully.');
        if (count($filledFields) > 0) {
            $successMessage .= ' (' . __('បានបំពេញទិន្នន័យស្វ័យប្រវត្តិ៖ ') . implode(', ', $filledFields) . ')';
        }

        return redirect()->route('profiles.show', $user->user_id)->with('success', $successMessage);
    }

    /**
     * Quick upload categorized profile sheets or supporting documents from profiles.show.
     */
    public function storeDocuments(Request $request, $id)
    {
        $this->authorizeProfileOwnerOrManager((int) $id);

        $user = User::with('profile')->findOrFail($id);
        $profile = $user->profile;

        if (!$profile) {
            return redirect()->route('profiles.create')->with('info', __('Please create a profile for this staff member first.'));
        }

        $request->validate($this->staffDocumentValidationRules(true));

        $storedDocs = [];
        $filledFields = [];
        try {
            DB::transaction(function () use ($request, $user, $profile, &$storedDocs, &$filledFields) {
                $storedDocs = $this->storeUploadedStaffDocuments($request, $profile, $user, $filledFields);

                if (count($storedDocs) > 0) {
                    DocumentLog::record(
                        Auth::id(),
                        'UPLOAD',
                        'staff_document',
                        null,
                        'បានបញ្ចូលឯកសារសន្លឹកប្រវត្តិរូប (' . count($storedDocs) . ' ឯកសារ) សម្រាប់អត្តលេខ៖ ' . $profile->employee_id
                    );
                }
            });
        } catch (\Throwable $e) {
            foreach ($storedDocs as $docPath) {
                Storage::disk('public')->delete($docPath);
            }
            throw $e;
        }

        $successMessage = __('Profile documents uploaded successfully.');
        if (count($filledFields) > 0) {
            $successMessage .= ' (' . __('បានបំពេញទិន្នន័យស្វ័យប្រវត្តិ៖ ') . implode(', ', $filledFields) . ')';
        }

        return redirect()
            ->route('profiles.show', $user->user_id)
            ->with('success', $successMessage);
    }

    /**
     * Manually extract structured profile fields from an existing uploaded PDF attachment.
     */
    public function extractFromDocument($id, $docId)
    {
        $this->authorizeProfileOwnerOrManager((int) $id);

        $user = User::with('profile')->findOrFail($id);
        $profile = $user->profile;

        if (!$profile) {
            return redirect()->route('profiles.create')->with('info', __('Please create a profile for this staff member first.'));
        }

        if ($docId === 'legacy') {
            abort_unless(
                $profile->cv_file
                && str_ends_with(strtolower($profile->cv_file), '.pdf')
                && Storage::disk('public')->exists($profile->cv_file),
                404
            );
            $relativePath = $profile->cv_file;
            $docName      = $profile->cv_original_name ?: basename($relativePath);
        } else {
            $document = StaffDocument::where('profile_id', $profile->profile_id)->findOrFail($docId);
            abort_unless($document->isPdf() && Storage::disk('public')->exists($document->file_path), 404);
            $relativePath = $document->file_path;
            $docName      = $document->original_name;
        }

        $filledFields = $this->autoFillFromPdfRelativePath($relativePath, $profile, $user, $docName, true);

        if (count($filledFields) > 0) {
            DocumentLog::record(
                Auth::id(),
                'UPDATE',
                'user_profile',
                null,
                'បានទាញទិន្នន័យពីឯកសារ PDF (' . $docName . ') មកជំនួស៖ ' . implode(', ', $filledFields)
            );

            return redirect()
                ->route('profiles.show', $user->user_id)
                ->with('success', __('បានទាញទិន្នន័យពី PDF ដោយស្វ័យប្រវត្តិ៖ ') . implode(', ', $filledFields));
        }

        return redirect()
            ->route('profiles.show', $user->user_id)
            ->with('info', __('មិនមានប្រអប់ទិន្នន័យទំនេរថ្មី ឬមិនអាចអានអត្ថបទពីឯកសារ PDF នេះបានទេ។'));
    }

    /**
     * Reset optional profile fields back to null before re-importing from a corrected PDF (HR/admins only).
     */
    public function clearFields($id)
    {
        $this->authorizeProfileManager();

        $user = User::with('profile')->findOrFail($id);
        $profile = $user->profile;

        if (!$profile) {
            return redirect()->route('profiles.create')->with('info', __('Please create a profile for this staff member first.'));
        }

        DB::transaction(function () use ($user, $profile) {
            $profile->update([
                'date_of_birth'  => null,
                'phone'          => null,
                'full_name_en'   => null,
                'highest_degree' => null,
                'specialization' => null,
                'join_date'      => null,
            ]);

            $user->update([
                'position' => null,
            ]);

            DocumentLog::record(
                Auth::id(),
                'UPDATE',
                'user_profile',
                null,
                'បានសម្អាតទិន្នន័យប្រវត្តិរូប អត្តលេខ៖ ' . $profile->employee_id
            );
        });

        return redirect()
            ->route('profiles.show', $user->user_id)
            ->with('success', __('បានសម្អាតទិន្នន័យប្រវត្តិរូបរួចរាល់។'));
    }

    /**
     * Resolve which configured disk holds the given relative file path.
     */
    private function resolveStorageDisk(?string $relativePath): ?string
    {
        if (!$relativePath) {
            return null;
        }

        foreach (['public', 'local'] as $disk) {
            if (Storage::disk($disk)->exists($relativePath)) {
                return $disk;
            }
        }

        return null;
    }

    /**
     * Return a clean JSON or lightweight HTML 404 response suitable for iframe preview contexts.
     */
    private function missingFileResponse(Request $request)
    {
        $message = __('Requested document was not found on storage.');

        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 404);
        }

        $html = '<!DOCTYPE html><html lang="km"><head><meta charset="utf-8"><title>404</title></head>'
            . '<body style="margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;font-family:system-ui,-apple-system,sans-serif;background:#f8fafc;color:#334155;">'
            . '<div style="text-align:center;padding:24px;max-width:420px;">'
            . '<p style="margin:0 0 6px;font-size:15px;font-weight:600;color:#0f172a;">404 — Not Found</p>'
            . '<p style="margin:0;font-size:13px;color:#64748b;">' . e($message) . '</p>'
            . '</div></body></html>';

        return response($html, 404, [
            'Content-Type'    => 'text/html; charset=UTF-8',
            'X-Frame-Options' => 'SAMEORIGIN',
        ]);
    }

    /**
     * Sanitize a display filename for safe HTTP header usage while preserving Unicode characters.
     */
    private function sanitizeDownloadFilename(?string $originalName, string $relativePath): string
    {
        $cleaned = preg_replace('/[\x00-\x1F\x7F\/\\\\"]+/', '_', trim((string) $originalName));

        return $cleaned !== null && $cleaned !== '' ? $cleaned : basename($relativePath);
    }

    /**
     * Stream a stored file inline with encoded UTF-8 Content-Disposition and same-origin framing headers.
     */
    private function serveInlinePreview(Request $request, ?string $relativePath, ?string $originalName, bool $forcePdf = false)
    {
        $disk = $this->resolveStorageDisk($relativePath);
        if (!$disk || !$relativePath) {
            return $this->missingFileResponse($request);
        }

        $fullPath    = Storage::disk($disk)->path($relativePath);
        $safeName    = $this->sanitizeDownloadFilename($originalName, $relativePath);
        $encodedName = rawurlencode($safeName);

        $isPdf = $forcePdf
            || strtolower(pathinfo($relativePath, PATHINFO_EXTENSION)) === 'pdf'
            || strtolower(pathinfo($safeName, PATHINFO_EXTENSION)) === 'pdf';

        $contentType = $isPdf
            ? 'application/pdf'
            : (Storage::disk($disk)->mimeType($relativePath) ?: 'application/octet-stream');

        return response()->file($fullPath, [
            'Content-Type'        => $contentType,
            'Content-Disposition' => 'inline; filename="' . $encodedName . '"; filename*=UTF-8\'\'' . $encodedName,
            'X-Frame-Options'     => 'SAMEORIGIN',
            'Cache-Control'       => 'private, max-age=0, must-revalidate',
        ]);
    }

    /**
     * Force-download a stored file with its original UTF-8 filename.
     */
    private function serveDownload(Request $request, ?string $relativePath, ?string $originalName)
    {
        $disk = $this->resolveStorageDisk($relativePath);
        if (!$disk || !$relativePath) {
            return $this->missingFileResponse($request);
        }

        $fullPath = Storage::disk($disk)->path($relativePath);
        if (!is_file($fullPath)) {
            return $this->missingFileResponse($request);
        }

        $cleanName     = $this->sanitizeDownloadFilename($originalName, $relativePath);
        $encodedUtf8   = rawurlencode($cleanName);
        $ext           = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION) ?: pathinfo($cleanName, PATHINFO_EXTENSION) ?: 'pdf');
        $asciiFallback = 'document.' . $ext;

        $isPdf = $ext === 'pdf' || strtolower(pathinfo($cleanName, PATHINFO_EXTENSION)) === 'pdf';
        $contentType = $isPdf
            ? 'application/pdf'
            : (@mime_content_type($fullPath) ?: (Storage::disk($disk)->mimeType($relativePath) ?: 'application/octet-stream'));

        while (ob_get_level() > 0) {
            @ob_end_clean();
        }

        $disposition = "attachment; filename=\"{$asciiFallback}\"; filename*=UTF-8''{$encodedUtf8}";

        $response = response()->download($fullPath, $asciiFallback, [
            'Content-Type'           => $contentType,
            'Content-Disposition'    => $disposition,
            'X-Content-Type-Options' => 'nosniff',
        ]);

        // ResponseFactory::download() calls setContentDisposition() with $asciiFallback, which strips filename*=UTF-8''.
        $response->headers->set('Content-Disposition', $disposition);

        return $response;
    }

    /**
     * Stream the staff profile CV PDF inline for modal preview.
     */
    public function previewCv(Request $request, $id)
    {
        $user    = User::with('profile')->find($id);
        $profile = $user?->profile;

        if (!$profile || !$profile->cv_file) {
            return $this->missingFileResponse($request);
        }

        return $this->serveInlinePreview($request, $profile->cv_file, $profile->cv_original_name, true);
    }

    /**
     * Download the staff profile CV PDF with its original filename.
     */
    public function downloadCv(Request $request, $id)
    {
        $user    = User::with('profile')->find($id);
        $profile = $user?->profile;

        if (!$profile || !$profile->cv_file) {
            return $this->missingFileResponse($request);
        }

        return $this->serveDownload($request, $profile->cv_file, $profile->cv_original_name);
    }

    /**
     * Stream an uploaded staff document inline for preview in modal.
     */
    public function previewDocument(Request $request, $id, $docId)
    {
        $user    = User::with('profile')->find($id);
        $profile = $user?->profile;
        if (!$profile) {
            return $this->missingFileResponse($request);
        }

        $document = StaffDocument::where('profile_id', $profile->profile_id)->find($docId);
        if (!$document) {
            return $this->missingFileResponse($request);
        }

        return $this->serveInlinePreview($request, $document->file_path, $document->original_name, $document->isPdf());
    }

    /**
     * Download an uploaded staff document with its original filename.
     */
    public function downloadDocument(Request $request, $id, $docId)
    {
        $user    = User::with('profile')->find($id);
        $profile = $user?->profile;
        if (!$profile) {
            return $this->missingFileResponse($request);
        }

        $document = StaffDocument::where('profile_id', $profile->profile_id)->find($docId);
        if (!$document) {
            return $this->missingFileResponse($request);
        }

        return $this->serveDownload($request, $document->file_path, $document->original_name);
    }

    /**
     * Delete a categorized staff document attachment (manager or profile owner).
     */
    public function destroyDocument($id, $docId)
    {
        $this->authorizeProfileOwnerOrManager((int) $id);

        $user = User::with('profile')->findOrFail($id);
        $profile = $user->profile;
        abort_unless($profile, 404);

        $document = StaffDocument::where('profile_id', $profile->profile_id)->findOrFail($docId);
        $filePath = $document->file_path;
        $fileName = $document->original_name;

        $document->delete();

        if ($filePath) {
            Storage::disk('public')->delete($filePath);
        }

        DocumentLog::record(
            Auth::id(),
            'DELETE',
            'staff_document',
            null,
            'បានលុបឯកសារសន្លឹកប្រវត្តិរូប៖ ' . $fileName . ' (អត្តលេខ៖ ' . $profile->employee_id . ')'
        );

        return redirect()
            ->route('profiles.show', $user->user_id)
            ->with('success', __('Document deleted successfully.'));
    }

    /**
     * Remove the specified staff profile safely (admin only).
     */
    public function destroy($id)
    {
        if (Auth::user()?->role?->role_name !== 'admin') {
            abort(403, __('Only system administrators can delete staff profiles.'));
        }

        $user = User::with('profile.documents')->findOrFail($id);
        $profile = $user->profile;

        if (!$profile) {
            return redirect()->route('profiles.index')->with('warning', __('Profile not found.'));
        }

        try {
            $avatar = $profile->avatar;
            $cvFile = $profile->cv_file;
            $docFiles = $profile->documents->pluck('file_path')->filter()->all();
            $profile->delete();

            if ($avatar) {
                Storage::disk('public')->delete($avatar);
            }
            if ($cvFile) {
                Storage::disk('public')->delete($cvFile);
            }
            foreach ($docFiles as $docPath) {
                Storage::disk('public')->delete($docPath);
            }
        } catch (QueryException $e) {
            return back()->with('error', __('Cannot delete this profile because it is referenced by other records.'));
        }

        return redirect()->route('profiles.index')->with('success', __('Profile deleted successfully.'));
    }

    /**
     * Export filtered Staff Profiles as UTF-8 BOM CSV for Microsoft Excel and record EXPORT audit log.
     */
    public function export(Request $request): StreamedResponse
    {
        $this->authorizeProfileManager();

        $query = $this->buildStaffDirectoryQuery($request)->orderBy('name');
        $count = (clone $query)->count();

        DocumentLog::record(
            Auth::id(),
            'EXPORT',
            'user_profile',
            null,
            'បាននាំចេញបញ្ជីប្រវត្តិរូបមន្ត្រី និងគ្រូជា Excel/CSV (' . $count . ' រូប)'
        );

        $filename = 'eadms-staff-profiles-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'employee_code',
                'full_name_kh',
                'full_name_en',
                'gender',
                'position',
                'department_name',
                'phone',
                'email',
                'rank_or_grade',
                'date_of_birth',
            ]);

            $sanitizeCell = static function ($value): string {
                $str = (string) ($value ?? '');
                if ($str !== '' && in_array($str[0], ['=', '+', '-', '@'], true)) {
                    return "'" . $str;
                }
                return $str;
            };

            $query->chunk(200, function ($rows) use ($handle, $sanitizeCell) {
                foreach ($rows as $user) {
                    $profile = $user->profile;
                    fputcsv($handle, [
                        $sanitizeCell($profile?->employee_id ?? ''),
                        $sanitizeCell($user->name ?? ''),
                        $sanitizeCell($profile?->full_name_en ?? ''),
                        $sanitizeCell($profile?->gender ?? ''),
                        $sanitizeCell($user->position ?? ''),
                        $sanitizeCell($user->department?->localized_name ?? ''),
                        $sanitizeCell($profile?->phone ?: ($user->phone ?? '')),
                        $sanitizeCell($user->email ?? ''),
                        $sanitizeCell($profile?->rank_or_grade ?? ''),
                        $profile?->date_of_birth?->format('Y-m-d') ?? '',
                    ]);
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Download UTF-8 BOM CSV import template with the 4 essential staff columns.
     */
    public function downloadTemplate(): StreamedResponse
    {
        $this->authorizeProfileManager();

        $filename = 'staff_import_template.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'employee_code',
                'full_name_kh',
                'gender',
                'department_name',
            ]);

            fputcsv($handle, [
                'RPI001',
                'មុត ចិន្តា',
                'ប្រុស',
                'ការិយាល័យរដ្ឋបាល និងបុគ្គលិក',
            ]);

            fputcsv($handle, [
                'RPI002',
                'សាន សុខបញ្ញា',
                'ប្រុស',
                'ដេប៉ាតឺម៉ង់វិទ្យាសាស្ត្រកុំព្យូទ័រ',
            ]);

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Bulk import or update Staff Profiles from CSV or XLSX (4 required columns) using updateOrCreate by employee_code.
     */
    public function import(Request $request)
    {
        $this->authorizeProfileManager();

        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt,xlsx', 'max:5120'],
        ]);

        $uploadedFile = $request->file('file');
        $ext          = strtolower((string) $uploadedFile->getClientOriginalExtension());
        $realPath     = $uploadedFile->getRealPath();

        $rows = $ext === 'xlsx'
            ? $this->parseXlsxRows($realPath)
            : $this->parseCsvRows($realPath);

        if (count($rows) < 2) {
            return back()->with('error', __('The uploaded file does not contain any data rows.'));
        }

        $rawHeaders = array_shift($rows);
        $headerMap  = [];
        foreach ($rawHeaders as $colIdx => $colName) {
            $norm = mb_strtolower(trim((string) preg_replace('/^\xEF\xBB\xBF/', '', (string) $colName)), 'UTF-8');
            $norm = str_replace([' ', '-'], '_', $norm);
            $alias = match ($norm) {
                'employee_id', 'emp_code', 'code', 'អត្តលេខ'                                => 'employee_code',
                'name', 'name_kh', 'full_name', 'ឈ្មោះខ្មែរ', 'គោត្តនាម_និងនាម'              => 'full_name_kh',
                'ភេទ', 'sex'                                                                => 'gender',
                'department', 'office', 'ដេប៉ាតឺម៉ង់', 'ការិយាល័យ', 'ដេប៉ាតឺម៉ង់_/_ការិយាល័យ' => 'department_name',
                'latin_name', 'name_en'                                                     => 'full_name_en',
                'phone_number', 'tel'                                                       => 'phone',
                'rank', 'grade'                                                             => 'rank_or_grade',
                'dob', 'birth_date'                                                         => 'date_of_birth',
                default                                                                     => $norm,
            };
            if ($alias !== '') {
                $headerMap[$alias] = $colIdx;
            }
        }

        foreach (['employee_code', 'full_name_kh', 'gender', 'department_name'] as $requiredCol) {
            if (!isset($headerMap[$requiredCol])) {
                return back()->with('error', __('Missing required columns (employee_code, full_name_kh, gender, department_name). Please download the template first.'));
            }
        }

        $staffRoleId = Role::where('role_name', 'staff')->value('role_id')
            ?? Role::value('role_id');
        $departments = Department::all();

        $createdCount = 0;
        $updatedCount = 0;
        $skippedRows  = [];

        foreach ($rows as $rowIdx => $row) {
            $lineNo = $rowIdx + 2;
            if (!is_array($row) || count(array_filter($row, static fn ($c) => trim((string) $c) !== '')) === 0) {
                continue;
            }

            $val = static function (string $key) use ($row, $headerMap): string {
                if (!isset($headerMap[$key])) {
                    return '';
                }
                return trim((string) ($row[$headerMap[$key]] ?? ''));
            };

            $employeeCode   = $val('employee_code');
            $fullNameKh     = $val('full_name_kh');
            $genderRaw      = $val('gender');
            $departmentName = $val('department_name');

            if ($employeeCode === '' || $fullNameKh === '' || $genderRaw === '' || $departmentName === '') {
                $skippedRows[] = __('Row :row skipped: missing employee_code, full_name_kh, gender, or department_name.', ['row' => $lineNo]);
                continue;
            }

            $genderInput = mb_strtolower($genderRaw, 'UTF-8');
            if (in_array($genderInput, ['female', 'f', 'ស្រី'], true)) {
                $gender = 'Female';
            } elseif (in_array($genderInput, ['male', 'm', 'ប្រុស'], true)) {
                $gender = 'Male';
            } else {
                $skippedRows[] = __('Row :row skipped (:code): invalid gender ":gender".', [
                    'row'    => $lineNo,
                    'code'   => $employeeCode,
                    'gender' => $genderRaw,
                ]);
                continue;
            }

            $needle = mb_strtolower($departmentName, 'UTF-8');
            $matchedDept = $departments->first(function (Department $d) use ($needle) {
                return mb_strtolower((string) $d->department_name, 'UTF-8') === $needle
                    || mb_strtolower((string) ($d->name_en ?? ''), 'UTF-8') === $needle
                    || mb_strtolower((string) ($d->code ?? ''), 'UTF-8') === $needle;
            });

            if (!$matchedDept) {
                $skippedRows[] = __('Row :row skipped (:code): department ":dept" not found.', [
                    'row'  => $lineNo,
                    'code' => $employeeCode,
                    'dept' => $departmentName,
                ]);
                continue;
            }

            $departmentId = $matchedDept->department_id;

            // Optional extra columns remain supported without being required
            $fullNameEn  = $val('full_name_en');
            $position    = $val('position');
            $phone       = $val('phone');
            $email       = $val('email');
            $rankOrGrade = $val('rank_or_grade');
            $dobParsed   = $this->parseFlexibleDate($val('date_of_birth'));

            try {
                DB::transaction(function () use (
                    $employeeCode,
                    $fullNameKh,
                    $fullNameEn,
                    $gender,
                    $position,
                    $departmentId,
                    $phone,
                    $email,
                    $rankOrGrade,
                    $dobParsed,
                    $staffRoleId,
                    &$createdCount,
                    &$updatedCount
                ) {
                    $codeLower = strtolower((string) preg_replace('/\s+/u', '', $employeeCode));
                    $codeSafe  = strtolower((string) preg_replace('/[^a-zA-Z0-9._-]/', '', $employeeCode));

                    $existingProfile = UserProfile::where('employee_id', $employeeCode)->first();
                    $user = $existingProfile?->user;

                    if (!$user) {
                        $candidates = array_filter([
                            $codeLower !== '' ? User::where('username', $codeLower)->first() : null,
                            $email !== '' ? User::where('email', $email)->first() : null,
                            User::where('name', $fullNameKh)->first(),
                        ]);
                        foreach ($candidates as $candidate) {
                            $hasOtherProfile = UserProfile::where('user_id', $candidate->user_id)
                                ->where('employee_id', '!=', $employeeCode)
                                ->exists();
                            if (!$hasOtherProfile) {
                                $user = $candidate;
                                break;
                            }
                        }
                    }

                    if ($user) {
                        $user->name          = $fullNameKh;
                        $user->department_id = $departmentId;
                        if ($position !== '') {
                            $user->position = $position;
                        }
                        if ($phone !== '') {
                            $user->phone = $phone;
                        }
                        if ($email !== '' && $email !== $user->email) {
                            $emailTaken = User::where('email', $email)
                                ->where('user_id', '!=', $user->user_id)
                                ->exists();
                            if (!$emailTaken) {
                                $user->email = $email;
                            }
                        }
                        $user->save();
                    } else {
                        $user = $this->createStaffUserAccount(
                            $employeeCode,
                            $fullNameKh,
                            $departmentId,
                            (int) $staffRoleId,
                            $phone ?: null,
                            $position ?: null,
                            $email ?: null,
                            $fullNameEn ?: null
                        );
                    }

                    $wasExisting = $existingProfile !== null;

                    UserProfile::updateOrCreate(
                        ['employee_id' => $employeeCode],
                        [
                            'user_id'       => $user->user_id,
                            'full_name_en'  => $fullNameEn !== '' ? $fullNameEn : $existingProfile?->full_name_en,
                            'gender'        => $gender,
                            'phone'         => $phone !== '' ? $phone : $existingProfile?->phone,
                            'rank_or_grade' => $rankOrGrade !== '' ? $rankOrGrade : $existingProfile?->rank_or_grade,
                            'date_of_birth' => $dobParsed ?? $existingProfile?->date_of_birth,
                        ]
                    );

                    if ($wasExisting) {
                        $updatedCount++;
                    } else {
                        $createdCount++;
                    }
                });
            } catch (\Throwable $e) {
                $skippedRows[] = __('Row :row skipped (:code): :reason', [
                    'row'    => $lineNo,
                    'code'   => $employeeCode,
                    'reason' => $e->getMessage(),
                ]);
            }
        }

        DocumentLog::record(
            Auth::id(),
            'IMPORT',
            'user_profile',
            null,
            'បាននាំចូលទិន្នន័យប្រវត្តិរូបមន្ត្រី និងគ្រូ (' . $createdCount . ' ថ្មី, ' . $updatedCount . ' កែប្រែ)'
        );

        $redirect = redirect()->route('profiles.index')->with(
            'success',
            __('Staff import completed: :created created, :updated updated.', [
                'created' => $createdCount,
                'updated' => $updatedCount,
            ])
        );

        if (!empty($skippedRows)) {
            $redirect->with('import_warnings', $skippedRows);
        }

        return $redirect;
    }

    /**
     * Parse CSV rows while stripping UTF-8 BOM and auto-detecting comma/semicolon delimiters.
     *
     * @return array<int, array<int, string>>
     */
    private function parseCsvRows(string $path): array
    {
        $handle = fopen($path, 'rb');
        if (!$handle) {
            return [];
        }

        $firstLine = fgets($handle) ?: '';
        rewind($handle);
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';

        $rows = [];
        while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
            if (isset($data[0])) {
                $data[0] = (string) preg_replace('/^\xEF\xBB\xBF/', '', (string) $data[0]);
            }
            $rows[] = array_map(static fn ($cell) => trim((string) $cell), $data);
        }
        fclose($handle);

        return $rows;
    }

    /**
     * Parse rows from the first worksheet of an .xlsx file via ZipArchive + SimpleXML.
     *
     * @return array<int, array<int, string>>
     */
    private function parseXlsxRows(string $path): array
    {
        $zip = new \ZipArchive();
        if ($zip->open($path) !== true) {
            return [];
        }

        $sharedStrings = [];
        $ssXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($ssXml !== false) {
            $xml = @simplexml_load_string($ssXml);
            if ($xml && isset($xml->si)) {
                foreach ($xml->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string) $si->t;
                    } else {
                        $parts = [];
                        foreach ($si->r ?? [] as $run) {
                            $parts[] = (string) ($run->t ?? '');
                        }
                        $sharedStrings[] = implode('', $parts);
                    }
                }
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        if ($sheetXml === false) {
            return [];
        }

        $sheet = @simplexml_load_string($sheetXml);
        if (!$sheet || !isset($sheet->sheetData->row)) {
            return [];
        }

        $colIndexFromRef = static function (string $ref): int {
            $letters = preg_replace('/[^A-Z]/', '', strtoupper($ref)) ?: 'A';
            $index   = 0;
            for ($i = 0; $i < strlen($letters); $i++) {
                $index = $index * 26 + (ord($letters[$i]) - 64);
            }
            return max(0, $index - 1);
        };

        $rows = [];
        foreach ($sheet->sheetData->row as $rowNode) {
            $rowArr = [];
            foreach ($rowNode->c as $cell) {
                $idx  = $colIndexFromRef((string) ($cell['r'] ?? 'A1'));
                $type = (string) ($cell['t'] ?? '');
                if ($type === 's') {
                    $val = $sharedStrings[(int) ($cell->v ?? 0)] ?? '';
                } elseif ($type === 'inlineStr') {
                    $val = (string) ($cell->is->t ?? '');
                } else {
                    $val = (string) ($cell->v ?? '');
                }
                while (count($rowArr) < $idx) {
                    $rowArr[] = '';
                }
                $rowArr[$idx] = trim($val);
            }
            $rows[] = $rowArr;
        }

        return $rows;
    }

    /**
     * Create a standard staff User account with lowercased employee_code username and 123456 default password.
     */
    private function createStaffUserAccount(
        string $employeeCode,
        string $fullNameKh,
        ?int $departmentId,
        int $staffRoleId,
        ?string $phone = null,
        ?string $position = null,
        ?string $email = null,
        ?string $fullNameEn = null
    ): User {
        $codeSafe     = strtolower((string) preg_replace('/[^a-zA-Z0-9._-]/', '', $employeeCode));
        $baseUsername = $codeSafe !== '' ? $codeSafe : (Str::slug((string) ($fullNameEn ?: $employeeCode), '.') ?: 'staff');
        $username     = $baseUsername;
        $suffix       = 1;
        while (User::withTrashed()->where('username', $username)->exists()) {
            $username = $baseUsername . $suffix++;
        }

        $resolvedEmail = ($email !== null && $email !== '')
            ? $email
            : $username . '@rpitssvr.edu.kh';

        while (User::withTrashed()->where('email', $resolvedEmail)->exists()) {
            $resolvedEmail = $username . '.' . Str::random(4) . '@rpitssvr.edu.kh';
        }

        return User::create([
            'role_id'       => $staffRoleId,
            'department_id' => $departmentId,
            'name'          => $fullNameKh,
            'username'      => $username,
            'email'         => $resolvedEmail,
            'password'      => Hash::make('123456'),
            'phone'         => $phone ?: null,
            'position'      => $position ?: null,
            'status'        => 'active',
        ]);
    }

    /**
     * Parse flexible string or Excel serial date values safely into Y-m-d.
     */
    private function parseFlexibleDate(string $raw): ?string
    {
        $raw = trim($raw);
        if ($raw === '') {
            return null;
        }

        if (is_numeric($raw) && (float) $raw > 1000 && (float) $raw < 100000) {
            try {
                return Carbon::create(1899, 12, 30)->addDays((int) round((float) $raw))->format('Y-m-d');
            } catch (\Throwable) {
                return null;
            }
        }

        foreach (['Y-m-d', 'd/m/Y', 'd-m-Y', 'm/d/Y'] as $fmt) {
            try {
                $dt = Carbon::createFromFormat($fmt, $raw);
                if ($dt !== false) {
                    return $dt->format('Y-m-d');
                }
            } catch (\Throwable) {
            }
        }

        try {
            return Carbon::parse($raw)->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }
}
