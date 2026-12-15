@extends('layouts.admin')

@section('title', __('ផ្ទាំងគ្រប់គ្រង'))
@section('page-title', __('ផ្ទាំងគ្រប់គ្រង'))
@section('breadcrumb', 'EADMS / ' . __('ផ្ទាំងគ្រប់គ្រង'))

@section('content')
<div style="display:flex; flex-direction:column; gap:1.75rem;">

    {{-- ══════════════════════════════════════════════
         Welcome Banner
    ══════════════════════════════════════════════ --}}
    <div class="bg-primary dark:bg-primary border border-emerald-900/30 shadow-sm rounded-2xl p-4 sm:p-8 lg:p-10 flex items-center justify-between flex-wrap gap-4 sm:gap-6 transition-colors text-white">
        <div class="min-w-0 flex-1">
            <p class="text-xs sm:text-sm text-emerald-200 font-bold mb-2 tracking-wide uppercase font-inter">
                {{ now()->locale(app()->getLocale())->translatedFormat('l, d F Y') }}
            </p>
            <h1 class="font-khmer-title text-xl sm:text-2xl font-bold text-white mb-2 leading-snug break-words">
                {{ __('សួស្ដី') }}, {{ Auth::user()->name }}! 👋
            </h1>
            @php
                $dashUser = Auth::user();
                $dashDept = $dashUser?->department;
                $dashDeptName = $dashDept
                    ? (app()->getLocale() === 'en' && !empty($dashDept->name_en) ? $dashDept->name_en : __($dashDept->department_name))
                    : __('Administration');
            @endphp
            <p class="text-xs sm:text-sm text-emerald-100 font-siemreap m-0 break-words">
                {{ $dashUser?->role?->display_label ?? $dashUser?->role?->role_name }} &bull; {{ $dashDeptName }}
            </p>
        </div>
        <div class="flex flex-wrap items-center justify-between sm:justify-end gap-4 sm:gap-6 w-full sm:w-auto">
            <div class="text-left sm:text-right">
                <div class="text-xs text-slate-300 dark:text-slate-400 tracking-wider uppercase font-inter mb-1">{{ __('ការចូលប្រព័ន្ធចុងក្រោយ') }}</div>
                <div class="text-sm sm:text-base font-semibold text-slate-200 dark:text-slate-200 font-siemreap">
                    {{ Auth::user()->last_login_at?->locale(app()->getLocale())->diffForHumans() ?? __('ថ្ងៃនេះ') }}
                </div>
            </div>
            <a href="{{ route('documents.create') }}"
               class="dashboard-banner-cta bg-white hover:bg-emerald-50 text-[#027658] whitespace-nowrap font-siemreap text-sm sm:text-base font-semibold py-2.5 sm:py-3 px-4 sm:px-6 min-h-[42px] rounded-lg inline-flex items-center gap-2 shadow-sm no-underline transition-colors">
                <i data-lucide="plus" class="w-5 h-5"></i>
                {{ __('ចុះបញ្ជីឯកសារ') }}
            </a>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════
         Stats Cards
    ══════════════════════════════════════════════ --}}
    <div class="dashboard-kpi-grid">

        {{-- Total Documents --}}
        <div class="stat-card" style="border-left:4px solid #027658;">
            <div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:0.5rem;">
                <div class="stat-card-icon" style="background:rgba(2,118,88,0.15); color:#027658; box-shadow: 0 0 15px rgba(2,118,88,0.2);">
                    <i data-lucide="files" class="w-6 h-6"></i>
                </div>
                <span style="font-size:0.8125rem; font-weight:600; color:#027658; background:rgba(2,118,88,0.1); padding:0.25rem 0.75rem; border-radius:9999px; font-family:'Siemreap',sans-serif;">{{ __('ឯកសារ') }}</span>
            </div>
            <div style="font-size:3rem; font-weight:800; color:#027658; line-height:1; margin-bottom:0.25rem; font-family:'Inter',sans-serif;">
                {{ number_format($stats['total_documents'] ?? 0) }}
            </div>
            <div style="font-size:0.9375rem; color:#475569; font-weight:600; font-family:'Siemreap',sans-serif;">{{ __('ឯកសារសរុប') }}</div>
        </div>

        {{-- Pending Documents --}}
        <div class="stat-card" style="border-left:4px solid #027658;">
            <div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:0.5rem;">
                <div class="stat-card-icon" style="background:rgba(2,118,88,0.15); color:#027658; box-shadow: 0 0 15px rgba(2,118,88,0.2);">
                    <i data-lucide="clock" class="w-6 h-6"></i>
                </div>
                <span style="font-size:0.8125rem; font-weight:600; color:#027658; background:rgba(2,118,88,0.1); padding:0.25rem 0.75rem; border-radius:9999px; font-family:'Siemreap',sans-serif;">{{ __('រង់ចាំ') }}</span>
            </div>
            <div style="font-size:3rem; font-weight:800; color:#027658; line-height:1; margin-bottom:0.25rem; font-family:'Inter',sans-serif;">
                {{ number_format($stats['pending_documents'] ?? 0) }}
            </div>
            <div style="font-size:0.9375rem; color:#475569; font-weight:600; font-family:'Siemreap',sans-serif;">{{ __('ឯកសាររង់ចាំ') }}</div>
        </div>

        {{-- Confidential Documents --}}
        <div class="stat-card" style="border-left:4px solid #027658;">
            <div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:0.5rem;">
                <div class="stat-card-icon" style="background:rgba(2,118,88,0.15); color:#027658; box-shadow: 0 0 15px rgba(2,118,88,0.2);">
                    <i data-lucide="shield-alert" class="w-6 h-6"></i>
                </div>
                <span style="font-size:0.8125rem; font-weight:600; color:#027658; background:rgba(2,118,88,0.1); padding:0.25rem 0.75rem; border-radius:9999px; font-family:'Siemreap',sans-serif;">{{ __('សម្ងាត់') }}</span>
            </div>
            <div style="font-size:3rem; font-weight:800; color:#027658; line-height:1; margin-bottom:0.25rem; font-family:'Inter',sans-serif;">
                {{ number_format($stats['confidential_documents'] ?? 0) }}
            </div>
            <div style="font-size:0.9375rem; color:#475569; font-weight:600; font-family:'Siemreap',sans-serif;">{{ __('ឯកសារសម្ងាត់') }}</div>
        </div>

        {{-- Total Active Users --}}
        <div class="stat-card" style="border-left:4px solid #027658;">
            <div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:0.5rem;">
                <div class="stat-card-icon" style="background:rgba(2,118,88,0.15); color:#027658; box-shadow: 0 0 15px rgba(2,118,88,0.2);">
                    <i data-lucide="users" class="w-6 h-6"></i>
                </div>
                <span style="font-size:0.8125rem; font-weight:600; color:#027658; background:rgba(2,118,88,0.1); padding:0.25rem 0.75rem; border-radius:9999px; font-family:'Siemreap',sans-serif;">{{ __('អ្នកប្រើ') }}</span>
            </div>
            <div style="font-size:3rem; font-weight:800; color:#027658; line-height:1; margin-bottom:0.25rem; font-family:'Inter',sans-serif;">
                {{ number_format($stats['total_users'] ?? 0) }}
            </div>
            <div style="font-size:0.9375rem; color:#475569; font-weight:600; font-family:'Siemreap',sans-serif;">{{ __('អ្នកប្រើប្រាស់សកម្ម') }}</div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════
         Two-column: Recent Documents + Activity Log
    ══════════════════════════════════════════════ --}}
    <div class="dashboard-main-grid">

        {{-- ─── Recent Documents Table ─── --}}
        <div class="stat-card" style="padding:0; gap:0; overflow:hidden; min-width:0;">
            <div style="padding:1.125rem 1.25rem; border-bottom:1px solid #F1F5F9; display:flex; align-items:center; justify-content:space-between;">
                <div style="display:flex; align-items:center; gap:0.75rem;">
                    <div style="width:0.375rem; height:1.5rem; background:#027658; border-radius:9999px;"></div>
                    <h2 class="font-khmer-title" style="font-size:1.125rem; color:#0F172A; margin:0;">{{ __('ឯកសារថ្មីៗ') }}</h2>
                </div>
                <a href="{{ route('documents.index') }}" style="font-size:0.9375rem; color:#027658; font-weight:600; text-decoration:none; display:flex; align-items:center; gap:0.375rem; font-family:'Siemreap',sans-serif; white-space:nowrap;">
                    {{ __('មើលទាំងអស់') }}
                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                </a>
            </div>

            @if(empty($recentDocuments) || $recentDocuments->isEmpty())
                <div style="padding:3.5rem; text-align:center;">
                    <i data-lucide="files" class="w-12 h-12 text-slate-400 mx-auto mb-4"></i>
                    <p style="color:#64748B; font-size:0.9375rem; margin:0; font-family:'Siemreap',sans-serif; font-weight:500;">{{ __('មិនទាន់មានឯកសារ') }}</p>
                </div>
            @else
                <div class="table-responsive" style="width:100%; overflow-x:auto; -webkit-overflow-scrolling:touch;">
                    <table class="eadms-table" style="font-family:'Siemreap',sans-serif; font-size:0.875rem; width:100%; min-width:500px;">
                        <thead>
                            <tr>
                                <th style="padding:0.7rem 0.625rem; white-space:nowrap; width:1%;">{{ __('លេខឯកសារ') }}</th>
                                <th style="padding:0.7rem 0.75rem; width:100%;">{{ __('ចំណងជើង') }}</th>
                                <th style="padding:0.7rem 0.625rem; white-space:nowrap; width:1%;">{{ __('ស្ថានភាព') }}</th>
                                <th style="padding:0.7rem 0.625rem; white-space:nowrap; width:1%;">{{ __('កាលបរិច្ឆេទ') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentDocuments as $doc)
                                <tr>
                                    <td style="padding:0.7rem 0.625rem; white-space:nowrap; width:1%;">
                                        <a href="{{ route('documents.show', $doc->document_id) }}"
                                           style="font-weight:700; color:#0F172A; text-decoration:none; font-family:'Inter',sans-serif; white-space:nowrap;"
                                           class="dark:text-slate-100">
                                            {{ $doc->document_no }}
                                        </a>
                                    </td>
                                    <td style="padding:0.7rem 0.75rem; width:100%; max-width:0;">
                                        <p style="margin:0; font-size:0.875rem; color:#0F172A; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="{{ $doc->title }}">
                                            {{ $doc->title }}
                                        </p>
                                        <p style="margin:0.125rem 0 0; font-size:0.75rem; color:#64748B; font-weight:500; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $doc->category ? __($doc->category->category_name) : '' }}</p>
                                    </td>
                                    <td style="padding:0.7rem 0.625rem; white-space:nowrap; width:1%;">
                                        @php
                                            $statusMap = [
                                                'draft'          => ['badge-gray',   __('សេចក្ដីព្រាង')],
                                                'pending'        => ['badge-yellow', __('រង់ចាំ')],
                                                'pending_review' => ['badge-yellow', __('រង់ចាំពិនិត្យ')],
                                                'approved'       => ['badge-green',  __('អនុម័ត')],
                                                'rejected'       => ['badge-red',    __('បដិសេធ')],
                                                'archived'       => ['badge-purple', __('បណ្ណាសារ')],
                                            ];
                                            $statusKey = strtolower((string) $doc->status);
                                            [$cls, $lbl] = $statusMap[$statusKey] ?? ['badge-gray', ucfirst(str_replace('_', ' ', __($doc->status)))];
                                        @endphp
                                        <span class="badge {{ $cls }}" style="white-space:nowrap;">{{ $lbl }}</span>
                                    </td>
                                    <td style="font-size:0.8125rem; color:#475569; font-weight:500; white-space:nowrap; font-family:'Inter',sans-serif; padding:0.7rem 0.625rem; width:1%;">
                                        {{ $doc->issue_date?->format('d/m/Y') ?? $doc->created_at?->format('d/m/Y') ?? '—' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- ─── Recent Activity Log ─── --}}
        <div class="stat-card" style="padding:0; gap:0; overflow:hidden; min-width:0;">
            <div style="padding:1.125rem 1.25rem; border-bottom:1px solid #F1F5F9; display:flex; align-items:center; justify-content:space-between; flex-shrink:0;">
                <div style="display:flex; align-items:center; gap:0.75rem;">
                    <div style="width:0.375rem; height:1.5rem; background:#027658; border-radius:9999px;"></div>
                    <h2 class="font-khmer-title" style="font-size:1.125rem; color:#0F172A; margin:0;">{{ __('សកម្មភាពថ្មីៗ') }}</h2>
                </div>
                <a href="{{ route('audit.index') }}" style="font-size:0.9375rem; color:#027658; font-weight:600; text-decoration:none; display:flex; align-items:center; gap:0.375rem; font-family:'Siemreap',sans-serif; white-space:nowrap;">
                    {{ __('មើលកំណត់ហេតុ') }}
                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                </a>
            </div>

            <div style="padding:0.5rem 0; max-height:26rem; overflow-y:auto; overflow-x:hidden;">
                @if(empty($recentLogs) || $recentLogs->isEmpty())
                    <div style="padding:3.5rem; text-align:center;">
                        <p style="color:#64748B; font-size:0.9375rem; margin:0; font-family:'Siemreap',sans-serif; font-weight:500;">{{ __('មិនទាន់មានសកម្មភាព') }}</p>
                    </div>
                @else
                    @foreach($recentLogs as $log)
                        @php
                            $actionUpper = strtoupper((string) $log->action);
                            $actionColors = [
                                'CREATE'    => '#10B981',
                                'CREATED'   => '#10B981',
                                'VIEW'      => '#3B82F6',
                                'VIEWED'    => '#3B82F6',
                                'UPDATE'    => '#F59E0B',
                                'UPDATED'   => '#F59E0B',
                                'DELETE'    => '#EF4444',
                                'DELETED'   => '#EF4444',
                                'APPROVE'   => '#10B981',
                                'APPROVED'  => '#10B981',
                                'REJECT'    => '#EF4444',
                                'REJECTED'  => '#EF4444',
                                'FORWARDED' => '#3B82F6',
                                'RETURNED'  => '#F59E0B',
                                'COMMENTED' => '#6366F1',
                                'ARCHIVED'  => '#8B5CF6',
                            ];
                            $actionColor = $actionColors[$actionUpper] ?? '#94A3B8';
                        @endphp
                        <div class="px-4 sm:px-6 py-3.5 border-b border-slate-50 dark:border-slate-700/60 hover:bg-slate-50 dark:hover:bg-slate-700/40 transition-colors flex items-start gap-3 sm:gap-4">
                            {{-- Action icon dot --}}
                            <div style="width:2.25rem; height:2.25rem; border-radius:50%; background:{{ $actionColor }}18; display:flex; align-items:center; justify-content:center; flex-shrink:0; margin-top:0.125rem;">
                                <div style="width:0.5625rem; height:0.5625rem; border-radius:50%; background:{{ $actionColor }};"></div>
                            </div>
                            <div style="flex:1; min-width:0;">
                                <p class="break-words" style="margin:0 0 0.25rem; font-size:0.875rem; font-weight:700; color:#0F172A; font-family:'Siemreap',sans-serif;">
                                    {{ $log->user?->name ?? __('System') }}
                                    <span style="font-weight:400; color:#475569;">– {{ $log->localized_description }}</span>
                                </p>
                                <p style="margin:0; font-size:0.8125rem; color:#64748B; font-weight:500; display:flex; align-items:center; gap:0.625rem;">
                                    <span style="font-size:0.6875rem; font-weight:700; padding:0.125rem 0.5rem; border-radius:4px; background:{{ $actionColor }}18; color:{{ $actionColor }}; font-family:'Inter',sans-serif;">{{ $actionUpper }}</span>
                                    <span style="font-family:'Siemreap',sans-serif;">{{ $log->created_at?->locale(app()->getLocale())->diffForHumans() }}</span>
                                </p>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

</div>

<style>
    html.dark .dashboard-banner-cta {
        background-color: #ffffff !important;
        color: #027658 !important;
    }
    html.dark .dashboard-banner-cta:hover {
        background-color: #ecfdf5 !important;
    }
    .dashboard-kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1.5rem;
        align-items: stretch;
    }
    .dashboard-kpi-grid .stat-card {
        height: 100%;
        justify-content: space-between;
    }
    .dashboard-main-grid {
        display: grid;
        grid-template-columns: minmax(0, 7fr) minmax(0, 5fr);
        gap: 1.5rem;
        align-items: start;
    }
    @media (max-width: 1199px) {
        .dashboard-kpi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 1024px) {
        .dashboard-main-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }
    @media (max-width: 639px) {
        .dashboard-kpi-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }
</style>
@endsection
