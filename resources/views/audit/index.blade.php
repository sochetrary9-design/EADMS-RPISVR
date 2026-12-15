@extends('layouts.admin')

@section('title', __('Audit Logs'))
@section('page-title', __('Audit Logs'))
@section('breadcrumb', __('EADMS / Audit Logs'))

@section('content')
<div x-data="auditLogViewer()" class="flex flex-col gap-6">

    {{-- ── Header ── --}}
    <x-page-header :title="__('Audit Logs')" :subtitle="__('High security reference for directors and system administrators.')">
        <x-slot:actions>
            @if(auth()->user()?->hasRole('admin'))
                <a href="{{ route('audit.export', request()->query()) }}"
                   class="btn-primary min-h-[42px] inline-flex items-center gap-2 px-4 py-2 text-sm font-khmer whitespace-nowrap shadow-sm hover:shadow transition-all no-underline">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    <span>{{ __('Export CSV') }}</span>
                </a>
            @endif
        </x-slot:actions>
    </x-page-header>

    {{-- ── Filter Controls ── --}}
    <x-card-container class="p-4 sm:p-5">
        <form action="{{ route('audit.index') }}" method="GET" class="flex flex-col gap-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
                {{-- Search --}}
                <div class="sm:col-span-2 lg:col-span-3">
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 font-khmer">{{ __('Search') }}</label>
                    <div class="relative">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="{{ __('Search...') }}"
                               class="eadms-input w-full pl-9 min-h-[40px] text-sm font-khmer">
                    </div>
                </div>

                {{-- Action --}}
                <div class="lg:col-span-2">
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 font-khmer">{{ __('Action') }}</label>
                    <select name="action_type" class="eadms-input w-full min-h-[40px] text-sm font-khmer">
                        <option value="">{{ __('All Actions') }}</option>
                        @foreach($actionOptions as $act)
                            <option value="{{ $act }}" @selected(strtoupper((string) request('action_type')) === $act)>
                                {{ $act }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- User --}}
                <div class="lg:col-span-2">
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 font-khmer">{{ __('User') }}</label>
                    <select name="user_id" class="eadms-input w-full min-h-[40px] text-sm font-khmer">
                        <option value="">{{ __('All Users') }}</option>
                        @foreach($users as $u)
                            <option value="{{ $u->user_id }}" @selected((string) request('user_id') === (string) $u->user_id)>
                                {{ $u->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Module --}}
                <div class="lg:col-span-2">
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 font-khmer">{{ __('Module') }}</label>
                    <select name="module" class="eadms-input w-full min-h-[40px] text-sm font-khmer">
                        <option value="">{{ __('All Modules') }}</option>
                        @foreach($moduleOptions as $modKey => $modLabel)
                            <option value="{{ $modKey }}" @selected((string) request('module') === $modKey)>
                                {{ __($modLabel) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Date Range --}}
                <div class="sm:col-span-2 lg:col-span-3 grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 font-khmer">{{ __('Start Date') }}</label>
                        <input type="date"
                               name="date_from"
                               value="{{ request('date_from') }}"
                               class="eadms-input w-full min-h-[40px] text-xs sm:text-sm font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1 font-khmer">{{ __('End Date') }}</label>
                        <input type="date"
                               name="date_to"
                               value="{{ request('date_to') }}"
                               class="eadms-input w-full min-h-[40px] text-xs sm:text-sm font-mono">
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-2 pt-1">
                @if(request()->hasAny(['search', 'action_type', 'user_id', 'module', 'date_from', 'date_to']) && count(array_filter(request()->only(['search', 'action_type', 'user_id', 'module', 'date_from', 'date_to']))) > 0)
                    <a href="{{ route('audit.index') }}"
                       class="btn-outline min-h-[40px] px-4 inline-flex items-center gap-1.5 text-sm font-khmer no-underline">
                        <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        <span>{{ __('Reset Filters') }}</span>
                    </a>
                @endif
                <button type="submit"
                        class="btn-primary min-h-[40px] px-5 inline-flex items-center gap-1.5 text-sm font-khmer cursor-pointer">
                    <i data-lucide="filter" class="w-4 h-4"></i>
                    <span>{{ __('Filter') }}</span>
                </button>
            </div>
        </form>
    </x-card-container>

    {{-- ── Logs Table ── --}}
    <x-card-container class="p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="eadms-table font-khmer text-sm min-w-[1050px] w-full">
                <thead>
                    <tr>
                        <th class="px-5 py-4 w-[130px] font-bold whitespace-nowrap">{{ __('DATE') }}</th>
                        <th class="px-5 py-4 w-[200px] font-bold">{{ __('USER') }}</th>
                        <th class="px-5 py-4 w-[125px] font-bold">{{ __('ACTION') }}</th>
                        <th class="px-5 py-4 font-bold">{{ __('Description') }}</th>
                        <th class="px-5 py-4 w-[170px] font-bold">{{ __('MODULE') }}</th>
                        <th class="px-5 py-4 w-[130px] font-bold whitespace-nowrap">{{ __('IP ADDRESS') }}</th>
                        <th class="px-5 py-4 w-[130px] font-bold text-center whitespace-nowrap">{{ __('DETAILS') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    @php
                        $actionUpper = strtoupper((string) $log->action);
                        $badgeClass = match($actionUpper) {
                            'CREATE'               => 'bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-400 dark:border-emerald-800/50',
                            'UPDATE'               => 'bg-blue-50 text-blue-700 border border-blue-200 dark:bg-blue-950/40 dark:text-blue-400 dark:border-blue-800/50',
                            'DELETE'               => 'bg-red-50 text-red-700 border border-red-200 dark:bg-red-950/40 dark:text-red-400 dark:border-red-800/50',
                            'EXPORT', 'DOWNLOAD'   => 'bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-950/40 dark:text-amber-400 dark:border-amber-800/50',
                            'IMPORT'               => 'bg-teal-50 text-teal-700 border border-teal-200 dark:bg-teal-950/40 dark:text-teal-400 dark:border-teal-800/50',
                            'APPROVE'              => 'bg-green-50 text-green-700 border border-green-200 dark:bg-green-950/40 dark:text-green-400 dark:border-green-800/50',
                            'REJECT'               => 'bg-rose-50 text-rose-700 border border-rose-200 dark:bg-rose-950/40 dark:text-rose-400 dark:border-rose-800/50',
                            'RETURN', 'COMMENT'    => 'bg-orange-50 text-orange-700 border border-orange-200 dark:bg-orange-950/40 dark:text-orange-400 dark:border-orange-800/50',
                            'FORWARD'              => 'bg-sky-50 text-sky-700 border border-sky-200 dark:bg-sky-950/40 dark:text-sky-400 dark:border-sky-800/50',
                            'ARCHIVE'              => 'bg-violet-50 text-violet-700 border border-violet-200 dark:bg-violet-950/40 dark:text-violet-400 dark:border-violet-800/50',
                            'LOGIN'                => 'bg-purple-50 text-purple-700 border border-purple-200 dark:bg-purple-950/40 dark:text-purple-400 dark:border-purple-800/50',
                            default                => 'bg-slate-100 text-slate-700 border border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700',
                        };

                        $moduleRaw = strtolower(trim((string) $log->module));
                        $moduleLabel = __(\App\Http\Controllers\AuditLogController::moduleLabel($log->module));
                        $moduleBadgeClass = match($moduleRaw) {
                            'user_profile', 'profile', 'profiles' => 'bg-teal-50 text-teal-700 border border-teal-200 dark:bg-teal-950/40 dark:text-teal-300 dark:border-teal-800/50',
                            'user', 'users'                       => 'bg-indigo-50 text-indigo-700 border border-indigo-200 dark:bg-indigo-950/40 dark:text-indigo-300 dark:border-indigo-800/50',
                            'document', 'documents'               => 'bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-300 dark:border-emerald-800/50',
                            'document_template', 'template'       => 'bg-cyan-50 text-cyan-700 border border-cyan-200 dark:bg-cyan-950/40 dark:text-cyan-300 dark:border-cyan-800/50',
                            default                               => 'bg-slate-100 text-slate-700 border border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700',
                        };

                        $detailPayload = [
                            'log_id'      => $log->log_id,
                            'timestamp'   => $log->created_at?->format('Y-m-d H:i:s') ?? '—',
                            'user'        => $log->user ? $log->user->name : __('System'),
                            'role'        => $log->user?->role?->role_name ?? '—',
                            'action'      => $actionUpper,
                            'module'      => $moduleLabel,
                            'description' => $log->localized_description,
                            'document_no' => $log->document?->document_no,
                            'document_url'=> $log->document ? route('documents.show', $log->document_id) : null,
                            'ip_address'  => $log->ip_address ?? '—',
                            'user_agent'  => $log->user_agent ?? '—',
                            'old_values'  => $log->old_values,
                            'new_values'  => $log->new_values,
                        ];
                    @endphp
                    <tr class="border-b border-slate-100 dark:border-slate-700/60 hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors">
                        {{-- DATE (line 1: Y-m-d, line 2: H:i, never wrap YYYY-MM-DD) --}}
                        <td class="px-5 py-4 font-mono text-xs whitespace-nowrap">
                            <div class="whitespace-nowrap font-semibold text-slate-700 dark:text-slate-200">
                                {{ $log->created_at->format('Y-m-d') }}
                            </div>
                            <div class="whitespace-nowrap text-slate-400 dark:text-slate-500 mt-0.5">
                                {{ $log->created_at->format('H:i') }}
                            </div>
                        </td>

                        {{-- USER --}}
                        <td class="px-5 py-4">
                            <span class="font-bold text-slate-900 dark:text-slate-100">{{ $log->user ? $log->user->name : __('System') }}</span>
                            @if($log->user && $log->user->role)
                                <div class="text-xs text-slate-500 dark:text-slate-400 font-sans">{{ $log->user->role->role_name }}</div>
                            @endif
                        </td>

                        {{-- ACTION --}}
                        <td class="px-5 py-4 whitespace-nowrap">
                            <span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold font-mono {{ $badgeClass }}">
                                {{ $actionUpper }}
                            </span>
                        </td>

                        {{-- DESCRIPTION --}}
                        <td class="px-5 py-4 text-slate-700 dark:text-slate-300">
                            {{ $log->localized_description }}
                        </td>

                        {{-- MODULE + optional Document reference --}}
                        <td class="px-5 py-4">
                            <div class="flex flex-col items-start gap-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold whitespace-nowrap {{ $moduleBadgeClass }}">
                                    {{ $moduleLabel }}
                                </span>
                                @if($log->document)
                                    <a href="{{ route('documents.show', $log->document_id) }}"
                                       class="text-xs text-teal-600 dark:text-teal-400 font-semibold hover:underline inline-flex items-center gap-1 max-w-[155px]">
                                        <i data-lucide="file-text" class="w-3 h-3 shrink-0"></i>
                                        <span class="truncate">{{ $log->document->document_no }}</span>
                                    </a>
                                @endif
                            </div>
                        </td>

                        {{-- IP ADDRESS --}}
                        <td class="px-5 py-4 font-mono text-xs text-slate-500 dark:text-slate-400 whitespace-nowrap">
                            {{ $log->ip_address ?? '—' }}
                        </td>

                        {{-- DETAILS --}}
                        <td class="px-5 py-4 text-center whitespace-nowrap">
                            <button type="button"
                                    data-log='@json($detailPayload)'
                                    x-on:click="openDetails(JSON.parse($el.dataset.log))"
                                    class="btn-outline py-1.5 px-3 min-h-[34px] text-xs font-semibold inline-flex items-center gap-1.5 cursor-pointer">
                                <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                <span>{{ __('View Details') }}</span>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-12 text-slate-500 dark:text-slate-400 font-medium">
                            {{ __('No Data') }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination Footer --}}
        @if($logs->total() > 0)
            <div class="px-5 py-4 border-t border-slate-100 dark:border-slate-700 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/60 dark:bg-slate-800/40">
                <div class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 font-khmer">
                    {{ __('Showing :from to :to of :total records', [
                        'from'  => $logs->firstItem(),
                        'to'    => $logs->lastItem(),
                        'total' => $logs->total(),
                    ]) }}
                </div>
                @if($logs->hasPages())
                    <div class="overflow-x-auto">
                        {{ $logs->links() }}
                    </div>
                @endif
            </div>
        @endif
    </x-card-container>

    {{-- ── Audit Log Details Modal ── --}}
    <div x-show="modalOpen"
         x-cloak
         x-on:keydown.escape.window="modalOpen = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div x-on:click.outside="modalOpen = false"
             class="w-full max-w-2xl bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 overflow-hidden max-h-[90vh] flex flex-col">
            <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700 flex items-center justify-between gap-3 bg-slate-50 dark:bg-slate-800/80">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-teal-600/10 text-teal-700 dark:text-teal-400 flex items-center justify-center">
                        <i data-lucide="shield-check" class="w-4 h-4"></i>
                    </div>
                    <h3 class="font-khmer-title text-base font-bold text-slate-900 dark:text-slate-100 m-0">
                        {{ __('Audit Log Details') }}
                    </h3>
                </div>
                <button type="button" x-on:click="modalOpen = false" class="p-1.5 text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 rounded-lg cursor-pointer">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="p-6 overflow-y-auto flex flex-col gap-4 text-sm font-khmer">
                <template x-if="selected">
                    <div class="flex flex-col gap-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-3.5 rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700">
                            <div>
                                <div class="text-xs text-slate-500 dark:text-slate-400">{{ __('Timestamp') }}</div>
                                <div class="font-mono font-semibold text-slate-800 dark:text-slate-200 mt-0.5" x-text="selected.timestamp"></div>
                            </div>
                            <div>
                                <div class="text-xs text-slate-500 dark:text-slate-400">{{ __('User') }}</div>
                                <div class="font-semibold text-slate-800 dark:text-slate-200 mt-0.5">
                                    <span x-text="selected.user"></span>
                                    <span class="text-xs font-normal text-slate-500" x-show="selected.role !== '—'" x-text="' (' + selected.role + ')'"></span>
                                </div>
                            </div>
                            <div>
                                <div class="text-xs text-slate-500 dark:text-slate-400">{{ __('Action') }} &bull; {{ __('Module') }}</div>
                                <div class="mt-0.5 font-semibold text-slate-800 dark:text-slate-200">
                                    <span class="font-mono" x-text="selected.action"></span>
                                    <span class="text-slate-400 mx-1">/</span>
                                    <span x-text="selected.module"></span>
                                </div>
                            </div>
                            <div>
                                <div class="text-xs text-slate-500 dark:text-slate-400">{{ __('IP Address') }}</div>
                                <div class="font-mono text-slate-800 dark:text-slate-200 mt-0.5" x-text="selected.ip_address"></div>
                            </div>
                        </div>

                        <div>
                            <div class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-1">{{ __('Description') }}</div>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-900/40 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-200" x-text="selected.description || '—'"></div>
                        </div>

                        <template x-if="selected.document_no">
                            <div>
                                <div class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-1">{{ __('Linked Document') }}</div>
                                <a :href="selected.document_url" class="text-teal-600 dark:text-teal-400 font-semibold hover:underline" x-text="selected.document_no"></a>
                            </div>
                        </template>

                        <template x-if="selected.old_values || selected.new_values">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <div class="text-xs font-bold text-rose-600 dark:text-rose-400 mb-1">{{ __('Before (Old Values)') }}</div>
                                    <pre class="p-3 rounded-lg bg-rose-50/70 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-800/50 text-xs font-mono text-slate-800 dark:text-slate-200 overflow-x-auto m-0" x-text="formatJson(selected.old_values)"></pre>
                                </div>
                                <div>
                                    <div class="text-xs font-bold text-emerald-600 dark:text-emerald-400 mb-1">{{ __('After (New Values)') }}</div>
                                    <pre class="p-3 rounded-lg bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800/50 text-xs font-mono text-slate-800 dark:text-slate-200 overflow-x-auto m-0" x-text="formatJson(selected.new_values)"></pre>
                                </div>
                            </div>
                        </template>

                        <template x-if="!selected.old_values && !selected.new_values">
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-900/40 border border-dashed border-slate-200 dark:border-slate-700 text-xs text-slate-500 dark:text-slate-400 text-center">
                                {{ __('No field-level diff recorded for this event.') }}
                            </div>
                        </template>

                        <div>
                            <div class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-1">{{ __('User Agent') }}</div>
                            <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-900/40 border border-slate-200 dark:border-slate-700 font-mono text-xs text-slate-600 dark:text-slate-300 break-all" x-text="selected.user_agent"></div>
                        </div>
                    </div>
                </template>
            </div>

            <div class="px-6 py-3.5 border-t border-slate-100 dark:border-slate-700 flex justify-end bg-slate-50 dark:bg-slate-800/80">
                <button type="button" x-on:click="modalOpen = false" class="btn-outline px-4 py-2 text-xs font-bold font-khmer cursor-pointer">
                    {{ __('Close') }}
                </button>
            </div>
        </div>
    </div>

</div>

<script>
function auditLogViewer() {
    return {
        modalOpen: false,
        selected: null,
        openDetails(payload) {
            this.selected = payload;
            this.modalOpen = true;
        },
        formatJson(val) {
            if (!val) return '—';
            try {
                return JSON.stringify(val, null, 2);
            } catch (e) {
                return String(val);
            }
        },
    };
}
</script>
@endsection
