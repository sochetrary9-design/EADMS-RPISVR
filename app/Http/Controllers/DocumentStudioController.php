<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\DocumentFile;
use App\Models\DocumentLog;
use App\Models\DocumentStatusHistory;
use App\Models\User;
use App\Services\DocumentStudio\AgendaBuilder;
use App\Services\DocumentStudio\CertificateLetterBuilder;
use App\Services\DocumentStudio\DelegationLetterBuilder;
use App\Services\DocumentStudio\DirectiveLetterBuilder;
use App\Services\DocumentStudio\IntroductionLetterBuilder;
use App\Services\DocumentStudio\InvitationLetterBuilder;
use App\Services\DocumentStudio\MissionOrderBuilder;
use App\Services\DocumentStudio\NotificationLetterBuilder;
use App\Services\DocumentStudio\OfficialRequestLetterBuilder;
use App\Services\DocumentStudio\RequestLetterBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DocumentStudioController extends Controller
{
    private const KHMER_MONTHS = [
        1  => 'មករា',
        2  => 'កុម្ភៈ',
        3  => 'មីនា',
        4  => 'មេសា',
        5  => 'ឧសភា',
        6  => 'មិថុនា',
        7  => 'កក្កដា',
        8  => 'សីហា',
        9  => 'កញ្ញា',
        10 => 'តុលា',
        11 => 'វិច្ឆិកា',
        12 => 'ធ្នូ',
    ];

    /**
     * Format a date into standard Khmer official format.
     */
    private function formatKhmerSolarDate(\Carbon\CarbonInterface $date, bool $withProvince = true): string
    {
        $day   = IntroductionLetterBuilder::toKhmerNumerals($date->day);
        $month = self::KHMER_MONTHS[$date->month] ?? '';
        $year  = IntroductionLetterBuilder::toKhmerNumerals($date->year);

        $prefix = $withProvince ? 'ស្វាយរៀង ' : '';
        return "{$prefix}ថ្ងៃទី{$day} ខែ{$month} ឆ្នាំ{$year}";
    }

    /**
     * Authorize Studio view/export access for authenticated active staff/management.
     */
    private function authorizeStudio(): User
    {
        $user = Auth::user()?->loadMissing(['role', 'department']);
        $role = $user?->role?->role_name ?? '';
        if (!$user || !$user->isActive() || !in_array($role, ['admin', 'director', 'deputy_director', 'head_dept', 'admin_staff', 'staff'], true)) {
            abort(403, __('You do not have permission to access Document Studio.'));
        }

        return $user;
    }

    /**
     * Validate and normalize Studio payload shared by exportDocx and saveToEadms.
     */
    private function extractValidatedLetterData(Request $request): array
    {
        $validated = $request->validate([
            'letter_no'      => ['nullable', 'string', 'max:80'],
            'reference'      => ['nullable', 'string', 'max:2000'],
            'mission'        => ['required', 'string', 'max:4000'],
            'staff_json'     => ['required', 'string'],
            'departure_date' => ['nullable', 'string', 'max:255'],
            'return_date'    => ['nullable', 'string', 'max:255'],
            'transport'      => ['nullable', 'string', 'max:255'],
            'remarks'        => ['nullable', 'string', 'max:2000'],
            'dress_code'     => ['nullable', 'string', 'max:255'],
            'lunar_date'       => ['nullable', 'string', 'max:255'],
            'solar_date'       => ['nullable', 'string', 'max:255'],
            'signatory'        => ['nullable', 'string', 'max:255'],
            'auto_bold_quotes' => ['nullable', 'boolean'],
        ]);

        $decoded = json_decode($validated['staff_json'], true);
        if (!is_array($decoded)) {
            abort(422, __('Invalid staff list payload.'));
        }

        $staff = [];
        foreach ($decoded as $row) {
            if (!is_array($row)) {
                continue;
            }
            $name = trim((string) ($row['name'] ?? ''));
            if ($name === '') {
                continue;
            }
            $staff[] = [
                'honorific'  => trim((string) ($row['honorific'] ?? 'លោក')),
                'name'       => $name,
                'gender'     => trim((string) ($row['gender'] ?? '')),
                'position'   => trim((string) ($row['position'] ?? '')),
                'department' => trim((string) ($row['department'] ?? '')),
            ];
        }

        if (count($staff) === 0) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'staff_json' => [__('Please select or add at least one staff member.')],
            ]);
        }

        return [
            'letter_no'      => $validated['letter_no'] ?? '',
            'reference'      => $validated['reference'] ?? '',
            'mission'        => $validated['mission'],
            'staff'          => $staff,
            'departure_date' => $validated['departure_date'] ?? '',
            'return_date'    => $validated['return_date'] ?? '',
            'transport'      => $validated['transport'] ?? 'រថយន្ត។',
            'remarks'        => $validated['remarks'] ?? '',
            'dress_code'     => $validated['dress_code'] ?? '',
            'lunar_date'       => $validated['lunar_date'] ?? '',
            'solar_date'       => $validated['solar_date'] ?? '',
            'signatory'        => $validated['signatory'] ?? 'នាយកវិទ្យាស្ថាន',
            'auto_bold_quotes' => $request->boolean('auto_bold_quotes', true),
        ];
    }

    /**
     * Build shared view payload for Studio workspaces (departments, categories, staff directory, Khmer dates).
     */
    private function buildSharedStudioViewData(User $user, array $categoryKeywords): array
    {
        $role = $user->role?->role_name ?? '';

        $departments = $role === 'staff' && $user->department_id
            ? Department::where('department_id', $user->department_id)->get()
            : Department::orderBy('department_name')->get();

        $allDepartments = Department::orderBy('department_name')->get();
        $categories     = DocumentCategory::active()->orderBy('category_id')->get();

        $staffDirectory = User::active()
            ->with(['department', 'profile', 'role'])
            ->orderBy('name')
            ->get()
            ->map(function (User $u) {
                $genderRaw = strtolower((string) ($u->profile?->gender ?? ''));
                $isFemale  = $genderRaw === 'female';
                $honorific = $isFemale ? 'លោកស្រី' : 'លោក';
                $genderKh  = $isFemale ? 'ស្រី' : ($genderRaw === 'male' ? 'ប្រុស' : '');

                return [
                    'user_id'       => $u->user_id,
                    'name'          => $u->name,
                    'latin_name'    => trim((string) ($u->getAttribute('latin_name') ?? $u->profile?->getAttribute('full_name_en') ?? $u->profile?->getAttribute('latin_name') ?? '')),
                    'honorific'     => $honorific,
                    'gender'        => $genderKh,
                    'position'      => trim((string) ($u->position ?: ($u->profile?->specialization ?: ($u->role?->display_name ?? '')))),
                    'phone'         => trim((string) ($u->phone ?: ($u->profile?->phone ?? ''))),
                    'email'         => trim((string) ($u->email ?? '')),
                    'department_id' => $u->department_id,
                    'department'    => $u->department?->department_name ?? '',
                ];
            })
            ->values();

        $todaySolar  = $this->formatKhmerSolarDate(now(), true);
        $todayTravel = $this->formatKhmerSolarDate(now(), false);

        $defaultCategoryId = $categories
            ->first(function ($c) use ($categoryKeywords) {
                foreach ($categoryKeywords as $keyword) {
                    if (str_contains($c->category_name, $keyword)) {
                        return true;
                    }
                }
                return false;
            })
            ?->category_id ?? $categories->first()?->category_id;

        $defaultDepartmentId = $user->department_id ?? $departments->first()?->department_id;
        $canSaveToEadms      = $user->can('create', Document::class);

        return compact(
            'departments',
            'allDepartments',
            'categories',
            'staffDirectory',
            'todaySolar',
            'todayTravel',
            'defaultCategoryId',
            'defaultDepartmentId',
            'canSaveToEadms'
        );
    }

    /**
     * Render Template #1 Studio: លិខិតឧទ្ទេសនាម (Split-Screen Workspace).
     */
    public function introductionLetter()
    {
        $user = $this->authorizeStudio();

        return view(
            'templates.studio.introduction-letter',
            $this->buildSharedStudioViewData($user, ['ឧទ្ទេសនាម', 'លិខិត'])
        );
    }

    /**
     * Render Template #2 Studio: លិខិតអញ្ជើញ (Split-Screen Workspace).
     */
    public function invitationLetter()
    {
        $user = $this->authorizeStudio();

        return view(
            'templates.studio.invitation-letter',
            $this->buildSharedStudioViewData($user, ['អញ្ជើញ', 'លិខិត'])
        );
    }

    /**
     * Render Template #3 Studio: របៀបវារៈ (Split-Screen Workspace).
     */
    public function agenda()
    {
        $user = $this->authorizeStudio();

        return view(
            'templates.studio.agenda',
            $this->buildSharedStudioViewData($user, ['របៀបវារៈ', 'កម្មវិធី', 'លិខិត'])
        );
    }

    /**
     * Render Batch 1 #1 Studio: លិខិតស្នើ (ល.ស.ន).
     */
    public function requestLetter()
    {
        $user = $this->authorizeStudio();

        return view(
            'templates.studio.request-letter',
            $this->buildSharedStudioViewData($user, ['លិខិតចេញ', 'លិខិតស្នើ', 'លិខិត'])
        );
    }

    /**
     * Render Batch 1 #2 Studio: សេចក្តីជូនដំណឹង (ស.ជ.ណ).
     */
    public function notificationLetter()
    {
        $user = $this->authorizeStudio();

        return view(
            'templates.studio.notification-letter',
            $this->buildSharedStudioViewData($user, ['លិខិតចេញ', 'សេចក្តីជូនដំណឹង', 'លិខិត'])
        );
    }

    /**
     * Render Batch 1 #3 Studio: លិខិតបង្គាប់ការ (ល.ប.ក).
     */
    public function directiveLetter()
    {
        $user = $this->authorizeStudio();

        return view(
            'templates.studio.directive-letter',
            $this->buildSharedStudioViewData($user, ['លិខិតចេញ', 'បង្គាប់ការ', 'លិខិត'])
        );
    }

    /**
     * Render Batch 1 #4 Studio: លិខិតបញ្ជាបេសកកម្ម (ល.ប.ប).
     */
    public function missionOrder()
    {
        $user = $this->authorizeStudio();

        return view(
            'templates.studio.mission-order',
            $this->buildSharedStudioViewData($user, ['លិខិតចេញ', 'បេសកកម្ម', 'លិខិត'])
        );
    }

    /**
     * Render Batch 1 #5 Studio: លិខិតបញ្ជាក់ (ល.ប.ជ).
     */
    public function certificateLetter()
    {
        $user = $this->authorizeStudio();

        return view(
            'templates.studio.certificate-letter',
            $this->buildSharedStudioViewData($user, ['លិខិតចេញ', 'បញ្ជាក់', 'លិខិត'])
        );
    }

    /**
     * Render Delegation of Authority Letter Studio: លិខិតផ្ទេរសិទ្ធិ (ល.ផ.ស).
     */
    public function delegationLetter()
    {
        $user = $this->authorizeStudio();

        return view(
            'templates.studio.delegation-letter',
            $this->buildSharedStudioViewData($user, ['លិខិតចេញ', 'ផ្ទេរសិទ្ធិ', 'លិខិត'])
        );
    }

    public function officialRequestLetter()
    {
        $user = $this->authorizeStudio();

        return view(
            'templates.studio.official-request-letter',
            $this->buildSharedStudioViewData($user, ['លិខិតចេញ', 'គោរពជូន', 'លិខិត'])
        );
    }

    /**
     * Generate and download a clean .docx Mission / Introduction Letter.
     */
    public function exportDocx(Request $request, IntroductionLetterBuilder $builder)
    {
        $this->authorizeStudio();
        $data = $this->extractValidatedLetterData($request);

        $tempPath = $builder->saveToTempFile($data);
        $letterNo = trim((string) ($data['letter_no'] ?? ''));
        $safeNo   = $letterNo !== '' ? preg_replace('/[^A-Za-z0-9\-\_]+/', '-', $letterNo) : date('Ymd-His');
        $filename = 'Introduction-Letter-' . trim((string) $safeNo, '-') . '.docx';

        return response()->download($tempPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Validate and normalize Studio payload shared by Invitation Letter export and saveToEadms.
     */
    private function extractValidatedInvitationData(Request $request): array
    {
        $validated = $request->validate([
            'subject'          => ['required', 'string', 'max:4000'],
            'event_datetime'   => ['nullable', 'string', 'max:500'],
            'venue'            => ['nullable', 'string', 'max:500'],
            'notes'            => ['nullable', 'string', 'max:2000'],
            'attendees_json'   => ['required', 'string'],
            'lunar_date'       => ['nullable', 'string', 'max:255'],
            'solar_date'       => ['nullable', 'string', 'max:255'],
            'signatory'        => ['nullable', 'string', 'max:255'],
            'auto_bold_quotes' => ['nullable', 'boolean'],
        ]);

        $decoded = json_decode($validated['attendees_json'], true);
        if (!is_array($decoded)) {
            abort(422, __('Invalid attendees list payload.'));
        }

        $attendees = [];
        foreach ($decoded as $row) {
            if (!is_array($row)) {
                continue;
            }
            $name = trim((string) ($row['name'] ?? ''));
            if ($name === '') {
                continue;
            }
            $attendees[] = [
                'honorific'  => trim((string) ($row['honorific'] ?? 'លោក')),
                'name'       => $name,
                'position'   => trim((string) ($row['position'] ?? '')),
                'department' => trim((string) ($row['department'] ?? '')),
            ];
        }

        if (count($attendees) === 0) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'attendees_json' => [__('Please select or add at least one attendee.')],
            ]);
        }

        return [
            'subject'          => $validated['subject'],
            'event_datetime'   => $validated['event_datetime'] ?? '',
            'venue'            => $validated['venue'] ?? '',
            'notes'            => $validated['notes'] ?? '',
            'attendees'        => $attendees,
            'lunar_date'       => $validated['lunar_date'] ?? '',
            'solar_date'       => $validated['solar_date'] ?? '',
            'signatory'        => $validated['signatory'] ?? 'នាយកវិទ្យាស្ថាន',
            'auto_bold_quotes' => $request->boolean('auto_bold_quotes', true),
        ];
    }

    /**
     * Persist a generated .docx temp file and register a draft Document record inside a transaction.
     */
    private function storeGeneratedDocument(
        User $user,
        string $tempPath,
        string $storedSlug,
        string $originalName,
        array $docAttributes,
        string $historyRemark
    ): Document {
        $storedPath = null;

        DB::beginTransaction();
        try {
            $storedName = time() . '_' . uniqid() . '_' . $storedSlug . '.docx';
            $targetDir  = 'uploads/documents/' . date('Y/m');
            $storedPath = $targetDir . '/' . $storedName;

            $stream = fopen($tempPath, 'rb');
            Storage::disk('local')->put($storedPath, $stream);
            if (is_resource($stream)) {
                fclose($stream);
            }

            $fileSize = Storage::disk('local')->size($storedPath);

            $document = Document::create($docAttributes);

            DocumentFile::create([
                'document_id'    => $document->document_id,
                'uploaded_by'    => $user->user_id,
                'original_name'  => $originalName,
                'file_name'      => $storedName,
                'file_path'      => $storedPath,
                'file_extension' => 'docx',
                'mime_type'      => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'file_size'      => $fileSize,
                'is_primary'     => true,
                'version'        => 1,
            ]);

            DocumentStatusHistory::create([
                'document_id' => $document->document_id,
                'changed_by'  => $user->user_id,
                'old_status'  => null,
                'new_status'  => 'draft',
                'remark'      => $historyRemark,
            ]);

            DocumentLog::record(
                $user->user_id,
                'CREATE',
                'document',
                $document->document_id,
                'បានចុះបញ្ជីឯកសារថ្មី លេខ៖ ' . $document->document_no
            );

            DB::commit();

            return $document;
        } catch (\Throwable $e) {
            DB::rollBack();
            if ($storedPath && Storage::disk('local')->exists($storedPath)) {
                Storage::disk('local')->delete($storedPath);
            }
            throw $e;
        } finally {
            if (is_file($tempPath)) {
                @unlink($tempPath);
            }
        }
    }

    /**
     * Validate and normalize Studio payload shared by Agenda export and saveToEadms.
     */
    private function extractValidatedAgendaData(Request $request): array
    {
        $validated = $request->validate([
            'topic'       => ['required', 'string', 'max:2000'],
            'lunar_date'  => ['nullable', 'string', 'max:255'],
            'solar_date'  => ['nullable', 'string', 'max:255'],
            'bottom_note' => ['nullable', 'string', 'max:500'],
            'items_json'  => ['required', 'string'],
        ]);

        $decoded = json_decode($validated['items_json'], true);
        if (!is_array($decoded)) {
            abort(422, __('Invalid agenda items payload.'));
        }

        $items = [];
        foreach ($decoded as $row) {
            if (!is_array($row)) {
                continue;
            }
            $type        = ($row['type'] ?? 'item') === 'section' ? 'section' : 'item';
            $time        = trim((string) ($row['time'] ?? ''));
            $description = trim((string) ($row['description'] ?? ''));
            $remarks     = trim((string) ($row['remarks'] ?? ''));

            if ($time === '' && $description === '' && $remarks === '') {
                continue;
            }

            $items[] = [
                'type'        => $type,
                'time'        => $time,
                'description' => $description,
                'remarks'     => $remarks,
            ];
        }

        if (count($items) === 0) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'items_json' => [__('Please add at least one agenda row.')],
            ]);
        }

        return [
            'topic'       => $validated['topic'],
            'lunar_date'  => $validated['lunar_date'] ?? '',
            'solar_date'  => $validated['solar_date'] ?? '',
            'bottom_note' => $validated['bottom_note'] ?? '',
            'items'       => $items,
        ];
    }

    /**
     * Generate and download a clean .docx Agenda (របៀបវារៈ).
     */
    public function exportAgendaDocx(Request $request, AgendaBuilder $builder)
    {
        $this->authorizeStudio();
        $data = $this->extractValidatedAgendaData($request);

        $tempPath = $builder->saveToTempFile($data);
        $filename = 'Agenda-' . date('Ymd-His') . '.docx';

        return response()->download($tempPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Generate the Agenda .docx, store privately, and register as a Draft Document in EADMS.
     */
    public function saveAgendaToEadms(Request $request, AgendaBuilder $builder)
    {
        $user = $this->authorizeStudio();
        $this->authorize('create', Document::class);

        $data = $this->extractValidatedAgendaData($request);

        $meta = $request->validate([
            'document_no'    => ['nullable', 'string', 'max:80', 'unique:documents,document_no'],
            'doc_title'      => ['nullable', 'string', 'max:500'],
            'category_id'    => ['required', 'exists:document_categories,category_id'],
            'department_id'  => ['required', 'exists:departments,department_id'],
            'security_level' => ['nullable', Rule::in(['public', 'normal', 'confidential', 'secret'])],
        ]);

        $role         = $user->role?->role_name ?? '';
        $departmentId = ($role === 'staff' && $user->department_id)
            ? $user->department_id
            : (int) $meta['department_id'];

        $documentNo = trim((string) ($meta['document_no'] ?? ''));
        if ($documentNo === '') {
            $candidate  = 'AGD-' . date('Ymd-His') . '-' . rand(10, 99);
            $documentNo = Document::withTrashed()->where('document_no', $candidate)->exists()
                ? 'AGD-' . date('Ymd-His') . '-' . strtoupper(Str::random(4))
                : $candidate;
        }

        $docTitle = trim((string) ($meta['doc_title'] ?? ''));
        if ($docTitle === '') {
            $docTitle = 'របៀបវារៈ — ' . Str::limit($data['topic'], 120);
        }

        $tempPath = $builder->saveToTempFile($data);

        $document = $this->storeGeneratedDocument(
            $user,
            $tempPath,
            'agenda',
            'របៀបវារៈ_' . $documentNo . '.docx',
            [
                'document_no'         => $documentNo,
                'title'               => $docTitle,
                'category_id'         => (int) $meta['category_id'],
                'department_id'       => $departmentId,
                'created_by'          => $user->user_id,
                'description'         => $data['topic'],
                'reference_documents' => $data['solar_date'] ?: null,
                'issue_date'          => now()->toDateString(),
                'status'              => 'draft',
                'security_level'      => $meta['security_level'] ?? 'normal',
                'files_count'         => 1,
            ],
            'បង្កើតពី Document Studio (របៀបវារៈ)'
        );

        return redirect()
            ->route('documents.show', $document->document_id)
            ->with('success', __('Agenda generated and registered into EADMS successfully!'));
    }

    /**
     * Generate and download a clean .docx Invitation Letter (លិខិតអញ្ជើញ).
     */
    public function exportInvitationDocx(Request $request, InvitationLetterBuilder $builder)
    {
        $this->authorizeStudio();
        $data = $this->extractValidatedInvitationData($request);

        $tempPath = $builder->saveToTempFile($data);
        $filename = 'Invitation-Letter-' . date('Ymd-His') . '.docx';

        return response()->download($tempPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Generate the Invitation Letter .docx, store privately, and register as a Draft Document in EADMS.
     */
    public function saveInvitationToEadms(Request $request, InvitationLetterBuilder $builder)
    {
        $user = $this->authorizeStudio();
        $this->authorize('create', Document::class);

        $data = $this->extractValidatedInvitationData($request);

        $meta = $request->validate([
            'document_no'    => ['nullable', 'string', 'max:80', 'unique:documents,document_no'],
            'doc_title'      => ['nullable', 'string', 'max:500'],
            'category_id'    => ['required', 'exists:document_categories,category_id'],
            'department_id'  => ['required', 'exists:departments,department_id'],
            'security_level' => ['nullable', Rule::in(['public', 'normal', 'confidential', 'secret'])],
        ]);

        $role         = $user->role?->role_name ?? '';
        $departmentId = ($role === 'staff' && $user->department_id)
            ? $user->department_id
            : (int) $meta['department_id'];

        $documentNo = trim((string) ($meta['document_no'] ?? ''));
        if ($documentNo === '') {
            $candidate  = 'INV-' . date('Ymd-His') . '-' . rand(10, 99);
            $documentNo = Document::withTrashed()->where('document_no', $candidate)->exists()
                ? 'INV-' . date('Ymd-His') . '-' . strtoupper(Str::random(4))
                : $candidate;
        }

        $docTitle = trim((string) ($meta['doc_title'] ?? ''));
        if ($docTitle === '') {
            $docTitle = 'លិខិតអញ្ជើញ — ' . Str::limit($data['subject'], 120);
        }

        $tempPath = $builder->saveToTempFile($data);

        $document = $this->storeGeneratedDocument(
            $user,
            $tempPath,
            'invitation_letter',
            'លិខិតអញ្ជើញ_' . $documentNo . '.docx',
            [
                'document_no'         => $documentNo,
                'title'               => $docTitle,
                'category_id'         => (int) $meta['category_id'],
                'department_id'       => $departmentId,
                'created_by'          => $user->user_id,
                'description'         => $data['subject'],
                'reference_documents' => $data['venue'] ?: null,
                'issue_date'          => now()->toDateString(),
                'status'              => 'draft',
                'security_level'      => $meta['security_level'] ?? 'normal',
                'files_count'         => 1,
            ],
            'បង្កើតពី Document Studio (លិខិតអញ្ជើញ)'
        );

        return redirect()
            ->route('documents.show', $document->document_id)
            ->with('success', __('Invitation letter generated and registered into EADMS successfully!'));
    }

    /**
     * Generate the .docx, store privately, and register as a Draft Document in EADMS.
     */
    public function saveToEadms(Request $request, IntroductionLetterBuilder $builder)
    {
        $user = $this->authorizeStudio();
        $this->authorize('create', Document::class);

        $data = $this->extractValidatedLetterData($request);

        $meta = $request->validate([
            'document_no'    => ['nullable', 'string', 'max:80', 'unique:documents,document_no'],
            'doc_title'      => ['nullable', 'string', 'max:500'],
            'category_id'    => ['required', 'exists:document_categories,category_id'],
            'department_id'  => ['required', 'exists:departments,department_id'],
            'security_level' => ['nullable', Rule::in(['public', 'normal', 'confidential', 'secret'])],
        ]);

        $role         = $user->role?->role_name ?? '';
        $departmentId = ($role === 'staff' && $user->department_id)
            ? $user->department_id
            : (int) $meta['department_id'];

        $documentNo = trim((string) ($meta['document_no'] ?? ''));
        if ($documentNo === '') {
            $baseNo     = trim((string) ($data['letter_no'] ?? ''));
            $candidate  = $baseNo !== '' ? $baseNo . '/ឧ.ទ.ន-' . date('Y') : 'UDN-' . date('Ymd-His') . '-' . rand(10, 99);
            $documentNo = Document::withTrashed()->where('document_no', $candidate)->exists()
                ? 'UDN-' . date('Ymd-His') . '-' . strtoupper(Str::random(4))
                : $candidate;
        }

        $docTitle = trim((string) ($meta['doc_title'] ?? ''));
        if ($docTitle === '') {
            $docTitle = 'លិខិតឧទ្ទេសនាម — ' . Str::limit($data['mission'], 120);
        }

        $tempPath = $builder->saveToTempFile($data);

        $document = $this->storeGeneratedDocument(
            $user,
            $tempPath,
            'introduction_letter',
            'លិខិតឧទ្ទេសនាម_' . $documentNo . '.docx',
            [
                'document_no'         => $documentNo,
                'title'               => $docTitle,
                'category_id'         => (int) $meta['category_id'],
                'department_id'       => $departmentId,
                'created_by'          => $user->user_id,
                'description'         => $data['mission'],
                'reference_documents' => $data['reference'] ?: null,
                'issue_date'          => now()->toDateString(),
                'status'              => 'draft',
                'security_level'      => $meta['security_level'] ?? 'normal',
                'files_count'         => 1,
            ],
            'បង្កើតពី Document Studio (លិខិតឧទ្ទេសនាម)'
        );

        return redirect()
            ->route('documents.show', $document->document_id)
            ->with('success', __('Introduction letter generated and registered into EADMS successfully!'));
    }

    /**
     * Shared helper to decode JSON arrays safely.
     */
    private function decodeJsonArray(?string $raw, string $errorMessage = 'Invalid JSON payload.'): array
    {
        $decoded = json_decode((string) ($raw ?? '[]'), true);
        if (!is_array($decoded)) {
            abort(422, $errorMessage);
        }

        return $decoded;
    }

    /**
     * Split multiline input into trimmed non-empty strings.
     *
     * @return array<int, string>
     */
    private function splitLines(?string $raw): array
    {
        return array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($raw ?? '')) ?: []),
            fn ($line) => $line !== ''
        ));
    }

    /**
     * Shared download response helper for generated .docx files.
     */
    private function downloadGeneratedDocx(string $tempPath, string $filename)
    {
        return response()->download($tempPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Shared EADMS registration flow for Batch 1 studios.
     */
    private function saveBatchDocumentToEadms(
        Request $request,
        User $user,
        string $tempPath,
        string $slug,
        string $codePrefix,
        string $khmerPrefix,
        string $defaultTitle,
        string $description,
        ?string $referenceDocuments,
        string $successMessage
    ) {
        $meta = $request->validate([
            'document_no'    => ['nullable', 'string', 'max:80', 'unique:documents,document_no'],
            'doc_title'      => ['nullable', 'string', 'max:500'],
            'category_id'    => ['required', 'exists:document_categories,category_id'],
            'department_id'  => ['required', 'exists:departments,department_id'],
            'security_level' => ['nullable', Rule::in(['public', 'normal', 'confidential', 'secret'])],
        ]);

        $role         = $user->role?->role_name ?? '';
        $departmentId = ($role === 'staff' && $user->department_id)
            ? $user->department_id
            : (int) $meta['department_id'];

        $documentNo = trim((string) ($meta['document_no'] ?? ''));
        if ($documentNo === '') {
            $candidate  = $codePrefix . '-' . date('Ymd-His') . '-' . rand(10, 99);
            $documentNo = Document::withTrashed()->where('document_no', $candidate)->exists()
                ? $codePrefix . '-' . date('Ymd-His') . '-' . strtoupper(Str::random(4))
                : $candidate;
        }

        $docTitle = trim((string) ($meta['doc_title'] ?? '')) ?: $defaultTitle;

        $document = $this->storeGeneratedDocument(
            $user,
            $tempPath,
            $slug,
            $khmerPrefix . '_' . preg_replace('/[\\\\\/:*?"<>|]+/', '-', $documentNo) . '.docx',
            [
                'document_no'         => $documentNo,
                'title'               => $docTitle,
                'category_id'         => (int) $meta['category_id'],
                'department_id'       => $departmentId,
                'created_by'          => $user->user_id,
                'description'         => $description,
                'reference_documents' => $referenceDocuments ?: null,
                'issue_date'          => now()->toDateString(),
                'status'              => 'draft',
                'security_level'      => $meta['security_level'] ?? 'normal',
                'files_count'         => 1,
            ],
            'បង្កើតពី Document Studio (' . $khmerPrefix . ')'
        );

        return redirect()
            ->route('documents.show', $document->document_id)
            ->with('success', $successMessage);
    }

    /**
     * Validate Request Letter (លិខិតស្នើ) payload.
     */
    private function extractValidatedRequestData(Request $request): array
    {
        $v = $request->validate([
            'request_mode'      => ['required', Rule::in(['external', 'internal'])],
            'show_title'        => ['nullable', 'boolean'],
            'letter_no'         => ['nullable', 'string', 'max:80'],
            'letter_code'       => ['nullable', 'string', 'max:80'],
            'salutation'        => ['nullable', 'string', 'max:120'],
            'recipient'         => ['required', 'string', 'max:500'],
            'via'               => ['nullable', 'string', 'max:500'],
            'subject'           => ['required', 'string', 'max:2000'],
            'references_json'   => ['nullable', 'string'],
            'body_text'         => ['required', 'string', 'max:12000'],
            'request_paragraph' => ['nullable', 'string', 'max:4000'],
            'courtesy_closing'  => ['nullable', 'string', 'max:1000'],
            'approval_heading'  => ['nullable', 'string', 'max:255'],
            'lunar_date'        => ['nullable', 'string', 'max:255'],
            'solar_date'        => ['nullable', 'string', 'max:255'],
            'signatory'         => ['nullable', 'string', 'max:255'],
            'include_copy_to'   => ['nullable', 'boolean'],
            'copy_to_text'      => ['nullable', 'string', 'max:3000'],
            'auto_bold_quotes'  => ['nullable', 'boolean'],
        ]);

        return [
            'request_mode'      => $v['request_mode'],
            'show_title'        => $request->boolean('show_title', false),
            'letter_no'         => $v['letter_no'] ?? '',
            'letter_code'       => $v['letter_code'] ?? 'ល.ស.ន',
            'salutation'        => $v['salutation'] ?? 'សូមគោរពជូន',
            'recipient'         => $v['recipient'],
            'via'               => $v['via'] ?? '',
            'subject'           => $v['subject'],
            'references'        => array_values(array_filter(array_map('trim', $this->decodeJsonArray($v['references_json'] ?? '[]', __('Invalid references list.'))))),
            'body_text'         => $v['body_text'],
            'request_paragraph' => $v['request_paragraph'] ?? '',
            'courtesy_closing'  => $v['courtesy_closing'] ?? '',
            'approval_heading'  => $v['approval_heading'] ?? 'ចំណាររបស់ថ្នាក់ដឹកនាំ',
            'lunar_date'        => $v['lunar_date'] ?? '',
            'solar_date'        => $v['solar_date'] ?? '',
            'signatory'         => $v['signatory'] ?? 'នាយកវិទ្យាស្ថាន',
            'include_copy_to'   => $request->boolean('include_copy_to', false),
            'copy_to'           => $this->splitLines($v['copy_to_text'] ?? ''),
            'auto_bold_quotes'  => $request->boolean('auto_bold_quotes', true),
        ];
    }

    public function exportRequestDocx(Request $request, RequestLetterBuilder $builder)
    {
        $this->authorizeStudio();
        $data = $this->extractValidatedRequestData($request);

        return $this->downloadGeneratedDocx(
            $builder->saveToTempFile($data),
            'Request-Letter-' . date('Ymd-His') . '.docx'
        );
    }

    public function saveRequestToEadms(Request $request, RequestLetterBuilder $builder)
    {
        $user = $this->authorizeStudio();
        $this->authorize('create', Document::class);
        $data = $this->extractValidatedRequestData($request);

        return $this->saveBatchDocumentToEadms(
            $request,
            $user,
            $builder->saveToTempFile($data),
            'request_letter',
            'LSN',
            'លិខិតស្នើ',
            'លិខិតស្នើ — ' . Str::limit($data['subject'], 120),
            $data['subject'],
            implode(' | ', $data['references']),
            __('Request letter generated and registered into EADMS successfully!')
        );
    }

    /**
     * Validate Notification Letter (សេចក្តីជូនដំណឹង) payload.
     */
    private function extractValidatedNotificationData(Request $request): array
    {
        $v = $request->validate([
            'title_mode'        => ['required', Rule::in(['titled', 'untitled'])],
            'include_letter_no' => ['nullable', 'boolean'],
            'letter_no'         => ['nullable', 'string', 'max:80'],
            'letter_code'       => ['nullable', 'string', 'max:80'],
            'topic_line'        => ['nullable', 'string', 'max:2000'],
            'salutation'        => ['nullable', 'string', 'max:120'],
            'recipient'         => ['nullable', 'string', 'max:500'],
            'subject'           => ['nullable', 'string', 'max:2000'],
            'include_reference' => ['nullable', 'boolean'],
            'references_json'   => ['nullable', 'string'],
            'body_text'         => ['required', 'string', 'max:12000'],
            'closing_text'      => ['nullable', 'string', 'max:4000'],
            'lunar_date'        => ['nullable', 'string', 'max:255'],
            'solar_date'        => ['nullable', 'string', 'max:255'],
            'signatory'         => ['nullable', 'string', 'max:255'],
            'include_copy_to'   => ['nullable', 'boolean'],
            'copy_to_text'      => ['nullable', 'string', 'max:3000'],
            'auto_bold_quotes'  => ['nullable', 'boolean'],
        ]);

        return [
            'title_mode'        => $v['title_mode'],
            'include_letter_no' => $request->boolean('include_letter_no', false),
            'letter_no'         => $v['letter_no'] ?? '',
            'letter_code'       => $v['letter_code'] ?? 'ស.ជ.ណ',
            'topic_line'        => $v['topic_line'] ?? '',
            'salutation'        => $v['salutation'] ?? 'សូមជម្រាបជូន',
            'recipient'         => $v['recipient'] ?? '',
            'subject'           => $v['subject'] ?? '',
            'include_reference' => $request->boolean('include_reference', false),
            'references'        => array_values(array_filter(array_map('trim', $this->decodeJsonArray($v['references_json'] ?? '[]', __('Invalid references list.'))))),
            'body_text'         => $v['body_text'],
            'closing_text'      => $v['closing_text'] ?? '',
            'lunar_date'        => $v['lunar_date'] ?? '',
            'solar_date'        => $v['solar_date'] ?? '',
            'signatory'         => $v['signatory'] ?? 'វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង',
            'include_copy_to'   => $request->boolean('include_copy_to', false),
            'copy_to'           => $this->splitLines($v['copy_to_text'] ?? ''),
            'auto_bold_quotes'  => $request->boolean('auto_bold_quotes', false),
        ];
    }

    public function exportNotificationDocx(Request $request, NotificationLetterBuilder $builder)
    {
        $this->authorizeStudio();
        $data = $this->extractValidatedNotificationData($request);

        return $this->downloadGeneratedDocx(
            $builder->saveToTempFile($data),
            'Notification-Letter-' . date('Ymd-His') . '.docx'
        );
    }

    public function saveNotificationToEadms(Request $request, NotificationLetterBuilder $builder)
    {
        $user = $this->authorizeStudio();
        $this->authorize('create', Document::class);
        $data  = $this->extractValidatedNotificationData($request);
        $topic = trim($data['title_mode'] === 'titled' ? ($data['topic_line'] ?: $data['body_text']) : ($data['subject'] ?: $data['body_text']));

        return $this->saveBatchDocumentToEadms(
            $request,
            $user,
            $builder->saveToTempFile($data),
            'notification_letter',
            'SJN',
            'សេចក្តីជូនដំណឹង',
            'សេចក្តីជូនដំណឹង — ' . Str::limit($topic, 120),
            $topic,
            implode(' | ', $data['references']),
            __('Notification letter generated and registered into EADMS successfully!')
        );
    }

    /**
     * Validate Directive Letter (លិខិតបង្គាប់ការ) payload.
     */
    private function extractValidatedDirectiveData(Request $request): array
    {
        $v = $request->validate([
            'letter_no'        => ['nullable', 'string', 'max:80'],
            'letter_code'      => ['nullable', 'string', 'max:80'],
            'references_json'  => ['nullable', 'string'],
            'intro_text'       => ['required', 'string', 'max:4000'],
            'staff_json'       => ['required', 'string'],
            'extra_text'       => ['nullable', 'string', 'max:3000'],
            'validity_text'    => ['nullable', 'string', 'max:1000'],
            'lunar_date'       => ['nullable', 'string', 'max:255'],
            'solar_date'       => ['nullable', 'string', 'max:255'],
            'signatory'        => ['nullable', 'string', 'max:255'],
            'include_copy_to'  => ['nullable', 'boolean'],
            'copy_to_text'     => ['nullable', 'string', 'max:3000'],
            'auto_bold_quotes' => ['nullable', 'boolean'],
        ]);

        $staff = [];
        foreach ($this->decodeJsonArray($v['staff_json'], __('Invalid staff list payload.')) as $row) {
            if (!is_array($row) || trim((string) ($row['name'] ?? '')) === '') {
                continue;
            }
            $staff[] = [
                'honorific'      => trim((string) ($row['honorific'] ?? 'លោក')),
                'name'           => trim((string) $row['name']),
                'position'       => trim((string) ($row['position'] ?? '')),
                'department'     => trim((string) ($row['department'] ?? '')),
                'committee_role' => trim((string) ($row['committee_role'] ?? 'ជាសមាជិក')),
            ];
        }

        if (count($staff) === 0) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'staff_json' => [__('Please select or add at least one staff member.')],
            ]);
        }

        return [
            'letter_no'        => $v['letter_no'] ?? '',
            'letter_code'      => $v['letter_code'] ?? 'ល.ប.ក',
            'references'       => array_values(array_filter(array_map('trim', $this->decodeJsonArray($v['references_json'] ?? '[]', __('Invalid references list.'))))),
            'intro_text'       => $v['intro_text'],
            'staff'            => $staff,
            'extra_text'       => $v['extra_text'] ?? '',
            'validity_text'    => $v['validity_text'] ?? '',
            'lunar_date'       => $v['lunar_date'] ?? '',
            'solar_date'       => $v['solar_date'] ?? '',
            'signatory'        => $v['signatory'] ?? 'នាយកវិទ្យាស្ថាន',
            'include_copy_to'  => $request->boolean('include_copy_to', true),
            'copy_to'          => $this->splitLines($v['copy_to_text'] ?? ''),
            'auto_bold_quotes' => $request->boolean('auto_bold_quotes', true),
        ];
    }

    public function exportDirectiveDocx(Request $request, DirectiveLetterBuilder $builder)
    {
        $this->authorizeStudio();
        $data = $this->extractValidatedDirectiveData($request);

        return $this->downloadGeneratedDocx(
            $builder->saveToTempFile($data),
            'Directive-Letter-' . date('Ymd-His') . '.docx'
        );
    }

    public function saveDirectiveToEadms(Request $request, DirectiveLetterBuilder $builder)
    {
        $user = $this->authorizeStudio();
        $this->authorize('create', Document::class);
        $data = $this->extractValidatedDirectiveData($request);

        return $this->saveBatchDocumentToEadms(
            $request,
            $user,
            $builder->saveToTempFile($data),
            'directive_letter',
            'LBK',
            'លិខិតបង្គាប់ការ',
            'លិខិតបង្គាប់ការ — ' . Str::limit($data['intro_text'], 120),
            $data['intro_text'],
            implode(' | ', $data['references']),
            __('Directive letter generated and registered into EADMS successfully!')
        );
    }

    /**
     * Validate Mission Order (លិខិតបញ្ជាបេសកកម្ម) payload.
     */
    private function extractValidatedMissionOrderData(Request $request): array
    {
        $v = $request->validate([
            'letter_no'        => ['nullable', 'string', 'max:80'],
            'letter_code'      => ['nullable', 'string', 'max:80'],
            'references_json'  => ['nullable', 'string'],
            'mission_text'     => ['required', 'string', 'max:4000'],
            'staff_json'       => ['required', 'string'],
            'closing_text'     => ['nullable', 'string', 'max:2000'],
            'lunar_date'       => ['nullable', 'string', 'max:255'],
            'solar_date'       => ['nullable', 'string', 'max:255'],
            'signatory'        => ['nullable', 'string', 'max:255'],
            'include_copy_to'  => ['nullable', 'boolean'],
            'copy_to_text'     => ['nullable', 'string', 'max:3000'],
            'auto_bold_quotes' => ['nullable', 'boolean'],
        ]);

        $staff = [];
        foreach ($this->decodeJsonArray($v['staff_json'], __('Invalid staff list payload.')) as $row) {
            if (!is_array($row) || trim((string) ($row['name'] ?? '')) === '') {
                continue;
            }
            $staff[] = [
                'honorific'  => trim((string) ($row['honorific'] ?? 'លោក')),
                'name'       => trim((string) $row['name']),
                'position'   => trim((string) ($row['position'] ?? '')),
                'department' => trim((string) ($row['department'] ?? '')),
            ];
        }

        if (count($staff) === 0) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'staff_json' => [__('Please select or add at least one staff member.')],
            ]);
        }

        return [
            'letter_no'        => $v['letter_no'] ?? '',
            'letter_code'      => $v['letter_code'] ?? 'ល.ប.ប',
            'references'       => array_values(array_filter(array_map('trim', $this->decodeJsonArray($v['references_json'] ?? '[]', __('Invalid references list.'))))),
            'mission_text'     => $v['mission_text'],
            'staff'            => $staff,
            'closing_text'     => $v['closing_text'] ?? '',
            'lunar_date'       => $v['lunar_date'] ?? '',
            'solar_date'       => $v['solar_date'] ?? '',
            'signatory'        => $v['signatory'] ?? 'នាយកវិទ្យាស្ថាន',
            'include_copy_to'  => $request->boolean('include_copy_to', false),
            'copy_to'          => $this->splitLines($v['copy_to_text'] ?? ''),
            'auto_bold_quotes' => $request->boolean('auto_bold_quotes', true),
        ];
    }

    public function exportMissionDocx(Request $request, MissionOrderBuilder $builder)
    {
        $this->authorizeStudio();
        $data = $this->extractValidatedMissionOrderData($request);

        return $this->downloadGeneratedDocx(
            $builder->saveToTempFile($data),
            'Mission-Order-' . date('Ymd-His') . '.docx'
        );
    }

    public function saveMissionToEadms(Request $request, MissionOrderBuilder $builder)
    {
        $user = $this->authorizeStudio();
        $this->authorize('create', Document::class);
        $data = $this->extractValidatedMissionOrderData($request);

        return $this->saveBatchDocumentToEadms(
            $request,
            $user,
            $builder->saveToTempFile($data),
            'mission_order',
            'LBB',
            'លិខិតបញ្ជាបេសកកម្ម',
            'លិខិតបញ្ជាបេសកកម្ម — ' . Str::limit($data['mission_text'], 120),
            $data['mission_text'],
            implode(' | ', $data['references']),
            __('Mission order generated and registered into EADMS successfully!')
        );
    }

    /**
     * Validate Certificate Letter (លិខិតបញ្ជាក់) payload.
     */
    private function extractValidatedCertificateData(Request $request): array
    {
        $v = $request->validate([
            'cert_mode'        => ['required', Rule::in(['study', 'employment'])],
            'letter_no'        => ['nullable', 'string', 'max:80'],
            'letter_code'      => ['nullable', 'string', 'max:80'],
            'title_text'       => ['nullable', 'string', 'max:255'],
            'issuer_line'      => ['nullable', 'string', 'max:500'],
            'fields_json'      => ['required', 'string'],
            'closing_text'     => ['nullable', 'string', 'max:2000'],
            'lunar_date'       => ['nullable', 'string', 'max:255'],
            'solar_date'       => ['nullable', 'string', 'max:255'],
            'signatory'        => ['nullable', 'string', 'max:255'],
            'include_copy_to'  => ['nullable', 'boolean'],
            'copy_to_text'     => ['nullable', 'string', 'max:3000'],
            'auto_bold_quotes' => ['nullable', 'boolean'],
        ]);

        $fields = [];
        foreach ($this->decodeJsonArray($v['fields_json'], __('Invalid certificate fields payload.')) as $row) {
            if (!is_array($row) || trim((string) ($row['label'] ?? '')) === '') {
                continue;
            }
            $fields[] = [
                'label' => trim((string) $row['label']),
                'value' => trim((string) ($row['value'] ?? '')),
            ];
        }

        if (count($fields) === 0) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'fields_json' => [__('Please include at least one certificate information row.')],
            ]);
        }

        return [
            'cert_mode'        => $v['cert_mode'],
            'letter_no'        => $v['letter_no'] ?? '',
            'letter_code'      => $v['letter_code'] ?? 'ល.ប.ជ',
            'title_text'       => $v['title_text'] ?? '',
            'issuer_line'      => $v['issuer_line'] ?? '',
            'fields'           => $fields,
            'closing_text'     => $v['closing_text'] ?? '',
            'lunar_date'       => $v['lunar_date'] ?? '',
            'solar_date'       => $v['solar_date'] ?? '',
            'signatory'        => $v['signatory'] ?? 'នាយកវិទ្យាស្ថាន',
            'include_copy_to'  => $request->boolean('include_copy_to', false),
            'copy_to'          => $this->splitLines($v['copy_to_text'] ?? ''),
            'auto_bold_quotes' => $request->boolean('auto_bold_quotes', true),
        ];
    }

    public function exportCertificateDocx(Request $request, CertificateLetterBuilder $builder)
    {
        $this->authorizeStudio();
        $data = $this->extractValidatedCertificateData($request);

        return $this->downloadGeneratedDocx(
            $builder->saveToTempFile($data),
            'Certificate-Letter-' . date('Ymd-His') . '.docx'
        );
    }

    public function saveCertificateToEadms(Request $request, CertificateLetterBuilder $builder)
    {
        $user = $this->authorizeStudio();
        $this->authorize('create', Document::class);
        $data       = $this->extractValidatedCertificateData($request);
        $personName = $data['fields'][0]['value'] ?? '';
        $titleLabel = trim($data['title_text']) ?: ($data['cert_mode'] === 'employment' ? 'លិខិតបញ្ជាក់ការងារ' : 'លិខិតបញ្ជាក់ការសិក្សា');

        return $this->saveBatchDocumentToEadms(
            $request,
            $user,
            $builder->saveToTempFile($data),
            'certificate_letter',
            'LBJ',
            $titleLabel,
            $titleLabel . ($personName !== '' ? ' — ' . Str::limit($personName, 100) : ''),
            $titleLabel . ($personName !== '' ? '៖ ' . $personName : ''),
            null,
            __('Certificate letter generated and registered into EADMS successfully!')
        );
    }

    /**
     * Validate Delegation of Authority Letter (លិខិតផ្ទេរសិទ្ធិ) payload.
     */
    private function extractValidatedDelegationData(Request $request): array
    {
        $v = $request->validate([
            'header_level'     => ['required', Rule::in(['director', 'office'])],
            'office_name'      => ['nullable', 'string', 'max:255'],
            'letter_no'        => ['nullable', 'string', 'max:80'],
            'letter_code'      => ['nullable', 'string', 'max:120'],
            'references_json'  => ['nullable', 'string'],
            'body_text'        => ['required', 'string', 'max:12000'],
            'lunar_date'       => ['nullable', 'string', 'max:255'],
            'solar_date'       => ['nullable', 'string', 'max:255'],
            'signatory'        => ['nullable', 'string', 'max:255'],
            'include_copy_to'  => ['nullable', 'boolean'],
            'copy_to_text'     => ['nullable', 'string', 'max:3000'],
            'auto_bold_quotes' => ['nullable', 'boolean'],
        ]);

        return [
            'header_level'     => $v['header_level'],
            'office_name'      => $v['office_name'] ?? '',
            'letter_no'        => $v['letter_no'] ?? '',
            'letter_code'      => $v['letter_code'] ?? 'វ.ព.ភ.ត.ស.ស្វ.រ/ល.ផ.ស',
            'references'       => array_values(array_filter(array_map('trim', $this->decodeJsonArray($v['references_json'] ?? '[]', __('Invalid references list.'))))),
            'body_text'        => $v['body_text'],
            'lunar_date'       => $v['lunar_date'] ?? '',
            'solar_date'       => $v['solar_date'] ?? '',
            'signatory'        => $v['signatory'] ?? 'នាយកវិទ្យាស្ថាន',
            'include_copy_to'  => $request->boolean('include_copy_to', false),
            'copy_to'          => $this->splitLines($v['copy_to_text'] ?? ''),
            'auto_bold_quotes' => $request->boolean('auto_bold_quotes', false),
        ];
    }

    public function exportDelegationDocx(Request $request, DelegationLetterBuilder $builder)
    {
        $this->authorizeStudio();
        $data = $this->extractValidatedDelegationData($request);

        return $this->downloadGeneratedDocx(
            $builder->saveToTempFile($data),
            'Delegation-Letter-' . date('Ymd-His') . '.docx'
        );
    }

    public function saveDelegationToEadms(Request $request, DelegationLetterBuilder $builder)
    {
        $user = $this->authorizeStudio();
        $this->authorize('create', Document::class);
        $data = $this->extractValidatedDelegationData($request);

        return $this->saveBatchDocumentToEadms(
            $request,
            $user,
            $builder->saveToTempFile($data),
            'delegation_letter',
            'LPS',
            'លិខិតផ្ទេរសិទ្ធិ',
            'លិខិតផ្ទេរសិទ្ធិ — ' . Str::limit($data['body_text'], 120),
            $data['body_text'],
            implode(' | ', $data['references']),
            __('Delegation letter generated and registered into EADMS successfully!')
        );
    }

    // ---------------------------------------------------------
    // 10. Official Respectful Request Letter (លិខិតគោរពជូន — សំណើចាត់តាំងមន្ត្រី)
    // ---------------------------------------------------------

    private function extractValidatedOfficialRequestData(Request $request): array
    {
        $validated = $request->validate([
            'show_ministry'     => ['nullable', 'boolean'],
            'letter_no'         => ['nullable', 'string', 'max:120'],
            'letter_code'       => ['nullable', 'string', 'max:120'],
            'salutation'        => ['required', 'string', 'max:150'],
            'recipient'         => ['required', 'string', 'max:500'],
            'via_json'          => ['nullable', 'string'],
            'subject'           => ['required', 'string', 'max:2000'],
            'references_json'   => ['nullable', 'string'],
            'opening_paragraph' => ['required', 'string', 'max:8000'],
            'staff_json'        => ['nullable', 'string'],
            'departure_date'    => ['nullable', 'string', 'max:255'],
            'return_date'       => ['nullable', 'string', 'max:255'],
            'request_paragraph' => ['nullable', 'string', 'max:4000'],
            'courtesy_closing'  => ['nullable', 'string', 'max:2000'],
            'lunar_date'        => ['required', 'string', 'max:255'],
            'solar_date'        => ['required', 'string', 'max:255'],
            'signatory'         => ['required', 'string', 'max:255'],
            'include_copy_to'   => ['nullable', 'boolean'],
            'copy_to_text'      => ['nullable', 'string', 'max:4000'],
            'auto_bold_quotes'  => ['nullable', 'boolean'],
        ]);

        $viaLines = array_values(array_filter(
            array_map(static fn ($v) => trim((string) $v), $this->decodeJsonArray($validated['via_json'] ?? '[]', __('Invalid routing list payload.'))),
            static fn ($v) => $v !== ''
        ));

        $references = array_values(array_filter(
            array_map(static fn ($v) => trim((string) $v), $this->decodeJsonArray($validated['references_json'] ?? '[]', __('Invalid references payload.'))),
            static fn ($v) => $v !== ''
        ));

        $rawStaff = $this->decodeJsonArray($validated['staff_json'] ?? '[]', __('Invalid staff table payload.'));
        $staff    = [];
        foreach ($rawStaff as $row) {
            if (!is_array($row)) {
                continue;
            }
            $nameKm    = trim((string) ($row['name_km'] ?? ''));
            $nameLatin = trim((string) ($row['name_latin'] ?? ''));
            if ($nameKm === '' && $nameLatin === '') {
                continue;
            }
            $staff[] = [
                'name_km'    => $nameKm,
                'name_latin' => $nameLatin,
                'gender'     => trim((string) ($row['gender'] ?? '')),
                'position'   => trim((string) ($row['position'] ?? '')),
                'phone'      => trim((string) ($row['phone'] ?? '')),
                'email'      => trim((string) ($row['email'] ?? '')),
            ];
        }

        return [
            'show_ministry'     => array_key_exists('show_ministry', $validated) ? (bool) $validated['show_ministry'] : true,
            'letter_no'         => trim((string) ($validated['letter_no'] ?? '')),
            'letter_code'       => trim((string) ($validated['letter_code'] ?? 'វ.ព.ភ.ត.ស.ស្វ.រ/ឧ.ទ.ន')) ?: 'វ.ព.ភ.ត.ស.ស្វ.រ/ឧ.ទ.ន',
            'salutation'        => trim($validated['salutation']),
            'recipient'         => trim($validated['recipient']),
            'via_lines'         => $viaLines,
            'subject'           => trim($validated['subject']),
            'references'        => $references,
            'opening_paragraph' => trim($validated['opening_paragraph']),
            'staff'             => $staff,
            'departure_date'    => trim((string) ($validated['departure_date'] ?? '')),
            'return_date'       => trim((string) ($validated['return_date'] ?? '')),
            'request_paragraph' => trim((string) ($validated['request_paragraph'] ?? '')),
            'courtesy_closing'  => trim((string) ($validated['courtesy_closing'] ?? '')),
            'lunar_date'        => trim($validated['lunar_date']),
            'solar_date'        => trim($validated['solar_date']),
            'signatory'         => trim($validated['signatory']),
            'include_copy_to'   => (bool) ($validated['include_copy_to'] ?? false),
            'copy_to'           => $this->splitLines($validated['copy_to_text'] ?? ''),
            'auto_bold_quotes'  => (bool) ($validated['auto_bold_quotes'] ?? false),
        ];
    }

    public function exportOfficialRequestDocx(Request $request, OfficialRequestLetterBuilder $builder)
    {
        $this->authorizeStudio();
        $data = $this->extractValidatedOfficialRequestData($request);

        return $this->downloadGeneratedDocx(
            $builder->saveToTempFile($data),
            'Official-Request-Letter-' . date('Ymd-His') . '.docx'
        );
    }

    public function saveOfficialRequestToEadms(Request $request, OfficialRequestLetterBuilder $builder)
    {
        $user = $this->authorizeStudio();
        $this->authorize('create', Document::class);
        $data = $this->extractValidatedOfficialRequestData($request);

        return $this->saveBatchDocumentToEadms(
            $request,
            $user,
            $builder->saveToTempFile($data),
            'official_request_letter',
            'ORL',
            'លិខិតគោរពជូន',
            'លិខិតគោរពជូន — ' . Str::limit($data['subject'], 120),
            $data['opening_paragraph'],
            implode(' | ', $data['references']),
            __('Official respectful request letter generated and registered into EADMS successfully!')
        );
    }
}
