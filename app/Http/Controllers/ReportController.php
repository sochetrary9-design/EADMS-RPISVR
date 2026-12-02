<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Department;
use App\Models\DocumentCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * Display the executive reports and analytics dashboard.
     */
    public function index(Request $request)
    {
        // Require at least admin_staff to view reports
        if (!in_array(Auth::user()?->role?->role_name, ['admin', 'director', 'admin_staff', 'head_dept'])) {
            abort(403, 'អ្នកមិនមានសិទ្ធិចូលមើលរបាយការណ៍ទេ។');
        }

        $query = Document::query();

        // ─── Apply Filters ───
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // ─── Summary Stats ───
        // Clone query for independent aggregates
        $totalDocs = (clone $query)->count();
        $approvedDocs = (clone $query)->where('status', 'approved')->count();
        $pendingDocs = (clone $query)->whereIn('status', ['draft', 'pending_review'])->count();
        $rejectedDocs = (clone $query)->where('status', 'rejected')->count();

        // ─── Breakdown by Department ───
        $deptBreakdown = (clone $query)
            ->select('department_id', DB::raw('count(*) as count'))
            ->whereNotNull('department_id')
            ->groupBy('department_id')
            ->with('department')
            ->get();

        // ─── Breakdown by Category ───
        $categoryBreakdown = (clone $query)
            ->select('category_id', DB::raw('count(*) as count'))
            ->groupBy('category_id')
            ->with('category')
            ->get();

        // Data for dropdowns
        $departments = Department::all();
        $categories = DocumentCategory::all();

        return view('reports.index', compact(
            'totalDocs', 'approvedDocs', 'pendingDocs', 'rejectedDocs',
            'deptBreakdown', 'categoryBreakdown',
            'departments', 'categories'
        ));
    }
}
