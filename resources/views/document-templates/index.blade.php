@extends('layouts.admin')

@section('title', __('Document Templates'))
@section('page-title', __('Document Templates'))
@section('breadcrumb', 'EADMS / ' . __('Document Templates'))

@section('content')
<div class="flex flex-col gap-6">

    {{-- ── Page Header ─────────────────────────────────────────────── --}}
    <x-page-header :title="__('Document Templates')">
        <x-slot:subtitle>
            {{ __('សរុប') }} <span class="font-semibold text-slate-700 dark:text-slate-300">{{ $templates->total() }}</span> {{ __('គំរូឯកសារត្រូវបានរកឃើញ') }}
        </x-slot:subtitle>

        <x-slot:actions>
            <a href="{{ route('document-templates.create') }}" class="btn-primary font-khmer inline-flex items-center gap-2 shadow-sm hover:shadow transition-all">
                <i data-lucide="plus" class="w-4 h-4"></i>
                {{ __('+ បញ្ចូលគំរូថ្មី') }}
            </a>
        </x-slot:actions>
    </x-page-header>

    {{-- ── Template Cards Grid ───────────────────────────────────── --}}
    @if($templates->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($templates as $template)
            <div class="stat-card bg-white dark:bg-slate-800 rounded-xl p-5 border border-slate-200 dark:border-slate-700 shadow-sm hover:shadow-md transition-all flex flex-col justify-between h-full relative group">
                
                <div class="flex flex-col flex-grow">
                    {{-- Header with icon & badge --}}
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-teal-50 dark:bg-teal-900/30 text-teal-600 dark:text-teal-400 shrink-0">
                            <i data-lucide="file-text" class="w-5 h-5"></i>
                        </div>
                        <span class="inline-flex items-center text-xs font-semibold px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 font-mono">
                            .DOCX
                        </span>
                    </div>

                    {{-- Title --}}
                    <h3 class="font-khmer-title font-bold text-base md:text-lg text-slate-900 dark:text-slate-100 line-clamp-2 leading-relaxed mb-2" title="{{ $template->title }}">
                        {{ $template->title }}
                    </h3>

                    {{-- Description --}}
                    <p class="text-slate-600 dark:text-slate-400 font-khmer text-sm line-clamp-3 leading-relaxed mb-4 flex-grow">
                        {{ $template->description ?: __('No description provided') }}
                    </p>
                </div>

                {{-- Card Footer Actions --}}
                <div class="mt-auto pt-4 border-t border-slate-100 dark:border-slate-700 flex flex-col gap-2.5">
                    {{-- Download Button (Solid Teal Primary Style) --}}
                    <a href="{{ route('document-templates.download', $template->id) }}" 
                       class="inline-flex items-center justify-center gap-2 w-full py-2.5 px-4 rounded-lg bg-teal-600 hover:bg-teal-700 active:bg-teal-800 text-white font-khmer font-semibold text-sm shadow-sm hover:shadow transition-all">
                        <i data-lucide="download" class="w-4 h-4"></i>
                        {{ __('Download & Open File') }}
                    </a>

                    {{-- Edit & Delete Buttons --}}
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('document-templates.edit', $template) }}" 
                           class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-lg text-xs font-semibold font-khmer text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-700/60 hover:bg-slate-200 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-600 transition-colors">
                            <i data-lucide="edit" class="w-3.5 h-3.5 text-slate-500 dark:text-slate-400"></i>
                            {{ __('Edit') }}
                        </a>

                        <form action="{{ route('document-templates.destroy', $template) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to delete this template?') }}');" class="w-full">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="inline-flex items-center justify-center gap-1.5 w-full py-1.5 px-3 rounded-lg text-xs font-semibold font-khmer text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-950/30 hover:bg-red-100 dark:hover:bg-red-900/50 border border-red-200 dark:border-red-900/50 transition-colors">
                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                {{ __('Delete') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if($templates->hasPages())
            <div class="mt-6">
                {{ $templates->links() }}
            </div>
        @endif
    @else
        <div class="stat-card p-12 text-center bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700">
            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-slate-100 dark:bg-slate-700/50 flex items-center justify-center text-slate-400 dark:text-slate-500">
                <i data-lucide="folder-open" class="w-8 h-8"></i>
            </div>
            <h3 class="font-khmer-title text-lg font-bold text-slate-900 dark:text-slate-100">{{ __('No document templates yet') }}</h3>
            <p class="text-slate-600 dark:text-slate-400 font-khmer text-sm mt-1 max-w-md mx-auto">{{ __('Please click "Add New Template" to get started.') }}</p>
            <a href="{{ route('document-templates.create') }}" class="inline-block mt-4 text-teal-600 dark:text-teal-400 font-semibold hover:underline font-khmer text-base">
                {{ __('+ បញ្ចូលគំរូថ្មី') }}
            </a>
        </div>
    @endif
</div>
@endsection
