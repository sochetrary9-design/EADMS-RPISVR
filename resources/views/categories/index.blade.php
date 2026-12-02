@extends('layouts.admin')

@section('title', __('ប្រភេទឯកសារ'))
@section('page-title', __('ប្រភេទឯកសារ (Document Categories)'))
@section('breadcrumb', 'EADMS / ' . __('ប្រភេទឯកសារ'))

@section('content')

<x-page-header :title="__('គ្រប់គ្រងប្រភេទឯកសារ')">
    <x-slot:subtitle>
        {{ __('សរុបមាន') }} <span class="font-semibold text-slate-700">{{ $categories->count() }}</span> {{ __('ប្រភេទសម្រាប់ការចុះបញ្ជី។') }}
    </x-slot:subtitle>

    <x-slot:actions>
        <a href="{{ route('categories.create') }}" class="btn-primary font-khmer inline-flex items-center gap-2 shadow-sm hover:shadow transition-all">
            <i data-lucide="plus" class="w-4 h-4"></i>
            {{ __('បន្ថែមប្រភេទថ្មី') }}
        </a>
    </x-slot:actions>
</x-page-header>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    @forelse($categories as $category)
        <div class="stat-card dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex flex-col relative overflow-hidden" style="min-height: 160px;">
            <div class="absolute top-0 right-0 w-24 h-24 opacity-5 pointer-events-none transform translate-x-6 -translate-y-6">
                <i data-lucide="folder" style="color: {{ $category->badge_color }}; stroke-width: 3px;" class="w-full h-full"></i>
            </div>
            
            <div class="flex items-center gap-3 mb-4 z-10">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center shadow-sm" style="background-color: {{ $category->badge_color }}15; color: {{ $category->badge_color }};">
                    <i data-lucide="tag" class="w-5 h-5"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <h3 class="font-khmer-title text-slate-900 dark:text-slate-200 font-bold text-base leading-loose pt-2 pb-1" title="{{ app()->getLocale() == 'en' && !empty($category->name_en) ? $category->name_en : $category->category_name }}">
                        {{ app()->getLocale() == 'en' && !empty($category->name_en) ? $category->name_en : $category->category_name }}
                    </h3>
                    <p class="text-slate-600 dark:text-slate-300 text-xs font-mono font-medium leading-none">{{ $category->code ?? 'N/A' }}</p>
                </div>
            </div>
            
            <div class="flex-grow z-10">
                <p class="text-slate-600 dark:text-slate-300 font-khmer text-sm line-clamp-2">
                    {{ $category->description ? __($category->description) : __('មិនមានការពិពណ៌នា') }}
                </p>
            </div>
            
            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700 flex justify-between items-center z-10">
                <span class="text-xs font-semibold px-2 py-1 rounded bg-slate-50 dark:bg-slate-700 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-600 font-khmer">
                    {{ __('សរុប៖') }} <span class="font-bold text-slate-900 dark:text-slate-200">{{ $category->documents_count ?? 0 }}</span>
                </span>
                
                <a href="{{ route('categories.edit', $category->category_id) }}" class="icon-btn text-slate-600 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors flex items-center justify-center" title="{{ __('កែប្រែ') }}" style="width: 1.75rem; height: 1.75rem;">
                    <i data-lucide="edit" class="w-4 h-4"></i>
                </a>
            </div>
        </div>
    @empty
        <div class="col-span-full py-12 text-center text-slate-600 dark:text-slate-300 font-medium font-khmer">
            <i data-lucide="folder-open" class="w-12 h-12 mx-auto mb-3 text-slate-400 dark:text-slate-600"></i>
            <p>{{ __('មិនទាន់មានប្រភេទឯកសារនៅឡើយទេ!') }}</p>
        </div>
    @endforelse
</div>



<style>
    .font-khmer { font-family: 'Siemreap', sans-serif; }
    .font-khmer-title { font-family: 'Siemreap', sans-serif; }
</style>
@endsection
