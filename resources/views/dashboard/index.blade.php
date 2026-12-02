@extends('layouts.admin')

@section('title', __('ផ្ទាំងគ្រប់គ្រង'))
@section('page-title', __('ផ្ទាំងគ្រប់គ្រង'))
@section('breadcrumb', 'EADMS / ' . __('ផ្ទាំងគ្រប់គ្រង'))

@section('content')
<div style="display:flex; flex-direction:column; gap:1.75rem;">

    {{-- ══════════════════════════════════════════════
         Welcome Banner
    ══════════════════════════════════════════════ --}}
    <div class="bg-primary dark:bg-primary border border-emerald-900/30 shadow-sm rounded-2xl p-8 md:p-12 flex items-center justify-between flex-wrap gap-6 transition-colors text-white">
        <div>
            <p class="text-sm text-emerald-200 font-bold mb-2 tracking-wide uppercase font-inter">
                {{ now()->locale('km')->translatedFormat('l, d F Y') }}
            </p>
            <h1 class="font-khmer-title text-2xl font-bold text-white mb-2 leading-snug">
                {{ __('សួស្ដី') }}, {{ Auth::user()->name }} ({{ Auth::user()->username }})! 👋
            </h1>
            <p class="text-sm text-emerald-100 font-siemreap m-0">
                {{ Auth::user()->role?->role_name }} &bull; {{ Auth::user()->department?->department_name ?? 'Administration' }}
            </p>
        </div>
        <div class="flex items-center gap-6">
            <div class="text-right">
                <div class="text-xs text-slate-300 dark:text-slate-400 tracking-wider uppercase font-inter mb-1">{{ __('ការចូលប្រព័ន្ធចុងក្រោយ') }}</div>
                <div class="text-base font-semibold text-slate-200 dark:text-slate-200 font-siemreap">
                    {{ Auth::user()->last_login_at?->diffForHumans() ?? __('ថ្ងៃនេះ') }}
                </div>
            </div>
            <a href="{{ route('documents.create') }}" class="btn-gold whitespace-nowrap font-siemreap text-base py-3 px-6 inline-flex items-center gap-2 shadow-lg">
                <i data-lucide="plus" class="w-5 h-5"></i>
                {{ __('ចុះបញ្ជីឯកសារ') }}
            </a>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════
         Stats Cards
    ══════════════════════════════════════════════ --}}
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:1.5rem;">

        {{-- Total Documents --}}
        <div class="stat-card" style="border-left:4px solid #027658;">
            <div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:0.5rem;">
                <div class="stat-card-icon" style="background:rgba(2,118,88,0.15); color:#027658; box-shadow: 0 0 15px rgba(2,118,88,0.2);">
                    <i data-lucide="files" class="w-6 h-6"></i>
                </div>
                <span style="font-size:0.8125rem; font-weight:600; color:#027658; background:rgba(2,118,88,0.1); padding:0.25rem 0.75rem; border-radius:9999px; font-family:'Siemreap',sans-serif;">{{ __('ឯកសារ') }}</span>
            </div>
            <div style="font-size:3rem; font-weight:800; color:#0F172A; line-height:1; margin-bottom:0.25rem; font-family:'Inter',sans-serif;">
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
            <div style="font-size:3rem; font-weight:800; color:#0F172A; line-height:1; margin-bottom:0.25rem; font-family:'Inter',sans-serif;">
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
            <div style="font-size:3rem; font-weight:800; color:#0F172A; line-height:1; margin-bottom:0.25rem; font-family:'Inter',sans-serif;">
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
            <div style="font-size:3rem; font-weight:800; color:#0F172A; line-height:1; margin-bottom:0.25rem; font-family:'Inter',sans-serif;">
                {{ number_format($stats['total_users'] ?? 0) }}
            </div>
            <div style="font-size:0.9375rem; color:#475569; font-weight:600; font-family:'Siemreap',sans-serif;">{{ __('អ្នកប្រើប្រាស់សកម្ម') }}</div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════
         Two-column: Recent Documents + Activity Log
    ══════════════════════════════════════════════ --}}
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">

        {{-- ─── Recent Documents Table ─── --}}
        <div class="stat-card" style="padding:0; overflow:hidden;">
            <div style="padding:1.5rem 1.75rem; border-bottom:1px solid #F1F5F9; display:flex; align-items:center; justify-content:space-between;">
                <div style="display:flex; align-items:center; gap:0.75rem;">
                    <div style="width:0.375rem; height:1.5rem; background:#027658; border-radius:9999px;"></div>
                    <h2 class="font-khmer-title" style="font-size:1.125rem; color:#0F172A; margin:0;">{{ __('ឯកសារថ្មីៗ') }}</h2>
                </div>
                <a href="{{ route('documents.index') }}" style="font-size:0.9375rem; color:#027658; font-weight:600; text-decoration:none; display:flex; align-items:center; gap:0.375rem; font-family:'Siemreap',sans-serif;">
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
                <div style="overflow-x:auto;">
                    <table class="eadms-table" style="font-family:'Siemreap',sans-serif; font-size:0.9375rem;">
                        <thead>
                            <tr>
                                <th style="padding:1rem 1.25rem;">{{ __('លេខឯកសារ') }}</th>
                                <th style="padding:1rem 1.25rem;">{{ __('ចំណងជើង') }}</th>
                                <th style="padding:1rem 1.25rem;">{{ __('ស្ថានភាព') }}</th>
                                <th style="padding:1rem 1.25rem;">{{ __('កាលបរិច្ឆេទ') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentDocuments as $doc)
                                <tr>
                                    <td style="padding:1rem 1.25rem;">
                                        <a href="{{ route('documents.show', $doc->document_id) }}"
                                           style="font-weight:700; color:#0F172A; text-decoration:none; font-family:'Inter',sans-serif; white-space:nowrap;">
                                            {{ $doc->document_no }}
                                        </a>
                                    </td>
                                    <td style="max-width:14rem; padding:1rem 1.25rem;">
                                        <p style="margin:0; font-size:0.9375rem; color:#0F172A; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:14rem;" title="{{ $doc->title }}">
                                            {{ $doc->title }}
                                        </p>
                                        <p style="margin:0.25rem 0 0; font-size:0.8125rem; color:#64748B; font-weight:500;">{{ $doc->category ? __($doc->category->category_name) : '' }}</p>
                                    </td>
                                    <td style="padding:1rem 1.25rem;">
                                        @php
                                            $statusMap = [
                                                'pending'  => ['badge-yellow', __('រង់ចាំ')],
                                                'approved' => ['badge-green',  __('អនុម័ត')],
                                                'rejected' => ['badge-red',    __('បដិសេធ')],
                                                'archived' => ['badge-gray',   __('បណ្ណាសារ')],
                                            ];
                                            [$cls, $lbl] = $statusMap[$doc->status] ?? ['badge-gray', __($doc->status)];
                                        @endphp
                                        <span class="badge {{ $cls }}">{{ $lbl }}</span>
                                    </td>
                                    <td style="font-size:0.875rem; color:#475569; font-weight:500; white-space:nowrap; font-family:'Inter',sans-serif; padding:1rem 1.25rem;">
                                        {{ $doc->issue_date?->format('d/m/Y') ?? '—' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- ─── Recent Activity Log ─── --}}
        <div class="stat-card" style="padding:0; overflow:hidden;">
            <div style="padding:1.5rem 1.75rem; border-bottom:1px solid #F1F5F9; display:flex; align-items:center; justify-content:space-between;">
                <div style="display:flex; align-items:center; gap:0.75rem;">
                    <div style="width:0.375rem; height:1.5rem; background:#027658; border-radius:9999px;"></div>
                    <h2 class="font-khmer-title" style="font-size:1.125rem; color:#0F172A; margin:0;">{{ __('សកម្មភាពថ្មីៗ') }}</h2>
                </div>
                <a href="{{ route('audit.index') }}" style="font-size:0.9375rem; color:#027658; font-weight:600; text-decoration:none; display:flex; align-items:center; gap:0.375rem; font-family:'Siemreap',sans-serif;">
                    {{ __('មើលកំណត់ហេតុ') }}
                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                </a>
            </div>

            <div style="padding:1rem 0; max-height:28rem; overflow-y:auto;">
                @if(empty($recentLogs) || $recentLogs->isEmpty())
                    <div style="padding:3.5rem; text-align:center;">
                        <p style="color:#64748B; font-size:0.9375rem; margin:0; font-family:'Siemreap',sans-serif; font-weight:500;">{{ __('មិនទាន់មានសកម្មភាព') }}</p>
                    </div>
                @else
                    @foreach($recentLogs as $log)
                        @php
                            $actionColors = [
                                'CREATE' => '#10B981',
                                'VIEW'   => '#3B82F6',
                                'UPDATE' => '#F59E0B',
                                'DELETE' => '#EF4444',
                                'APPROVE'=> '#10B981',
                                'REJECT' => '#EF4444',
                            ];
                            $actionColor = $actionColors[$log->action] ?? '#94A3B8';
                        @endphp
                        <div style="display:flex; align-items:flex-start; gap:1.125rem; padding:1rem 1.75rem; border-bottom:1px solid #F8FAFC; transition:background 0.1s;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background=''">
                            {{-- Action icon dot --}}
                            <div style="width:2.5rem; height:2.5rem; border-radius:50%; background:{{ $actionColor }}18; display:flex; align-items:center; justify-content:center; flex-shrink:0; margin-top:0.125rem;">
                                <div style="width:0.625rem; height:0.625rem; border-radius:50%; background:{{ $actionColor }};"></div>
                            </div>
                            <div style="flex:1; min-width:0;">
                                <p style="margin:0 0 0.25rem; font-size:0.9375rem; font-weight:700; color:#0F172A; font-family:'Siemreap',sans-serif;">
                                    {{ $log->user?->name ?? 'System' }}
                                    <span style="font-weight:400; color:#475569;">– {{ __($log->description) }}</span>
                                </p>
                                <p style="margin:0; font-size:0.8125rem; color:#64748B; font-weight:500; display:flex; align-items:center; gap:0.625rem;">
                                    <span style="font-size:0.6875rem; font-weight:700; padding:0.125rem 0.5rem; border-radius:4px; background:{{ $actionColor }}18; color:{{ $actionColor }}; font-family:'Inter',sans-serif;">{{ $log->action }}</span>
                                    <span style="font-family:'Siemreap',sans-serif;">{{ $log->created_at?->diffForHumans() }}</span>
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
    @media (max-width: 1024px) {
        div[style*="grid-template-columns:1fr 1fr"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endsection
