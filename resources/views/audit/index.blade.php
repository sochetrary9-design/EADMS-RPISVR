@extends('layouts.admin')

@section('title', __('System Logs'))
@section('page-title', __('System Logs'))
@section('breadcrumb', __('EADMS / Security Logs'))

@section('content')
<div class="flex flex-col gap-6">

    {{-- ── Header ── --}}
    <x-page-header :title="__('Security Logs')" :subtitle="__('High security reference for directors and system administrators.')">
        <x-slot:actions>
            <form action="{{ route('audit.index') }}" method="GET" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('Search...') }}" class="eadms-input w-48 sm:w-64 font-khmer">
                <button type="submit" class="btn-primary inline-flex items-center justify-center px-4 shadow-sm hover:shadow transition-all">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </button>
            </form>
        </x-slot:actions>
    </x-page-header>

    {{-- ── Logs Table ── --}}
    <x-card-container class="p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="eadms-table font-khmer text-sm min-w-[1000px] w-full">
                <thead>
                    <tr>
                        <th class="px-5 py-4 w-[120px] font-bold">{{ __('DATE') }}</th>
                        <th class="px-5 py-4 w-[220px] font-bold">{{ __('USER') }}</th>
                        <th class="px-5 py-4 w-[120px] font-bold">{{ __('ACTION') }}</th>
                        <th class="px-5 py-4 font-bold">{{ __('Description') }}</th>
                        <th class="px-5 py-4 w-[150px] font-bold">{{ __('ATTACHMENT') }}</th>
                        <th class="px-5 py-4 w-[130px] font-bold">{{ __('IP ADDRESS') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr class="border-b border-slate-100 dark:border-slate-700/60 hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors">
                        <td class="px-5 py-4 font-mono text-xs text-slate-500 dark:text-slate-400">
                            {{ $log->created_at->format('Y-m-d H:i') }}
                        </td>
                        <td class="px-5 py-4">
                            <span class="font-bold text-slate-900 dark:text-slate-100">{{ $log->user ? $log->user->name : __('System') }}</span>
                            @if($log->user && $log->user->role)
                                <div class="text-xs text-slate-500 dark:text-slate-400 font-sans">{{ $log->user->role->role_name }}</div>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            @php
                                $badgeClass = match($log->action) {
                                    'CREATE' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-400',
                                    'UPDATE' => 'bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-400',
                                    'DELETE' => 'bg-red-50 text-red-700 dark:bg-red-950/40 dark:text-red-400',
                                    'LOGIN'  => 'bg-purple-50 text-purple-700 dark:bg-purple-950/40 dark:text-purple-400',
                                    default  => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300'
                                };
                            @endphp
                            <span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold font-mono {{ $badgeClass }}">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-slate-700 dark:text-slate-300">
                            {{ $log->description }}
                        </td>
                        <td class="px-5 py-4">
                            @if($log->document)
                                <a href="{{ route('documents.show', $log->document_id) }}" class="text-teal-600 dark:text-teal-400 font-semibold hover:underline flex items-center gap-1">
                                    <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                                    <span class="truncate max-w-[120px]">{{ $log->document->document_no }}</span>
                                </a>
                            @else
                                <span class="text-slate-400 dark:text-slate-500">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 font-mono text-xs text-slate-500 dark:text-slate-400">
                            {{ $log->ip_address ?? '—' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-12 text-slate-500 dark:text-slate-400 font-medium">
                            {{ __('No Data') }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
        <div class="p-4 border-t border-slate-100 dark:border-slate-700">
            {{ $logs->links() }}
        </div>
        @endif
    </x-card-container>

</div>
@endsection
