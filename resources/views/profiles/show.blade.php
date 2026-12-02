@extends('layouts.admin')

@section('title', 'ព័ត៌មានលម្អិតប្រវត្តិរូប')
@section('page-title', 'ប្រវត្តិរូបមន្ត្រី')
@section('breadcrumb', 'EADMS / ប្រវត្តិរូបមន្ត្រី / ព័ត៌មានលម្អិត')

@section('content')
<div class="flex flex-col gap-6">
    
    <x-page-header :title="$user->name" :subtitle="'ID: ' . $user->profile->employee_id" :backUrl="route('profiles.index')">
        <x-slot:actions>
            @if(in_array(auth()->user()->role?->role_name, ['admin', 'director', 'admin_staff']))
            <a href="{{ route('profiles.edit', $user->user_id) }}" class="btn-primary font-khmer inline-flex items-center gap-2 shadow-sm hover:shadow transition-all">
                <i data-lucide="edit" class="w-4 h-4"></i>
                {{ __('កែប្រែប្រវត្តិរូប') }}
            </a>
            @endif
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        
        {{-- ── Left Sidebar (Avatar & Quick Info) ── --}}
        <x-card-container class="p-6 text-center flex flex-col gap-5 lg:col-span-1">
            <div class="relative w-36 h-36 mx-auto">
                <img src="{{ $user->profile->avatar_url }}" alt="Avatar" class="w-full h-full object-cover rounded-full border-4 border-slate-100 dark:border-slate-700 shadow-md">
                @if($user->status === 'active')
                <div class="absolute bottom-2 right-2 w-5 h-5 bg-green-500 border-2 border-white dark:border-slate-800 rounded-full" title="{{ __('សកម្ម') }}"></div>
                @else
                <div class="absolute bottom-2 right-2 w-5 h-5 bg-red-500 border-2 border-white dark:border-slate-800 rounded-full" title="{{ __('អសកម្ម') }}"></div>
                @endif
            </div>

            <div>
                <h2 class="font-khmer-title font-bold text-xl text-slate-900 dark:text-slate-100 mb-1">{{ $user->name }}</h2>
                <p class="font-mono text-xs text-slate-500 dark:text-slate-400 mb-3">ID: {{ $user->profile->employee_id }}</p>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-400 font-khmer">
                    {{ $user->role?->role_name }}
                </span>
            </div>

            <div class="border-t border-slate-100 dark:border-slate-700 pt-5 text-left flex flex-col gap-3.5">
                <div>
                    <p class="text-xs text-slate-400 font-khmer mb-0.5">{{ __('ផ្នែក/ការិយាល័យ') }}</p>
                    <p class="text-sm font-semibold text-slate-800 dark:text-slate-200 font-khmer">{{ $user->department?->department_name ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-khmer mb-0.5">{{ __('ក្របខ័ណ្ឌការងារ') }}</p>
                    <p class="text-sm font-semibold text-slate-800 dark:text-slate-200 font-khmer">{{ $user->profile->employment_type ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-khmer mb-0.5">{{ __('កាលបរិច្ឆេទចូលបម្រើការងារ') }}</p>
                    <p class="text-sm font-semibold text-slate-800 dark:text-slate-200 font-mono">
                        {{ $user->profile->join_date ? $user->profile->join_date->format('d/m/Y') : '—' }}
                    </p>
                </div>
            </div>

            @if($user->profile->cv_url)
            <div class="border-t border-slate-100 dark:border-slate-700 pt-4">
                <a href="{{ $user->profile->cv_url }}" target="_blank" download class="btn-primary w-full inline-flex justify-center items-center gap-2 font-khmer text-xs py-2.5">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    {{ __('ទាញយក CV / សញ្ញាបត្រ') }}
                </a>
            </div>
            @endif
        </x-card-container>

        {{-- ── Right Side (Details) ── --}}
        <div class="flex flex-col gap-6 lg:col-span-2">
            
            <x-card-container :title="__('ព័ត៌មានផ្ទាល់ខ្លួន (Personal Information)')" accent="teal">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-khmer mb-1">{{ __('ភេទ') }}</p>
                        <p class="text-sm font-bold text-slate-800 dark:text-slate-200 font-khmer">{{ $user->profile->gender === 'male' || $user->profile->gender === 'Male' ? __('ប្រុស') : __('ស្រី') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-khmer mb-1">{{ __('ថ្ងៃខែឆ្នាំកំណើត') }}</p>
                        <p class="text-sm font-bold text-slate-800 dark:text-slate-200 font-mono">{{ $user->profile->dob ? $user->profile->dob->format('d/m/Y') : '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-khmer mb-1">{{ __('លេខទូរស័ព្ទ') }}</p>
                        <p class="text-sm font-bold text-slate-800 dark:text-slate-200 font-mono">{{ $user->profile->phone_number ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-khmer mb-1">{{ __('អ៊ីមែល') }}</p>
                        <p class="text-sm font-bold text-slate-800 dark:text-slate-200 font-sans">{{ $user->email }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-khmer mb-1">{{ __('មុខតំណែង') }}</p>
                        <p class="text-sm font-bold text-slate-800 dark:text-slate-200 font-khmer">{{ $user->profile->position ?? '—' }}</p>
                    </div>
                </div>
            </x-card-container>

            <x-card-container :title="__('ប្រវត្តិសិក្សា និងជំនាញ (Academic & Skills)')" accent="blue">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-khmer mb-1">{{ __('កម្រិតវប្បធម៌ខ្ពស់បំផុត') }}</p>
                        <p class="text-sm font-bold text-slate-800 dark:text-slate-200 font-khmer">{{ $user->profile->highest_degree ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-khmer mb-1">{{ __('ជំនាញឯកទេស') }}</p>
                        <p class="text-sm font-bold text-slate-800 dark:text-slate-200 font-khmer">{{ $user->profile->specialization ?? '—' }}</p>
                    </div>
                </div>
            </x-card-container>

        </div>
    </div>
</div>
@endsection
