<?php

namespace App\Http\Controllers;

use App\Models\DocumentLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuditLogController extends Controller
{
    /**
     * Display the system security audit trail.
     * Route middleware: role:admin,director
     * Controller guard: enforces admin,director as secondary layer.
     */
    public function index(Request $request)
    {
        // Secondary role guard (route middleware is the primary layer)
        $userRole = Auth::user()?->role?->role_name;
        if (!in_array($userRole, ['admin', 'director'])) {
            abort(403, 'អ្នកមិនមានសិទ្ធិចូលមើលកំណត់ហេតុប្រព័ន្ធទេ។ មានតែអ្នកគ្រប់គ្រងប្រព័ន្ធ ឬ នាយក ប៉ុណ្ណោះ។');
        }

        $query = DocumentLog::with(['user', 'document'])->orderBy('created_at', 'desc');

        // Optional filtering by module or action
        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }
        if ($request->filled('action_type')) {
            $query->where('action', $request->action_type);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('description', 'LIKE', "%{$search}%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'LIKE', "%{$search}%"));
            });
        }

        $logs = $query->paginate(30)->withQueryString();

        return view('audit.index', compact('logs'));
    }
}
