@extends('layouts.admin')

@section('title', __('Staff and Teacher Profiles'))
@section('page-title', __('Staff and Officials'))
@section('breadcrumb', __('EADMS / Staff Profiles'))

@section('content')
<div class="flex flex-col gap-6">

    {{-- ── Header ── --}}
    <x-page-header :title="__('Staff and Teacher Profiles List')">
        <x-slot:subtitle>
            {{ __('Manage and search for all staff details.') }}
        </x-slot:subtitle>

        <x-slot:actions>
            @if(in_array(auth()->user()->role?->role_name, ['admin', 'director', 'admin_staff']))
            <a href="{{ route('profiles.create') }}" class="btn-primary font-khmer inline-flex items-center gap-2 shadow-sm hover:shadow transition-all">
                <i data-lucide="plus" class="w-4 h-4"></i>
                {{ __('Create Profile') }}
            </a>
            @endif
        </x-slot:actions>
    </x-page-header>

    {{-- ── Filters ── --}}
    <x-card-container class="p-5">
        <form action="{{ route('profiles.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-stretch md:items-center w-full">
            <select name="department_id" class="eadms-input w-full md:w-auto" style="min-width:220px;">
                <option value="">{{ __('-- All Offices/Departments --') }}</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->department_id }}" {{ request('department_id') == $dept->department_id ? 'selected' : '' }}>
                        {{ app()->getLocale() == 'en' && !empty($dept->name_en) ? $dept->name_en : $dept->department_name }}
                    </option>
                @endforeach
            </select>
            
            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('Search name or ID...') }}" class="eadms-input flex-grow">
            
            <button type="submit" class="btn-primary inline-flex justify-center items-center gap-2">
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
                <div class="h-20 bg-gradient-to-r from-slate-900 to-slate-800 relative">
                    <img src="{{ $user->profile->avatar_url }}" alt="{{ $user->name }}" 
                         class="w-20 h-20 rounded-full border-4 border-white dark:border-slate-800 absolute -bottom-10 left-1/2 -translate-x-1/2 object-cover bg-white shadow-md">
                </div>

                {{-- Info --}}
                <div class="pt-12 p-5 text-center flex-1 flex flex-col">
                    <h3 class="font-khmer-title font-bold text-base text-slate-900 dark:text-slate-100 mb-1">
                        {{ $user->name }}
                    </h3>
                    <p class="text-xs font-mono text-slate-500 dark:text-slate-400 mb-2">
                        ID: {{ $user->profile->employee_id }}
                    </p>
                    
                    <span class="inline-block mx-auto mb-3 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 font-khmer">
                        {{ __(trim($user->role?->role_name ?? __('No Role'))) }}
                    </span>

                    <p class="text-sm font-medium text-slate-700 dark:text-slate-300 font-khmer mb-1">
                        {{ app()->getLocale() == 'en' && $user->department && !empty($user->department->name_en) ? $user->department->name_en : ($user->department->department_name ?? __('No Department')) }}
                    </p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 font-khmer mb-4">
                        {{ __('Education Level:') }} <strong class="text-slate-800 dark:text-slate-200">{{ $user->profile->highest_degree ?? '—' }}</strong>
                    </p>

                    <div class="mt-auto pt-3 border-t border-slate-100 dark:border-slate-700">
                        <a href="{{ route('profiles.show', $user->user_id) }}" class="btn-outline w-full inline-block text-center py-2 text-xs font-semibold font-khmer">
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
</div>
@endsection
