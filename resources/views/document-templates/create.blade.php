@extends('layouts.admin')

@section('title', __('Add New Template'))
@section('page-title', __('Add New Template'))
@section('breadcrumb', 'EADMS / ' . __('Document Templates') . ' / ' . __('Add New Template'))

@section('content')
<div class="max-w-4xl mx-auto flex flex-col gap-6">

    <x-page-header 
        :title="__('Add New Template')" 
        :subtitle="__('Please upload a new document template (.docx format only) for others to download.')" 
        :backUrl="route('document-templates.index')" 
    />

    <x-card-container :title="__('ព័ត៌មានគំរូឯកសារ')" accent="teal">
        @if($errors->any())
            <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-lg">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('document-templates.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="form-label block text-sm font-semibold text-slate-900 dark:text-slate-100 mb-2">{{ __('Template Title *') }}</label>
                <input type="text" name="title" value="{{ old('title') }}" required class="eadms-input w-full dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600" placeholder="{{ __('e.g., Mission Order') }}">
            </div>

            <div class="mb-4">
                <label class="form-label block text-sm font-semibold text-slate-900 dark:text-slate-100 mb-2">{{ __('Description') }}</label>
                <input type="text" name="description" value="{{ old('description') }}" class="eadms-input w-full dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600" placeholder="{{ __('Describe how this template is used') }}">
            </div>

            <div class="mb-6">
                <label class="form-label block text-sm font-semibold text-slate-900 dark:text-slate-100 mb-2">{{ __('Word Template File (.docx) *') }}</label>
                <div class="border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-xl p-8 text-center bg-slate-50 dark:bg-slate-800/50 relative hover:bg-slate-100 dark:hover:bg-slate-700/60 transition-colors cursor-pointer" onclick="document.getElementById('template_file').click()">
                    <i data-lucide="file-text" class="w-12 h-12 text-slate-400 mx-auto mb-3"></i>
                    <p class="text-slate-700 dark:text-slate-200 font-semibold">{{ __('Click to select or drag and drop file here') }}</p>
                    <p class="text-slate-500 dark:text-slate-400 text-xs font-medium mt-1">{{ __('Only .docx files are allowed') }}</p>
                    <input type="file" name="template_file" id="template_file" accept=".docx" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-slate-100 dark:border-slate-700">
                <a href="{{ route('document-templates.index') }}" class="btn-outline font-khmer px-6 py-2.5">{{ __('Cancel') }}</a>
                <button type="submit" class="btn-primary font-khmer px-8 py-2.5 inline-flex items-center gap-2">
                    <i data-lucide="upload" class="w-4 h-4"></i>
                    {{ __('Save') }}
                </button>
            </div>
        </form>
    </x-card-container>
</div>
@endsection
