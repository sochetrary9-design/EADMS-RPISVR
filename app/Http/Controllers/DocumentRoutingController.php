<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentRouting;
use App\Models\DocumentStatusHistory;
use App\Models\DocumentLog;
use App\Models\Department;
use App\Models\User;
use App\Notifications\DocumentActivityNotification;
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

    // =========================================================
    //  FORWARD
    // =========================================================

    /**
     * Forward a document to a department or specific user.
     * Restricted to users who are authorized to view the document.
     */
    public function forward(Request $request, Document $document)
    {
        $this->authorize('view', $document);

        if ($document->status === 'archived') {
            return back()->with('error', __('Archived documents cannot be forwarded.'));
        }

        $request->validate([
            'receiver_dept_id' => 'nullable|exists:departments,department_id',
            'receiver_user_id' => 'nullable|exists:users,user_id',
            'remarks'          => 'nullable|string|max:2000',
        ]);

        if (!$request->filled('receiver_dept_id') && !$request->filled('receiver_user_id')) {
            return back()->with('error', __('Please select a department or recipient user.'));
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
                Auth::id(), 'FORWARD', 'document', $document->document_id,
                'បានបញ្ជូនបន្តឯកសារ លេខ៖ ' . $document->document_no,
            );
        });

        $this->notifyCreator($document, 'forwarded', "Document #{$document->document_no} has been forwarded");

        if ($request->filled('receiver_user_id')
            && (int) $request->receiver_user_id !== (int) Auth::id()
            && (int) $request->receiver_user_id !== (int) $document->created_by) {
            $receiver = User::find($request->receiver_user_id);
            $receiver?->notify(new DocumentActivityNotification(
                $document,
                'forwarded',
                "Document #{$document->document_no} forwarded to you",
                Auth::user()?->name
            ));
        }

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
        $this->authorize('approve', $document);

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
                Auth::id(), 'APPROVE', 'document', $document->document_id,
                'បានឯកភាព/អនុម័តឯកសារ លេខ៖ ' . $document->document_no,
            );
        });

        $this->notifyCreator($document, 'approved', "Document #{$document->document_no} has been approved");

        return back()->with('success', __('Document has been approved successfully!'));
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
        $this->authorize('reject', $document);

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
                Auth::id(), 'REJECT', 'document', $document->document_id,
                'បានបដិសេធឯកសារ លេខ៖ ' . $document->document_no,
            );
        });

        $this->notifyCreator($document, 'rejected', "Document #{$document->document_no} has been rejected");

        return back()->with('success', __('Document has been rejected.'));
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
        $this->authorize('returnForRevision', $document);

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
                Auth::id(), 'RETURN', 'document', $document->document_id,
                'បានត្រឡប់ឯកសារត្រឡប់ដើម្បីកែសម្រួល លេខ៖ ' . $document->document_no,
            );
        });

        $this->notifyCreator($document, 'returned', "Document #{$document->document_no} was returned for revision");

        return back()->with('success', __('Document has been returned for revision!'));
    }

    // =========================================================
    //  ADD COMMENT / REMARK
    // =========================================================

    /**
     * Add an administrative comment/minute without changing status.
     */
    public function comment(Request $request, Document $document)
    {
        $this->authorize('view', $document);

        $request->validate([
            'remarks' => 'required|string|min:2|max:2000',
        ]);

        DB::transaction(function () use ($request, $document) {
            DocumentRouting::create([
                'document_id' => $document->document_id,
                'sender_id'   => Auth::id(),
                'action'      => 'commented',
                'remarks'     => $request->remarks,
            ]);

            DocumentLog::record(
                Auth::id(), 'COMMENT', 'document', $document->document_id,
                'បានបន្ថែមចំណារ/មតិយោបល់លើឯកសារ លេខ៖ ' . $document->document_no,
            );
        });

        return back()->with('success', __('Comment/remark added successfully!'));
    }

    // =========================================================
    //  ARCHIVE
    // =========================================================

    /**
     * Archive an approved document.
     */
    public function archive(Request $request, Document $document)
    {
        $this->authorize('archive', $document);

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
                Auth::id(), 'ARCHIVE', 'document', $document->document_id,
                'បានដាក់បណ្ណាសារឯកសារ លេខ៖ ' . $document->document_no,
            );
        });

        $this->notifyCreator($document, 'archived', "Document #{$document->document_no} has been archived");

        return back()->with('success', __('Document has been archived!'));
    }

    // =========================================================
    //  PRIVATE HELPERS
    // =========================================================

    /**
     * Notify the document creator about a workflow status/action update.
     */
    private function notifyCreator(Document $document, string $action, string $message): void
    {
        $document->loadMissing('creator');
        if ($document->creator && (int) $document->created_by !== (int) Auth::id()) {
            $document->creator->notify(
                new DocumentActivityNotification(
                    $document,
                    $action,
                    $message,
                    Auth::user()?->name
                )
            );
        }
    }
}
