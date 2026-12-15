<?php

namespace App\Http\Controllers;

use App\Models\DocumentLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AuditLogController extends Controller
{
    /**
     * Authorize access and return the filtered Audit Log query.
     */
    private function buildFilteredQuery(Request $request): Builder
    {
        $userRole = Auth::user()?->role?->role_name;
        if (!in_array($userRole, ['admin', 'director', 'deputy_director'], true)) {
            abort(403, 'អ្នកមិនមានសិទ្ធិចូលមើលកំណត់ហេតុប្រព័ន្ធទេ។ មានតែអ្នកគ្រប់គ្រងប្រព័ន្ធ ឬ នាយក ប៉ុណ្ណោះ។');
        }

        $validated = $request->validate([
            'module'      => ['nullable', 'string', 'max:60'],
            'action_type' => ['nullable', 'string', 'max:60'],
            'user_id'     => ['nullable', 'integer', 'exists:users,user_id'],
            'date_from'   => ['nullable', 'date'],
            'date_to'     => ['nullable', 'date', 'after_or_equal:date_from'],
            'search'      => ['nullable', 'string', 'max:150'],
        ]);

        $query = DocumentLog::with(['user.role', 'document'])->orderByDesc('created_at');

        if (!empty($validated['module'])) {
            $query->where('module', $validated['module']);
        }

        if (!empty($validated['action_type'])) {
            $action = strtoupper(trim($validated['action_type']));
            if ($action === 'EXPORT') {
                $query->whereIn('action', ['EXPORT', 'DOWNLOAD']);
            } else {
                $query->where('action', $action);
            }
        }

        if (!empty($validated['user_id'])) {
            $query->where('user_id', (int) $validated['user_id']);
        }

        if (!empty($validated['date_from'])) {
            $query->whereDate('created_at', '>=', $validated['date_from']);
        }

        if (!empty($validated['date_to'])) {
            $query->whereDate('created_at', '<=', $validated['date_to']);
        }

        if (!empty($validated['search'])) {
            $search = trim($validated['search']);
            $query->where(function (Builder $q) use ($search) {
                $q->where('description', 'LIKE', "%{$search}%")
                    ->orWhere('ip_address', 'LIKE', "%{$search}%")
                    ->orWhere('module', 'LIKE', "%{$search}%")
                    ->orWhere('action', 'LIKE', "%{$search}%")
                    ->orWhereHas('user', fn (Builder $u) => $u->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('username', 'LIKE', "%{$search}%"))
                    ->orWhereHas('document', fn (Builder $d) => $d->where('document_no', 'LIKE', "%{$search}%"));
            });
        }

        return $query;
    }

    /**
     * Map raw database module identifiers to human-readable English/translatable labels.
     */
    public static function moduleLabel(?string $module): string
    {
        return match (strtolower(trim((string) $module))) {
            'user_profile', 'profile', 'profiles' => 'Staff Profiles',
            'user', 'users'                       => 'User Management',
            'document', 'documents'               => 'Documents',
            'document_template', 'template'       => 'Document Templates',
            'department', 'departments'           => 'Departments',
            'category', 'categories'              => 'Categories',
            'auth', 'authentication'              => 'Authentication',
            'report', 'reports'                   => 'Reports',
            ''                                    => 'System',
            default                               => ucwords(str_replace('_', ' ', (string) $module)),
        };
    }

    /**
     * Display the system security audit trail.
     * Route middleware: role:admin,director
     */
    public function index(Request $request)
    {
        $logs = $this->buildFilteredQuery($request)->paginate(30)->withQueryString();

        $users = User::withTrashed()
            ->orderBy('name')
            ->get(['user_id', 'name', 'username']);

        $coreActions = ['CREATE', 'UPDATE', 'DELETE', 'EXPORT', 'IMPORT', 'LOGIN'];
        $dbActions   = DocumentLog::query()
            ->select('action')
            ->distinct()
            ->pluck('action')
            ->map(fn ($a) => strtoupper((string) $a))
            ->filter(fn ($a) => $a !== '' && $a !== 'DOWNLOAD')
            ->values()
            ->all();

        $actionOptions = array_values(array_unique(array_merge($coreActions, $dbActions)));

        $moduleOptions = [
            'document'          => 'Documents',
            'user_profile'      => 'Staff Profiles',
            'user'              => 'User Management',
            'document_template' => 'Document Templates',
            'department'        => 'Departments',
            'category'          => 'Categories',
            'auth'              => 'Authentication',
        ];

        return view('audit.index', compact('logs', 'users', 'actionOptions', 'moduleOptions'));
    }

    /**
     * Export filtered audit logs as UTF-8 BOM CSV (Admin only).
     */
    public function export(Request $request): StreamedResponse
    {
        $userRole = Auth::user()?->role?->role_name;
        if ($userRole !== 'admin') {
            abort(403, __('Only system administrators can export audit logs.'));
        }

        $query    = $this->buildFilteredQuery($request);
        $filename = 'eadms-audit-logs-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                __('Date'),
                __('Time'),
                __('User'),
                __('Role'),
                __('Action'),
                __('Module'),
                __('Description'),
                __('Document No'),
                __('IP Address'),
                __('User Agent'),
            ]);

            $sanitizeCell = static function ($value): string {
                $str = (string) ($value ?? '');
                if ($str !== '' && in_array($str[0], ['=', '+', '-', '@'], true)) {
                    return "'" . $str;
                }
                return $str;
            };

            $query->chunk(250, function ($rows) use ($handle, $sanitizeCell) {
                foreach ($rows as $log) {
                    fputcsv($handle, [
                        $log->created_at?->format('Y-m-d') ?? '',
                        $log->created_at?->format('H:i:s') ?? '',
                        $sanitizeCell($log->user ? $log->user->name : __('System')),
                        $sanitizeCell($log->user?->role?->role_name ?? ''),
                        $sanitizeCell(strtoupper((string) $log->action)),
                        $sanitizeCell(__(self::moduleLabel($log->module))),
                        $sanitizeCell($log->localized_description),
                        $sanitizeCell($log->document?->document_no ?? ''),
                        $sanitizeCell($log->ip_address ?? ''),
                        $sanitizeCell($log->user_agent ?? ''),
                    ]);
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
