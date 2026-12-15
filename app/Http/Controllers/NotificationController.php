<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Mark a single notification as read and redirect safely to its target URL.
     */
    public function readAndRedirect(string $id)
    {
        $notification = Auth::user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        if ($notification->unread()) {
            $notification->markAsRead();
        }

        if (!empty($notification->data['document_id'])) {
            $document = Document::find($notification->data['document_id']);
            if (!$document) {
                return redirect()->route('documents.index')
                    ->with('warning', __('The referenced document is no longer available or has been deleted.'));
            }
            if (!Auth::user()->can('view', $document)) {
                return redirect()->route('documents.index')
                    ->with('warning', __('You no longer have permission to view that document.'));
            }
            return redirect()->route('documents.show', $document->document_id);
        }

        $targetUrl = $notification->data['url'] ?? null;

        return redirect($targetUrl ?: route('dashboard'));
    }

    /**
     * Mark all unread notifications for the authenticated user as read.
     */
    public function markAllAsRead(Request $request)
    {
        Auth::user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        if ($request->expectsJson()) {
            return response()->json([
                'status'       => 'ok',
                'unread_count' => 0,
            ]);
        }

        return back()->with('success', __('All notifications marked as read.'));
    }
}

