<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\User;
use App\Models\DocumentLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard with summary statistics.
     */
    public function index()
    {
        $user = Auth::user()->load(['role', 'department']);
        $userRole = $user->role?->role_name ?? '';
        $scopedDocs = Document::accessibleBy($user);

        // ─── Summary Statistics (scoped to user visibility) ────────────
        $stats = [
            'total_documents'        => (clone $scopedDocs)->count(),
            'pending_documents'      => (clone $scopedDocs)->where('status', 'pending_review')->count(),
            'confidential_documents' => (clone $scopedDocs)->whereIn('security_level', ['confidential', 'secret', 'top_secret'])->count(),
            'total_users'            => User::where('status', 'active')->count(),
        ];

        // ─── Recent Documents (last 6 accessible) ──────────────────────
        $recentDocuments = Document::accessibleBy($user)
            ->with(['category', 'department', 'creator'])
            ->latest('created_at')
            ->limit(6)
            ->get();

        // ─── Recent Activity Logs (last 8, excluding noisy VIEW actions) ─
        $recentLogsQuery = DocumentLog::with(['user', 'document'])
            ->whereNotIn('action', ['VIEW', 'view', 'viewed']);

        if (!in_array($userRole, ['admin', 'director', 'deputy_director'], true)) {
            $recentLogsQuery->where(function ($q) use ($user) {
                $q->whereNull('document_id')
                  ->orWhereHas('document', fn ($docQ) => $docQ->accessibleBy($user));
            });
        }

        $recentLogs = $recentLogsQuery->latest('created_at')->limit(8)->get();

        return view('dashboard.index', compact(
            'stats',
            'recentDocuments',
            'recentLogs'
        ));
    }
}
