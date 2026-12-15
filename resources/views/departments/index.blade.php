@extends('layouts.admin')

@section('title', __('ផ្នែក និងការិយាល័យ'))
@section('page-title', __('ផ្នែក និងការិយាល័យ (Departments & Offices)'))
@section('breadcrumb', 'EADMS / ' . __('ផ្នែក និងការិយាល័យ'))

@section('content')

<x-page-header :title="__('គ្រប់គ្រងផ្នែក និងការិយាល័យ')">
    <x-slot:subtitle>
        {{ __('សរុបមាន') }} <span class="font-semibold text-slate-700">{{ $departments->count() }}</span> {{ __('ផ្នែក/ការិយាល័យ នៅក្នុងវិទ្យាស្ថាន។') }}
    </x-slot:subtitle>

    <x-slot:actions>
        <a href="{{ route('departments.create') }}" class="btn-primary font-khmer inline-flex items-center gap-2 shadow-sm hover:shadow transition-all">
            <i data-lucide="plus" class="w-4 h-4"></i>
            {{ __('បង្កើតផ្នែកថ្មី') }}
        </a>
    </x-slot:actions>
</x-page-header>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    @forelse($departments as $dept)
        <div class="stat-card dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex flex-col justify-between relative overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 opacity-5 pointer-events-none transform translate-x-6 -translate-y-6">
                <i data-lucide="building-2" style="color: #2563eb; stroke-width: 3px;" class="w-full h-full"></i>
            </div>
            
            <div class="flex items-start gap-3 z-10">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center shadow-sm bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 shrink-0 mt-1">
                    <i data-lucide="building-2" class="w-5 h-5"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <h3 class="font-khmer-title text-slate-900 dark:text-slate-200 font-bold text-base leading-loose pt-2 pb-1" title="{{ (app()->getLocale() === 'en' && !empty($dept->name_en)) ? $dept->name_en : $dept->department_name }}">
                        {{ (app()->getLocale() === 'en' && !empty($dept->name_en)) ? $dept->name_en : $dept->department_name }}
                    </h3>
                    <div class="flex items-center gap-2 mt-1">
                        <p class="text-slate-600 dark:text-slate-300 text-xs font-mono font-medium leading-none">{{ $dept->code ?? 'N/A' }}</p>
                        @if($dept->status === 'active')
                            <span class="inline-block w-3 h-3 bg-green-500 rounded-full shrink-0" title="{{ __('សកម្ម') }}"></span>
                        @else
                            <span class="inline-block w-3 h-3 bg-red-400 dark:bg-red-500 rounded-full shrink-0" title="{{ __('អសកម្ម') }}"></span>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700 flex justify-between items-center z-10">
                <div class="flex items-center gap-1.5">
                    <a href="{{ route('users.index', ['department_id' => $dept->department_id]) }}" class="text-xs font-semibold px-2 py-1 rounded bg-slate-50 dark:bg-slate-700 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-600 font-khmer hover:bg-slate-100 dark:hover:bg-slate-600 transition-colors flex items-center gap-1 leading-normal" title="{{ __('មន្ត្រី') }}">
                        <i data-lucide="users" class="w-3.5 h-3.5"></i>
                        <span>{{ $dept->staff_count ?? 0 }}</span>
                    </a>
                    <a href="{{ route('documents.index', ['department_id' => $dept->department_id]) }}" class="text-xs font-semibold px-2 py-1 rounded bg-slate-50 dark:bg-slate-700 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-600 font-khmer hover:bg-slate-100 dark:hover:bg-slate-600 transition-colors flex items-center gap-1" title="{{ __('ឯកសារ') }}">
                        <i data-lucide="files" class="w-3.5 h-3.5"></i>
                        <span>{{ $dept->documents_count ?? 0 }}</span>
                    </a>
                </div>
                
                <a href="{{ route('departments.edit', $dept->department_id) }}" class="icon-btn text-slate-600 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors flex items-center justify-center shrink-0" title="{{ __('កែប្រែ') }}" style="width: 1.75rem; height: 1.75rem;">
                    <i data-lucide="edit" class="w-4 h-4"></i>
                </a>
            </div>
        </div>
    @empty
        <div class="col-span-full py-12 text-center text-slate-600 dark:text-slate-300 font-medium font-khmer">
            <i data-lucide="building-2" class="w-12 h-12 mx-auto mb-3 text-slate-400 dark:text-slate-600"></i>
            <p>{{ __('មិនទាន់មានទិន្នន័យផ្នែក ឬការិយាល័យនៅឡើយទេ!') }}</p>
        </div>
    @endforelse
</div>

<style>
    .font-khmer { font-family: 'Siemreap', sans-serif; }
    .font-khmer-title { font-family: 'Siemreap', sans-serif; }
</style>
@endsection
