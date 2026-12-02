<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentRouting;
use App\Models\DocumentStatusHistory;
use App\Models\DocumentLog;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DocumentRoutingController extends Controller
{
    // ─── Status transition map: which statuses each action moves TO ──────
    private const STATUS_MAP = [
        'approved'  => 'approved',
        'rejected'  => 'rejected',
        'returned'  => 'draft',
        'archived'  => 'archived',
        'forwarded' => 'pending_review',
        'commented' => null, // no status change
    ];

    // ─── Role that may APPROVE (final sign-off authority) ────────────────
    // Per RPITSSVR policy: ONLY the Director has final approval authority.
    private const APPROVE_ROLES = ['director'];

    // ─── Roles allowed to REJECT / RETURN for revision ───────────────────
    private const REJECT_ROLES = ['director'];

    // =========================================================
    //  FORWARD
    // =========================================================

    /**
     * Forward a document to a department or specific user.
     * Any authenticated user may forward.
     */
    public function forward(Request $request, Document $document)
    {
        $request->validate([
            'receiver_dept_id' => 'nullable|exists:departments,department_id',
            'receiver_user_id' => 'nullable|exists:users,user_id',
            'remarks'          => 'nullable|string|max:2000',
        ]);

        if (!$request->filled('receiver_dept_id') && !$request->filled('receiver_user_id')) {
            return back()->with('error', 'សូមជ្រើសរើសការិយាល័យ ឬ អ្នកទទួលឯកសារ។');
        }

        DB::transaction(function () use ($request, $document) {
            $oldStatus = $document->status;

            // Record the routing event
            DocumentRouting::create([
                'document_id'      => $document->document_id,
                'sender_id'        => Auth::id(),
                'receiver_user_id' => $request->receiver_user_id,
                'receiver_dept_id' => $request->receiver_dept_id,
                'action'           => 'forwarded',
                'remarks'          => $request->remarks,
            ]);

            // Move status to pending_review if still draft
            if ($document->status === 'draft') {
                $document->update(['status' => 'pending_review']);

                DocumentStatusHistory::create([
                    'document_id' => $document->document_id,
                    'changed_by'  => Auth::id(),
                    'old_status'  => $oldStatus,
                    'new_status'  => 'pending_review',
                    'remark'      => $request->remarks,
                ]);
            }

            DocumentLog::record(
                Auth::id(), 'forwarded', 'document', $document->document_id,
                'បានបញ្ជូនបន្តឯកសារ លេខ៖ ' . $document->document_no,
            );
        });

        return back()->with('success', 'ឯកសារត្រូវបានបញ្ជូនបន្តដោយជោគជ័យ!');
    }

    // =========================================================
    //  APPROVE
    // =========================================================

    /**
     * Approve a document.
     * STRICTLY restricted to the Director role only.
     */
    public function approve(Request $request, Document $document)
    {
        $this->authorizeRole(self::APPROVE_ROLES);

        $request->validate([
            'remarks' => 'nullable|string|max:2000',
        ]);

        DB::transaction(function () use ($request, $document) {
            $oldStatus = $document->status;
            $document->update(['status' => 'approved']);

            DocumentRouting::create([
                'document_id' => $document->document_id,
                'sender_id'   => Auth::id(),
                'action'      => 'approved',
                'remarks'     => $request->remarks,
            ]);

            DocumentStatusHistory::create([
                'document_id' => $document->document_id,
                'changed_by'  => Auth::id(),
                'old_status'  => $oldStatus,
                'new_status'  => 'approved',
                'remark'      => $request->remarks,
            ]);

            DocumentLog::record(
                Auth::id(), 'approved', 'document', $document->document_id,
                'បានឯកភាព/អនុម័តឯកសារ លេខ៖ ' . $document->document_no,
            );
        });

        return back()->with('success', 'ឯកសារត្រូវបានឯកភាព/អនុម័តដោយជោគជ័យ!');
    }

    // =========================================================
    //  REJECT
    // =========================================================

    /**
     * Reject a document. Requires an official remark.
     * Allowed for admin, director, head_dept.
     */
    public function reject(Request $request, Document $document)
    {
        $this->authorizeRole(self::REJECT_ROLES);

        $request->validate([
            'remarks' => 'required|string|min:5|max:2000',
        ]);

        DB::transaction(function () use ($request, $document) {
            $oldStatus = $document->status;
            $document->update(['status' => 'rejected']);

            DocumentRouting::create([
                'document_id' => $document->document_id,
                'sender_id'   => Auth::id(),
                'action'      => 'rejected',
                'remarks'     => $request->remarks,
            ]);

            DocumentStatusHistory::create([
                'document_id' => $document->document_id,
                'changed_by'  => Auth::id(),
                'old_status'  => $oldStatus,
                'new_status'  => 'rejected',
                'remark'      => $request->remarks,
            ]);

            DocumentLog::record(
                Auth::id(), 'rejected', 'document', $document->document_id,
                'បានបដិសេធឯកសារ លេខ៖ ' . $document->document_no,
            );
        });

        return back()->with('success', 'ឯកសារត្រូវបានបដិសេធ។');
    }

    // =========================================================
    //  RETURN / SEND BACK FOR REVISION
    // =========================================================

    /**
     * Return a document for revision (sets back to draft).
     * Allowed for admin, director, head_dept.
     */
    public function returnForRevision(Request $request, Document $document)
    {
        $this->authorizeRole(self::REJECT_ROLES);

        $request->validate([
            'remarks' => 'required|string|min:5|max:2000',
        ]);

        DB::transaction(function () use ($request, $document) {
            $oldStatus = $document->status;
            $document->update(['status' => 'draft']);

            DocumentRouting::create([
                'document_id' => $document->document_id,
                'sender_id'   => Auth::id(),
                'action'      => 'returned',
                'remarks'     => $request->remarks,
            ]);

            DocumentStatusHistory::create([
                'document_id' => $document->document_id,
                'changed_by'  => Auth::id(),
                'old_status'  => $oldStatus,
                'new_status'  => 'draft',
                'remark'      => $request->remarks,
            ]);

            DocumentLog::record(
                Auth::id(), 'returned', 'document', $document->document_id,
                'បានត្រឡប់ឯកសារត្រឡប់ដើម្បីកែសម្រួល លេខ៖ ' . $document->document_no,
            );
        });

        return back()->with('success', 'ឯកសារត្រូវបានត្រឡប់ដើម្បីកែសម្រួល!');
    }

    // =========================================================
    //  ADD COMMENT / REMARK
    // =========================================================

    /**
     * Add an administrative comment/minute without changing status.
     */
    public function comment(Request $request, Document $document)
    {
        $request->validate([
            'remarks' => 'required|string|min:2|max:2000',
        ]);

        DocumentRouting::create([
            'document_id' => $document->document_id,
            'sender_id'   => Auth::id(),
            'action'      => 'commented',
            'remarks'     => $request->remarks,
        ]);

        DocumentLog::record(
            Auth::id(), 'commented', 'document', $document->document_id,
            'បានបន្ថែមចំណារ/មតិយោបល់លើឯកសារ លេខ៖ ' . $document->document_no,
        );

        return back()->with('success', 'ចំណារ/មតិត្រូវបានបន្ថែមដោយជោគជ័យ!');
    }

    // =========================================================
    //  ARCHIVE
    // =========================================================

    /**
     * Archive an approved document.
     */
    public function archive(Request $request, Document $document)
    {
        $this->authorizeRole(['admin', 'admin_staff']);

        $request->validate([
            'remarks' => 'nullable|string|max:2000',
        ]);

        DB::transaction(function () use ($request, $document) {
            $oldStatus = $document->status;
            $document->update(['status' => 'archived']);

            DocumentRouting::create([
                'document_id' => $document->document_id,
                'sender_id'   => Auth::id(),
                'action'      => 'archived',
                'remarks'     => $request->remarks,
            ]);

            DocumentStatusHistory::create([
                'document_id' => $document->document_id,
                'changed_by'  => Auth::id(),
                'old_status'  => $oldStatus,
                'new_status'  => 'archived',
                'remark'      => $request->remarks,
            ]);

            DocumentLog::record(
                Auth::id(), 'archived', 'document', $document->document_id,
                'បានដាក់បណ្ណាសារឯកសារ លេខ៖ ' . $document->document_no,
            );
        });

        return back()->with('success', 'ឯកសារត្រូវបានដាក់ក្នុងបណ្ណាសារ!');
    }

    // =========================================================
    //  PRIVATE HELPERS
    // =========================================================

    /**
     * Simple role gate — redirects with error if user's role is not in the list.
     */
    private function authorizeRole(array $allowedRoles): void
    {
        $role = Auth::user()?->role?->role_name;
        if (!in_array($role, $allowedRoles)) {
            abort(403, 'អ្នកមិនមានសិទ្ធិធ្វើសកម្មភាពនេះទេ។ (Unauthorized)');
        }
    }
}
