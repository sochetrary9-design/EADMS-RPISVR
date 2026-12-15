<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocumentRequest;
use App\Http\Requests\UpdateDocumentRequest;
use App\Models\Department;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\DocumentFile;
use App\Models\DocumentLog;
use App\Models\DocumentStatusHistory;
use App\Models\User;
use App\Notifications\DocumentActivityNotification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    /**
     * Resolve the current user's role name.
     */
    private function userRole(): string
    {
        return Auth::user()?->role?->role_name ?? '';
    }

    /**
     * Display the paginated document list with search & filters (All Documents).
     */
    public function index(Request $request)
    {
        return $this->renderDocumentList($request, 'all');
    }

    /**
     * Display documents scoped exclusively to the current user's department.
     */
    public function myDepartment(Request $request)
    {
        return $this->renderDocumentList($request, 'my_department');
    }

    /**
     * Display confidential/secret documents (blocked for basic staff role).
     */
    public function confidential(Request $request)
    {
        if (!in_array($this->userRole(), ['admin', 'director', 'deputy_director', 'head_dept', 'admin_staff'], true)) {
            abort(403, 'អ្នកមិនមានសិទ្ធិចូលមើលឯកសារសម្ងាត់ទេ។ (Unauthorized)');
        }

        return $this->renderDocumentList($request, 'confidential');
    }

    /**
     * Build the scoped & filtered document list query shared by list views and CSV export.
     */
    private function buildFilteredListQuery(Request $request, string $pageScope = 'all'): Builder
    {
        $user = Auth::user();
        $this->authorize('viewAny', Document::class);

        if ($pageScope === 'confidential'
            && !in_array($this->userRole(), ['admin', 'director', 'deputy_director', 'head_dept', 'admin_staff'], true)) {
            abort(403, 'អ្នកមិនមានសិទ្ធិចូលមើលឯកសារសម្ងាត់ទេ។ (Unauthorized)');
        }

        $query = Document::with(['category', 'department', 'creator', 'files'])
            ->accessibleBy($user);

        if ($pageScope === 'my_department') {
            $query->where('department_id', $user->department_id);
        } elseif ($pageScope === 'confidential') {
            $query->whereIn('security_level', ['confidential', 'secret']);
            if ($request->filled('department_id')) {
                $query->where('department_id', $request->department_id);
            }
        } else {
            if ($request->filled('department_id')) {
                $query->where('department_id', $request->department_id);
            }

            if ($request->filled('security_level')) {
                if (in_array($request->security_level, ['confidential', 'secret'], true)
                    && $this->userRole() === 'staff') {
                    abort(403, 'អ្នកមិនមានសិទ្ធិចូលមើលឯកសារសម្ងាត់ទេ។ (Unauthorized)');
                }
                $query->where('security_level', $request->security_level);
            }
        }

        // Search by document number or title
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('document_no', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return $query;
    }

    /**
     * Shared query & view builder for All Documents, My Department, and Confidential scopes.
     */
    private function renderDocumentList(Request $request, string $pageScope = 'all')
    {
        $query       = $this->buildFilteredListQuery($request, $pageScope);
        $documents   = $query->latest('created_at')->paginate(15)->withQueryString();
        $categories  = DocumentCategory::active()->orderBy('category_id')->get();
        $departments = Department::orderBy(app()->getLocale() === 'en' ? 'name_en' : 'department_name')->get();

        return view('documents.index', compact('documents', 'categories', 'departments', 'pageScope'));
    }

    /**
     * Export filtered documents as UTF-8 BOM CSV for Excel and record an EXPORT audit log.
     */
    public function export(Request $request): StreamedResponse
    {
        $scopeInput = (string) $request->input('scope', 'all');
        $pageScope  = in_array($scopeInput, ['all', 'my_department', 'confidential'], true) ? $scopeInput : 'all';
        $query      = $this->buildFilteredListQuery($request, $pageScope)->latest('created_at');
        $count      = (clone $query)->count();
        $user       = Auth::user();

        DocumentLog::record(
            $user->user_id,
            'EXPORT',
            'document',
            null,
            'បាននាំចេញបញ្ជីឯកសារជា Excel/CSV (' . $count . ' ឯកសារ)'
        );

        $filename = 'eadms-documents-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                __('Document No'),
                __('Title'),
                __('Category'),
                __('Office / Department'),
                __('Security Level'),
                __('Status'),
                __('Files'),
                __('Issue Date'),
                __('Receive Date'),
                __('Registered By'),
                __('Created At'),
            ]);

            $sanitizeCell = static function ($value): string {
                $str = (string) ($value ?? '');
                if ($str !== '' && in_array($str[0], ['=', '+', '-', '@'], true)) {
                    return "'" . $str;
                }
                return $str;
            };

            $isEn = app()->getLocale() === 'en';

            $query->chunk(200, function ($rows) use ($handle, $sanitizeCell, $isEn) {
                foreach ($rows as $doc) {
                    $catName = $doc->category
                        ? ($isEn && !empty($doc->category->name_en) ? $doc->category->name_en : __($doc->category->category_name))
                        : '';
                    $deptName = $doc->department?->localized_name ?? '';

                    fputcsv($handle, [
                        $sanitizeCell($doc->document_no),
                        $sanitizeCell($doc->title),
                        $sanitizeCell($catName),
                        $sanitizeCell($deptName),
                        $sanitizeCell(__($doc->security_level)),
                        $sanitizeCell(__($doc->status)),
                        (string) ($doc->files_count ?? $doc->files->count()),
                        $doc->issue_date?->format('Y-m-d') ?? '',
                        $doc->receive_date?->format('Y-m-d') ?? '',
                        $sanitizeCell($doc->creator?->name ?? ''),
                        $doc->created_at?->format('Y-m-d H:i:s') ?? '',
                    ]);
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Show the document upload / registration form.
     * Blocked for: director.
     */
    public function create()
    {
        $this->authorize('create', Document::class);

        $categories  = DocumentCategory::active()->orderBy('category_id')->get();
        $departments = $this->userRole() === 'staff' && Auth::user()?->department_id
            ? Department::where('department_id', Auth::user()->department_id)->get()
            : Department::orderBy(app()->getLocale() === 'en' ? 'name_en' : 'department_name')->get();

        return view('documents.create', compact('categories', 'departments'));
    }

    /**
     * Store a new document with privately stored files inside a DB transaction.
     */
    public function store(StoreDocumentRequest $request)
    {
        $validated = $request->validated();
        $user = Auth::user();

        // Prevent staff from tampering department_id to another department
        $departmentId = ($this->userRole() === 'staff' && $user->department_id)
            ? $user->department_id
            : $validated['department_id'];

        $storedPaths = [];

        DB::beginTransaction();
        try {
            $document = Document::create([
                'document_no'    => $validated['document_no'],
                'title'          => $validated['title'],
                'category_id'    => $validated['category_id'],
                'department_id'  => $departmentId,
                'created_by'     => $user->user_id,
                'description'    => $validated['description'] ?? null,
                'issue_date'     => $validated['issue_date'] ?? null,
                'receive_date'   => $validated['receive_date'] ?? null,
                'status'         => 'draft',
                'security_level' => $validated['security_level'],
            ]);

            if ($request->hasFile('files')) {
                $isPrimary = true;
                foreach ($request->file('files') as $file) {
                    $originalName = $file->getClientOriginalName();
                    $extension    = strtolower($file->getClientOriginalExtension());
                    $storedName   = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName);
                    $filePath     = $file->storeAs('uploads/documents/' . date('Y/m'), $storedName, 'local');
                    $storedPaths[] = $filePath;

                    DocumentFile::create([
                        'document_id'    => $document->document_id,
                        'uploaded_by'    => $user->user_id,
                        'original_name'  => $originalName,
                        'file_name'      => $storedName,
                        'file_path'      => $filePath,
                        'file_extension' => $extension,
                        'mime_type'      => $file->getMimeType(),
                        'file_size'      => $file->getSize(),
                        'is_primary'     => $isPrimary,
                        'version'        => 1,
                    ]);
                    $isPrimary = false;
                }

                $document->update(['files_count' => $document->files()->count()]);
            }

            DocumentStatusHistory::create([
                'document_id' => $document->document_id,
                'changed_by'  => $user->user_id,
                'old_status'  => null,
                'new_status'  => 'draft',
                'remark'      => null,
            ]);

            DocumentLog::record(
                $user->user_id,
                'CREATE',
                'document',
                $document->document_id,
                'បានចុះបញ្ជីឯកសារថ្មី លេខ៖ ' . $document->document_no
            );

            DB::commit();

            // Notify active admin/approver users (excluding creator) after commit
            $approvers = User::active()
                ->where('user_id', '!=', $user->user_id)
                ->whereHas('role', fn ($q) => $q->whereIn('role_name', ['admin', 'director', 'deputy_director', 'head_dept']))
                ->get();

            if ($approvers->isNotEmpty()) {
                Notification::send(
                    $approvers,
                    new DocumentActivityNotification(
                        $document,
                        'created',
                        "New Document #{$document->document_no} submitted",
                        $user->name
                    )
                );
            }

            return redirect()->route('documents.index')
                ->with('success', __('Document ":doc" registered successfully!', ['doc' => $document->document_no]));
        } catch (\Throwable $e) {
            DB::rollBack();
            if (!empty($storedPaths)) {
                Storage::disk('local')->delete($storedPaths);
            }
            return back()->with('error', __('Failed to save document: ') . $e->getMessage())->withInput();
        }
    }

    /**
     * Display document details and file preview.
     */
    public function show($id)
    {
        $document = Document::with([
            'category', 'department', 'creator',
            'files',
            'statusHistory.changedBy',
            'routings.sender',
            'routings.receiverUser',
            'routings.receiverDept',
        ])->findOrFail($id);

        $this->authorize('view', $document);

        $departments = Department::orderBy('department_name')->get();
        $users       = User::with('role')->orderBy('name')->get();

        $viewDescription = $document->document_no
            ? 'បានចូលមើលព័ត៌មានឯកសារ លេខ៖ ' . $document->document_no
            : 'បានចូលមើលព័ត៌មានឯកសារ៖ ' . $document->title;

        DocumentLog::record(
            Auth::id(),
            'VIEW',
            'document',
            $document->document_id,
            $viewDescription
        );

        return view('documents.show', compact('document', 'departments', 'users'));
    }

    /**
     * Show the edit form.
     * Locked for approved/archived documents (except admin).
     */
    public function edit($id)
    {
        $document = Document::with('files')->findOrFail($id);

        if (in_array($document->status, ['approved', 'archived'], true) && $this->userRole() !== 'admin') {
            return redirect()->route('documents.show', $document->document_id)
                ->with('error', __('Approved or archived documents cannot be edited.'));
        }

        $this->authorize('update', $document);

        $categories  = DocumentCategory::active()->orderBy('category_id')->get();
        $departments = $this->userRole() === 'staff' && Auth::user()?->department_id
            ? Department::where('department_id', Auth::user()->department_id)->get()
            : Department::orderBy('department_name')->get();

        return view('documents.edit', compact('document', 'categories', 'departments'));
    }

    /**
     * Update the document and append any new private files inside a DB transaction.
     */
    public function update(UpdateDocumentRequest $request, $id)
    {
        $document  = Document::findOrFail($id);
        $validated = $request->validated();
        $user      = Auth::user();

        $departmentId = ($this->userRole() === 'staff' && $user->department_id)
            ? $user->department_id
            : $validated['department_id'];

        $storedPaths = [];

        DB::beginTransaction();
        try {
            $oldValues = $document->only([
                'document_no', 'title', 'category_id', 'department_id',
                'issue_date', 'receive_date', 'security_level',
            ]);

            $document->update([
                'document_no'    => $validated['document_no'],
                'title'          => $validated['title'],
                'category_id'    => $validated['category_id'],
                'department_id'  => $departmentId,
                'description'    => $validated['description'] ?? null,
                'issue_date'     => $validated['issue_date'] ?? null,
                'receive_date'   => $validated['receive_date'] ?? null,
                'security_level' => $validated['security_level'],
            ]);

            if ($request->hasFile('files')) {
                $existingCount = $document->files()->count();
                foreach ($request->file('files') as $file) {
                    $originalName = $file->getClientOriginalName();
                    $extension    = strtolower($file->getClientOriginalExtension());
                    $storedName   = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName);
                    $filePath     = $file->storeAs('uploads/documents/' . date('Y/m'), $storedName, 'local');
                    $storedPaths[] = $filePath;
                    $existingCount++;

                    DocumentFile::create([
                        'document_id'    => $document->document_id,
                        'uploaded_by'    => $user->user_id,
                        'original_name'  => $originalName,
                        'file_name'      => $storedName,
                        'file_path'      => $filePath,
                        'file_extension' => $extension,
                        'mime_type'      => $file->getMimeType(),
                        'file_size'      => $file->getSize(),
                        'is_primary'     => $existingCount === 1,
                        'version'        => $existingCount,
                    ]);
                }
                $document->update(['files_count' => $document->files()->count()]);
            }

            DocumentLog::record(
                $user->user_id,
                'UPDATE',
                'document',
                $document->document_id,
                'បានកែប្រែព័ត៌មានឯកសារ លេខ៖ ' . $document->document_no,
                $oldValues,
                $document->only(array_keys($oldValues))
            );

            DB::commit();

            // Notify the document creator when another user updates it
            $document->loadMissing('creator');
            if ($document->creator && (int) $document->created_by !== (int) $user->user_id) {
                $document->creator->notify(
                    new DocumentActivityNotification(
                        $document,
                        'updated',
                        "Document #{$document->document_no} has been updated",
                        $user->name
                    )
                );
            }

            return redirect()->route('documents.show', $document->document_id)
                ->with('success', __('Document updated successfully!'));
        } catch (\Throwable $e) {
            DB::rollBack();
            if (!empty($storedPaths)) {
                Storage::disk('local')->delete($storedPaths);
            }
            return back()->with('error', __('Failed to update document: ') . $e->getMessage())->withInput();
        }
    }

    /**
     * Soft-delete a document safely inside a transaction.
     */
    public function destroy(Request $request, $id)
    {
        $document = Document::findOrFail($id);
        $this->authorize('delete', $document);

        DB::transaction(function () use ($document) {
            DocumentLog::record(
                Auth::id(),
                'DELETE',
                'document',
                $document->document_id,
                'បានលុបឯកសារ លេខ៖ ' . $document->document_no
            );

            $document->delete();
        });

        return redirect()->route('documents.index')
            ->with('success', __('Document ":doc" deleted successfully!', ['doc' => $document->document_no]));
    }

    /**
     * Serve an authorized private file download.
     */
    public function downloadFile(Document $document, DocumentFile $file)
    {
        return $this->serveDocumentFile($document, $file, true);
    }

    /**
     * Serve an authorized inline preview when supported.
     */
    public function previewFile(Document $document, DocumentFile $file)
    {
        return $this->serveDocumentFile($document, $file, false);
    }

    /**
     * Authorize, verify existence, audit confidential access, and stream file from private/legacy storage.
     */
    private function serveDocumentFile(Document $document, DocumentFile $file, bool $asDownload)
    {
        if ((int) $file->document_id !== (int) $document->document_id) {
            abort(404);
        }

        $this->authorize('view', $document);

        $disk = $file->resolveDisk();
        if (!$disk) {
            return back()->with('error', __('Requested file was not found on storage.'));
        }

        if (in_array($document->security_level, ['confidential', 'secret'], true)) {
            $action = $asDownload ? 'DOWNLOAD' : 'VIEW';
            $prefix = $asDownload
                ? 'បានទាញយកឯកសារសម្ងាត់ លេខ៖ '
                : 'បានបើកមើលឯកសារសម្ងាត់ លេខ៖ ';

            DocumentLog::record(
                Auth::id(),
                $action,
                'document',
                $document->document_id,
                $prefix . $document->document_no . ' (' . ($file->original_name ?? $file->file_name) . ')'
            );
        }

        $safeName = preg_replace('/[\/\\\\:*?"<>|]/', '_', $file->original_name ?: $file->file_name);
        $fullPath = Storage::disk($disk)->path($file->file_path);

        if ($asDownload) {
            return response()->download($fullPath, $safeName);
        }

        return response()->file($fullPath, [
            'Content-Disposition' => 'inline; filename="' . addslashes($safeName) . '"',
        ]);
    }
}
