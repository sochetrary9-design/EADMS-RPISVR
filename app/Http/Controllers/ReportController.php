<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Document;
use App\Models\DocumentCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Authorize access and build a scoped, validated query shared by index and export.
     */
    private function buildFilteredQuery(Request $request): Builder
    {
        $user = Auth::user()->loadMissing('role');
        if (!in_array($user?->role?->role_name, ['admin', 'director', 'deputy_director', 'admin_staff', 'head_dept'], true)) {
            abort(403, __('You do not have permission to view reports.'));
        }

        $validated = $request->validate([
            'date_from'     => ['nullable', 'date'],
            'date_to'       => ['nullable', 'date', 'after_or_equal:date_from'],
            'department_id' => ['nullable', 'integer', 'exists:departments,department_id'],
            'category_id'   => ['nullable', 'integer', 'exists:document_categories,category_id'],
            'status'        => ['nullable', 'in:draft,pending_review,approved,rejected,archived'],
        ]);

        $query = Document::accessibleBy($user);

        if (!empty($validated['date_from'])) {
            $query->whereDate('created_at', '>=', $validated['date_from']);
        }
        if (!empty($validated['date_to'])) {
            $query->whereDate('created_at', '<=', $validated['date_to']);
        }
        if (!empty($validated['department_id'])) {
            $query->where('department_id', (int) $validated['department_id']);
        }
        if (!empty($validated['category_id'])) {
            $query->where('category_id', (int) $validated['category_id']);
        }
        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        return $query;
    }

    /**
     * Display the executive reports and analytics dashboard.
     */
    public function index(Request $request)
    {
        $query = $this->buildFilteredQuery($request);

        // ─── Summary Stats ───
        $totalDocs    = (clone $query)->count();
        $approvedDocs = (clone $query)->where('status', 'approved')->count();
        $pendingDocs  = (clone $query)->whereIn('status', ['draft', 'pending_review'])->count();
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
        $departments = Department::orderBy('department_name')->get();
        $categories  = DocumentCategory::orderBy('category_name')->get();

        return view('reports.index', compact(
            'totalDocs',
            'approvedDocs',
            'pendingDocs',
            'rejectedDocs',
            'deptBreakdown',
            'categoryBreakdown',
            'departments',
            'categories'
        ));
    }

    /**
     * Export filtered document report as a UTF-8 BOM CSV file (Excel Khmer-compatible).
     */
    public function export(Request $request): StreamedResponse
    {
        $query = $this->buildFilteredQuery($request)
            ->with(['category', 'department', 'creator'])
            ->latest('created_at');

        $filename = 'eadms-report-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            // Write UTF-8 BOM so Microsoft Excel renders Khmer Unicode cleanly
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                __('Document No'),
                __('Title'),
                __('Category'),
                __('Department'),
                __('Direction'),
                __('Security Level'),
                __('Status'),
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

            $query->chunk(200, function ($documents) use ($handle, $sanitizeCell) {
                foreach ($documents as $doc) {
                    fputcsv($handle, [
                        $sanitizeCell($doc->document_no),
                        $sanitizeCell($doc->title),
                        $sanitizeCell($doc->category?->category_name),
                        $sanitizeCell($doc->department?->department_name),
                        $sanitizeCell(__($doc->direction ?? '')),
                        $sanitizeCell(__($doc->security_level ?? '')),
                        $sanitizeCell(__($doc->status ?? '')),
                        $doc->issue_date ? $doc->issue_date->format('Y-m-d') : '',
                        $doc->receive_date ? $doc->receive_date->format('Y-m-d') : '',
                        $sanitizeCell($doc->creator?->name),
                        $doc->created_at ? $doc->created_at->format('Y-m-d H:i') : '',
                    ]);
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
