@extends('layouts.admin')

@section('title', __('Staff and Teacher Profiles'))
@section('page-title', __('Staff and Officials'))
@section('breadcrumb', __('EADMS / Staff Profiles'))

@section('content')
@php
    $canManageProfiles = in_array(auth()->user()->role?->role_name, ['admin', 'director', 'deputy_director', 'admin_staff'], true);
@endphp

<div x-data="{ importModalOpen: false, fileName: '' }" class="flex flex-col gap-6">

    {{-- ── Header ── --}}
    <x-page-header :title="__('Staff and Teacher Profiles List')">
        <x-slot:subtitle>
            {{ __('Manage and search for all staff details.') }}
        </x-slot:subtitle>

        <x-slot:actions>
            @if($canManageProfiles)
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('profiles.export', request()->query()) }}"
                       class="btn-outline font-khmer inline-flex items-center gap-2 min-h-[40px] bg-white dark:bg-slate-800 shadow-xs hover:shadow transition-all no-underline">
                        <i data-lucide="file-spreadsheet" class="w-4 h-4 text-emerald-700 dark:text-emerald-400"></i>
                        <span>{{ __('Export Excel / CSV') }}</span>
                    </a>
                    <a href="{{ route('profiles.import-template') }}"
                       class="btn-outline font-khmer inline-flex items-center gap-2 min-h-[40px] bg-white dark:bg-slate-800 shadow-xs hover:shadow transition-all no-underline">
                        <i data-lucide="download" class="w-4 h-4 text-blue-600 dark:text-blue-400"></i>
                        <span>{{ __('Download Import Template') }}</span>
                    </a>
                    <button type="button"
                            x-on:click="importModalOpen = true"
                            class="btn-outline font-khmer inline-flex items-center gap-2 min-h-[40px] bg-white dark:bg-slate-800 shadow-xs hover:shadow transition-all cursor-pointer">
                        <i data-lucide="upload" class="w-4 h-4 text-teal-600 dark:text-teal-400"></i>
                        <span>{{ __('Import Staff') }}</span>
                    </button>
                    <a href="{{ route('profiles.create') }}"
                       class="btn-primary font-khmer inline-flex items-center gap-2 min-h-[40px] shadow-sm hover:shadow transition-all no-underline">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        <span>{{ __('Create Profile') }}</span>
                    </a>
                </div>
            @endif
        </x-slot:actions>
    </x-page-header>

    @if(session('import_warnings') && is_array(session('import_warnings')))
        <div class="p-4 rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/60 text-amber-800 dark:text-amber-200 text-xs font-khmer">
            <div class="font-bold mb-1">{{ __('Some rows were skipped during import:') }}</div>
            <ul class="list-disc pl-5 m-0 space-y-0.5">
                @foreach(session('import_warnings') as $warn)
                    <li>{{ $warn }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ── Filters ── --}}
    <x-card-container class="p-4 sm:p-5">
        <form action="{{ route('profiles.index') }}" method="GET" class="flex flex-col md:flex-row gap-3 sm:gap-4 items-stretch md:items-center w-full">
            <select name="department_id" class="eadms-input w-full md:w-64 min-h-[42px] font-khmer">
                <option value="">{{ __('-- All Offices/Departments --') }}</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->department_id }}" {{ request('department_id') == $dept->department_id ? 'selected' : '' }}>
                        {{ $dept->localized_name }}
                    </option>
                @endforeach
            </select>
            
            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('Search name or ID...') }}" class="eadms-input flex-grow min-h-[42px]">
            
            <button type="submit" class="btn-primary min-h-[42px] inline-flex justify-center items-center gap-2 shrink-0 cursor-pointer">
                <i data-lucide="search" class="w-4 h-4"></i>
                {{ __('Search') }}
            </button>
        </form>
    </x-card-container>

    {{-- ── Staff Grid ── --}}
    @if($users->isEmpty())
        <x-card-container class="p-12 text-center">
            <i data-lucide="users" class="w-12 h-12 text-slate-400 mx-auto mb-4"></i>
            <p class="text-slate-600 dark:text-slate-400 font-medium text-base font-khmer">{{ __('No staff/teacher data available.') }}</p>
        </x-card-container>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($users as $user)
            <div class="stat-card bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 w-full overflow-hidden flex flex-col shadow-sm hover:shadow-md transition-all duration-200">
                
                {{-- Banner & Avatar --}}
                @php
                    $profilePhotoPath = $user->profile?->avatar ?: $user->avatar;
                    $hasProfilePhoto = !empty($profilePhotoPath) && \Illuminate\Support\Facades\Storage::disk('public')->exists($profilePhotoPath);
                    $profileTrimmedName = trim((string) ($user->name ?? 'U'));
                    $profileInitial = mb_substr($profileTrimmedName !== '' ? $profileTrimmedName : 'U', 0, 1, 'UTF-8');
                    if (preg_match('/^[a-z]/u', $profileInitial)) {
                        $profileInitial = mb_strtoupper($profileInitial, 'UTF-8');
                    }
                @endphp
                <div class="h-20 bg-gradient-to-r from-slate-900 to-slate-800 relative">
                    @if($hasProfilePhoto)
                        <img src="{{ asset('storage/' . ltrim($profilePhotoPath, '/')) }}"
                             alt="{{ $user->name }}"
                             class="w-20 h-20 rounded-full border-4 border-white dark:border-slate-800 absolute -bottom-10 left-1/2 -translate-x-1/2 object-cover bg-white shadow-md"
                             onerror="this.style.display='none'; if (this.nextElementSibling) this.nextElementSibling.style.display='flex';">
                        <div style="display:none;"
                             class="w-20 h-20 rounded-full border-4 border-white dark:border-slate-800 absolute -bottom-10 left-1/2 -translate-x-1/2 shadow-md flex items-center justify-center bg-[#027658] text-white font-semibold text-2xl leading-none overflow-hidden select-none"
                             aria-hidden="true">{{ $profileInitial }}</div>
                    @else
                        <div style="display:flex;"
                             class="w-20 h-20 rounded-full border-4 border-white dark:border-slate-800 absolute -bottom-10 left-1/2 -translate-x-1/2 shadow-md flex items-center justify-center bg-[#027658] text-white font-semibold text-2xl leading-none overflow-hidden select-none"
                             aria-hidden="true">{{ $profileInitial }}</div>
                    @endif
                </div>

                {{-- Info --}}
                <div class="pt-12 p-5 text-center flex-1 flex flex-col">
                    <h3 class="font-khmer-title font-bold text-base text-slate-900 dark:text-slate-100 mb-0.5">
                        {{ $user->name }}
                    </h3>
                    @if(!empty($user->profile?->full_name_en))
                        <p class="text-xs font-sans text-slate-500 dark:text-slate-400 mb-1">
                            {{ $user->profile->full_name_en }}
                        </p>
                    @endif
                    <p class="text-xs font-mono text-slate-500 dark:text-slate-400 mb-2">
                        ID: {{ $user->profile->employee_id }}
                    </p>
                    
                    <span class="inline-block mx-auto mb-3 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 font-khmer">
                        {{ $user->role?->display_label ?? __('No Role') }}
                    </span>

                    <p class="text-sm font-medium text-slate-700 dark:text-slate-300 font-khmer mb-1">
                        {{ $user->department?->localized_name ?? __('No Department') }}
                    </p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 font-khmer mb-2">
                        {{ __('Education Level:') }} <strong class="text-slate-800 dark:text-slate-200">{{ $user->profile->highest_degree ?? '—' }}</strong>
                        @if(!empty($user->profile?->rank_or_grade))
                            <span class="block mt-0.5">{{ __('Rank / Grade:') }} <strong class="text-slate-800 dark:text-slate-200">{{ $user->profile->rank_or_grade }}</strong></span>
                        @endif
                    </p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 font-sans mb-4 truncate" title="{{ __('Email') }}">
                        <i data-lucide="mail" class="w-3 h-3 inline-block mr-1 -mt-0.5 text-slate-400"></i>
                        {{ (int) auth()->id() === (int) $user->user_id ? $user->email : $user->maskedEmail() }}
                    </p>

                    <div class="mt-auto pt-3 border-t border-slate-100 dark:border-slate-700">
                        <a href="{{ route('profiles.show', $user->user_id) }}" class="btn-outline w-full inline-block text-center py-2 text-xs font-semibold font-khmer no-underline">
                            {{ __('View Profile') }}
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if($users->hasPages())
        <div class="mt-6">
            {{ $users->links() }}
        </div>
        @endif
    @endif

    {{-- ── Bulk Import Staff Modal ── --}}
    @if($canManageProfiles)
    <div x-show="importModalOpen"
         x-cloak
         x-on:keydown.escape.window="importModalOpen = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div x-on:click.outside="importModalOpen = false"
             class="w-full max-w-xl bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700 flex items-center justify-between bg-slate-50 dark:bg-slate-800/80">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-teal-600/10 text-teal-700 dark:text-teal-400 flex items-center justify-center">
                        <i data-lucide="upload-cloud" class="w-4 h-4"></i>
                    </div>
                    <h3 class="font-khmer-title text-base font-bold text-slate-900 dark:text-slate-100 m-0">
                        {{ __('Import Staff') }}
                    </h3>
                </div>
                <button type="button" x-on:click="importModalOpen = false" class="p-1.5 text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 rounded-lg cursor-pointer">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('profiles.import') }}" method="POST" enctype="multipart/form-data" class="p-6 flex flex-col gap-4 font-khmer">
                @csrf
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 text-xs text-slate-600 dark:text-slate-300 space-y-2.5">
                    <p class="m-0 font-semibold text-slate-800 dark:text-slate-200">
                        {{ __('Upload a CSV or Excel (.xlsx) file with the 4 required columns below. Existing records are safely updated by employee_code:') }}
                    </p>
                    <div class="grid grid-cols-2 gap-1.5 bg-white dark:bg-slate-800 p-2.5 rounded-lg border border-slate-200 dark:border-slate-700 text-[11px]">
                        <div><span class="font-bold text-teal-700 dark:text-teal-400">១. អត្តលេខ</span> <code class="font-mono text-slate-500">(employee_code)</code></div>
                        <div><span class="font-bold text-teal-700 dark:text-teal-400">២. ឈ្មោះខ្មែរ</span> <code class="font-mono text-slate-500">(full_name_kh)</code></div>
                        <div><span class="font-bold text-teal-700 dark:text-teal-400">៣. ភេទ</span> <code class="font-mono text-slate-500">(gender)</code></div>
                        <div><span class="font-bold text-teal-700 dark:text-teal-400">៤. ដេប៉ាតឺម៉ង់</span> <code class="font-mono text-slate-500">(department_name)</code></div>
                    </div>
                    <p class="m-0 text-[11px] text-slate-600 dark:text-slate-300">
                        {{ __('Newly imported staff accounts use their lowercased employee_code as username and 123456 as the default password.') }}
                    </p>
                    <p class="m-0 text-[11px] text-slate-500 dark:text-slate-400">
                        {{ __('Additional profile details (English name, position, phone, email, rank, date of birth) can be completed later by each staff member or administrator.') }}
                    </p>
                    <div>
                        <a href="{{ route('profiles.import-template') }}" class="text-teal-700 dark:text-teal-400 font-semibold hover:underline inline-flex items-center gap-1">
                            <i data-lucide="download" class="w-3.5 h-3.5"></i>
                            <span>{{ __('Download Import Template') }} (staff_import_template.csv)</span>
                        </a>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">
                        {{ __('Select CSV / XLSX File') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="file"
                           name="file"
                           accept=".csv,.xlsx,.txt"
                           required
                           x-on:change="fileName = $event.target.files[0]?.name || ''"
                           class="eadms-input w-full text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-teal-50 file:text-teal-700 file:font-semibold hover:file:bg-teal-100 cursor-pointer">
                    <p x-show="fileName" class="text-xs text-teal-600 mt-1" x-text="fileName"></p>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 dark:border-slate-700">
                    <button type="button" x-on:click="importModalOpen = false" class="btn-outline px-4 py-2 text-xs font-bold cursor-pointer">
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit" class="btn-primary px-5 py-2 text-xs font-bold inline-flex items-center gap-1.5 cursor-pointer">
                        <i data-lucide="upload" class="w-3.5 h-3.5"></i>
                        <span>{{ __('Import Staff') }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
@endsection
