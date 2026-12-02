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

        // ─── Summary Statistics ────────────────────────────────────────
        $stats = [
            'total_documents'        => Document::count(),
            'pending_documents'      => Document::where('status', 'pending_review')->count(),
            'confidential_documents' => Document::whereIn('security_level', ['confidential', 'secret', 'top_secret'])->count(),
            'total_users'            => User::where('status', 'active')->count(),
        ];

        // ─── Recent Documents (last 6) ─────────────────────────────────
        $recentDocuments = Document::with(['category', 'department', 'creator'])
            ->latest('created_at')
            ->limit(6)
            ->get();

        // ─── Recent Activity Logs (last 8) ────────────────────────────
        // We will fetch DocumentRouting and DocumentLog to show recent history
        $recentLogs = DocumentLog::with(['user', 'document'])
            ->latest('created_at')
            ->limit(8)
            ->get();

        return view('dashboard.index', compact(
            'stats',
            'recentDocuments',
            'recentLogs'
        ));
    }
}
