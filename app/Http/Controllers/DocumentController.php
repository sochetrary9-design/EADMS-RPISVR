<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\Department;
use App\Models\DocumentFile;
use App\Models\DocumentLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class DocumentController extends Controller
{
    // ─── Roles that may CREATE / UPLOAD documents ────────────────────────
    private const CAN_CREATE = ['admin', 'head_dept', 'admin_staff'];

    // ─── Roles that may EDIT document metadata ───────────────────────────
    private const CAN_EDIT = ['admin', 'head_dept', 'admin_staff'];

    // ─── Roles that may DELETE (soft-delete) documents ───────────────────
    private const CAN_DELETE = ['admin', 'head_dept'];

    /**
     * Resolve the current user's role name.
     */
    private function userRole(): string
    {
        return Auth::user()?->role?->role_name ?? '';
    }

    /**
     * Display the paginated document list with search & filters.
     * All authenticated roles may view the list.
     */
    public function index(Request $request)
    {
        $user  = Auth::user();
        $role  = $this->userRole();
        $query = Document::with(['category', 'department', 'creator', 'files']);

        // ── staff sees only documents from their own department ──────────
        if ($role === 'staff') {
            $query->where('department_id', $user->department_id);
        }

        // Search by document number or title
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('document_no', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%");
            });
        }

        // Filter by department
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $documents   = $query->latest('created_at')->paginate(15)->withQueryString();
        $categories  = DocumentCategory::active()->get();
        $departments = Department::orderBy('department_name')->get();

        return view('documents.index', compact('documents', 'categories', 'departments'));
    }

    /**
     * Show the document upload / registration form.
     * Blocked for: director
     */
    public function create()
    {
        if (!in_array($this->userRole(), self::CAN_CREATE)) {
            abort(403, 'អ្នកមិនមានសិទ្ធិចុះបញ្ជីឯកសារថ្មីទេ។ (Cannot create documents)');
        }

        $categories  = DocumentCategory::active()->get();
        $departments = Department::orderBy('department_name')->get();
        return view('documents.create', compact('categories', 'departments'));
    }

    /**
     * Store a new document with uploaded files.
     * Blocked for: director
     */
    public function store(Request $request)
    {
        if (!in_array($this->userRole(), self::CAN_CREATE)) {
            abort(403, 'អ្នកមិនមានសិទ្ធិចុះបញ្ជីឯកសារថ្មីទេ។ (Cannot create documents)');
        }

        $request->validate([
            'document_no'    => 'required|string|max:80|unique:documents,document_no',
            'title'          => 'required|string|max:500',
            'category_id'    => 'required|exists:document_categories,category_id',
            'department_id'  => 'required|exists:departments,department_id',
            'issue_date'     => 'nullable|date',
            'receive_date'   => 'nullable|date',
            'security_level' => 'required|in:public,normal,confidential,secret',
            'description'    => 'nullable|string|max:2000',
            'files.*'        => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,png,jpg,jpeg|max:20480',
        ]);

        DB::beginTransaction();
        try {
            $document = Document::create([
                'document_no'    => $request->document_no,
                'title'          => $request->title,
                'category_id'    => $request->category_id,
                'department_id'  => $request->department_id,
                'created_by'     => Auth::id(),
                'description'    => $request->description,
                'issue_date'     => $request->issue_date,
                'receive_date'   => $request->receive_date,
                'status'         => 'draft',
                'security_level' => $request->security_level,
            ]);

            if ($request->hasFile('files')) {
                $isPrimary = true;
                foreach ($request->file('files') as $file) {
                    $originalName = $file->getClientOriginalName();
                    $extension    = strtolower($file->getClientOriginalExtension());
                    $storedName   = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName);
                    $filePath     = $file->storeAs('uploads/documents/' . date('Y/m'), $storedName, 'public');

                    DocumentFile::create([
                        'document_id'    => $document->document_id,
                        'uploaded_by'    => Auth::id(),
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

            DocumentLog::create([
                'document_id' => $document->document_id,
                'user_id'     => Auth::id(),
                'action'      => 'CREATE',
                'description' => 'បានចុះបញ្ជីឯកសារថ្មី លេខ៖ ' . $document->document_no,
                'ip_address'  => $request->ip(),
                'user_agent'  => $request->userAgent(),
            ]);

            DB::commit();
            return redirect()->route('documents.index')
                ->with('success', 'ចុះបញ្ជីឯកសារ "' . $document->document_no . '" បានជោគជ័យ!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'មានបញ្ហាពេលរក្សាទុក៖ ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display document details and file preview.
     * All authenticated roles may view.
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

        $departments = \App\Models\Department::orderBy('department_name')->get();
        $users       = \App\Models\User::with('role')->orderBy('name')->get();

        DocumentLog::record(
            Auth::id(), 'VIEW', 'document', $document->document_id,
            'បានចូលមើលព័ត៌មានឯកសារ',
        );

        return view('documents.show', compact('document', 'departments', 'users'));
    }

    /**
     * Show the edit form.
     * staff may only edit their own draft documents.
     */
    public function edit($id)
    {
        $document = Document::with('files')->findOrFail($id);
        $role     = $this->userRole();

        if (!in_array($role, self::CAN_EDIT)) {
            abort(403, 'អ្នកមិនមានសិទ្ធិកែប្រែឯកសារនេះទេ។ (Cannot edit documents)');
        }

        // staff can only edit their OWN draft documents
        if ($role === 'staff') {
            if ($document->created_by !== Auth::id() || $document->status !== 'draft') {
                abort(403, 'បុគ្គលិកធម្មតាអាចកែប្រែបានតែឯកសារសេចក្ដីព្រាងដែលខ្លួនបានបង្កើតប៉ុណ្ណោះ។ (Staff may only edit their own draft documents)');
            }
        }

        $categories  = DocumentCategory::active()->get();
        $departments = Department::orderBy('department_name')->get();
        return view('documents.edit', compact('document', 'categories', 'departments'));
    }

    /**
     * Update the document.
     * staff may only update their own draft documents.
     */
    public function update(Request $request, $id)
    {
        $document = Document::findOrFail($id);
        $role     = $this->userRole();

        if (!in_array($role, self::CAN_EDIT)) {
            abort(403, 'អ្នកមិនមានសិទ្ធិកែប្រែឯកសារនេះទេ។ (Cannot edit documents)');
        }

        // staff can only update their OWN draft documents
        if ($role === 'staff') {
            if ($document->created_by !== Auth::id() || $document->status !== 'draft') {
                abort(403, 'បុគ្គលិកធម្មតាអាចកែប្រែបានតែឯកសារសេចក្ដីព្រាងដែលខ្លួនបានបង្កើតប៉ុណ្ណោះ។ (Staff may only edit their own draft documents)');
            }
        }

        $request->validate([
            'document_no'    => 'required|string|max:80|unique:documents,document_no,' . $document->document_id . ',document_id',
            'title'          => 'required|string|max:500',
            'category_id'    => 'required|exists:document_categories,category_id',
            'department_id'  => 'required|exists:departments,department_id',
            'issue_date'     => 'nullable|date',
            'receive_date'   => 'nullable|date',
            'security_level' => 'required|in:public,normal,confidential,secret',
            'description'    => 'nullable|string|max:2000',
            'files.*'        => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,png,jpg,jpeg|max:20480',
        ]);

        DB::beginTransaction();
        try {
            $document->update([
                'document_no'    => $request->document_no,
                'title'          => $request->title,
                'category_id'    => $request->category_id,
                'department_id'  => $request->department_id,
                'description'    => $request->description,
                'issue_date'     => $request->issue_date,
                'receive_date'   => $request->receive_date,
                'security_level' => $request->security_level,
            ]);

            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $originalName = $file->getClientOriginalName();
                    $extension    = strtolower($file->getClientOriginalExtension());
                    $storedName   = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName);
                    $filePath     = $file->storeAs('uploads/documents/' . date('Y/m'), $storedName, 'public');

                    DocumentFile::create([
                        'document_id'    => $document->document_id,
                        'uploaded_by'    => Auth::id(),
                        'original_name'  => $originalName,
                        'file_name'      => $storedName,
                        'file_path'      => $filePath,
                        'file_extension' => $extension,
                        'mime_type'      => $file->getMimeType(),
                        'file_size'      => $file->getSize(),
                        'is_primary'     => false,
                        'version'        => $document->files()->count() + 1,
                    ]);
                }
                $document->update(['files_count' => $document->files()->count()]);
            }

            DocumentLog::create([
                'document_id' => $document->document_id,
                'user_id'     => Auth::id(),
                'action'      => 'UPDATE',
                'description' => 'បានកែប្រែព័ត៌មានឯកសារ លេខ៖ ' . $document->document_no,
                'ip_address'  => $request->ip(),
                'user_agent'  => $request->userAgent(),
            ]);

            DB::commit();
            return redirect()->route('documents.show', $document->document_id)
                ->with('success', 'ឯកសារត្រូវបានកែប្រែដោយជោគជ័យ!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'មានបញ្ហា៖ ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Soft-delete a document.
     * Restricted to admin and head_dept only.
     */
    public function destroy(Request $request, $id)
    {
        if (!in_array($this->userRole(), self::CAN_DELETE)) {
            abort(403, 'អ្នកមិនមានសិទ្ធិលុបឯកសារទេ។ (Cannot delete documents)');
        }

        $document = Document::findOrFail($id);

        DocumentLog::create([
            'document_id' => $document->document_id,
            'user_id'     => Auth::id(),
            'action'      => 'DELETE',
            'description' => 'បានលុបឯកសារ លេខ៖ ' . $document->document_no,
            'ip_address'  => $request->ip(),
            'user_agent'  => $request->userAgent(),
        ]);

        $document->delete();

        return redirect()->route('documents.index')
            ->with('success', 'ឯកសារ "' . $document->document_no . '" ត្រូវបានលុបដោយជោគជ័យ!');
    }
}