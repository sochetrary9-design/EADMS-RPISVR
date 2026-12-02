@extends('layouts.admin')

@section('title', __('Edit Template'))
@section('page-title', __('Edit Template'))
@section('breadcrumb', 'EADMS / ' . __('Document Templates') . ' / ' . __('Edit'))

@section('content')
<div class="max-w-4xl mx-auto flex flex-col gap-6">

    <x-page-header 
        :title="__('Edit Template')" 
        :subtitle="__('You can edit the title, description, or upload a new file to replace the old one.')" 
        :backUrl="route('document-templates.index')" 
    />

    <x-card-container :title="__('កែប្រែគំរូឯកសារ')" accent="teal">
        @if($errors->any())
            <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-lg">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('document-templates.update', $documentTemplate) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label block text-sm font-semibold text-slate-900 dark:text-slate-100 mb-2">{{ __('Template Title *') }}</label>
                <input type="text" name="title" value="{{ old('title', $documentTemplate->title) }}" required class="eadms-input w-full dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600">
            </div>

            <div class="mb-4">
                <label class="form-label block text-sm font-semibold text-slate-900 dark:text-slate-100 mb-2">{{ __('Description') }}</label>
                <input type="text" name="description" value="{{ old('description', $documentTemplate->description) }}" class="eadms-input w-full dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600">
            </div>

            <div class="mb-6">
                <label class="form-label block text-sm font-semibold text-slate-900 dark:text-slate-100 mb-2">{{ __('New Word Template File (.docx) (Leave blank if not changing)') }}</label>
                
                @if($documentTemplate->file_path)
                <div class="mb-3 p-3 bg-teal-50 dark:bg-teal-900/30 border border-teal-100 dark:border-teal-800 rounded-lg flex items-center gap-3">
                    <i data-lucide="file-check" class="w-5 h-5 text-teal-600 dark:text-teal-400"></i>
                    <span class="text-sm font-medium text-teal-900 dark:text-teal-200">{{ __('Current file is saved.') }}</span>
                </div>
                @endif

                <div class="border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-xl p-8 text-center bg-slate-50 dark:bg-slate-800/50 relative hover:bg-slate-100 dark:hover:bg-slate-700/60 transition-colors cursor-pointer" onclick="document.getElementById('template_file').click()">
                    <i data-lucide="file-up" class="w-12 h-12 text-slate-400 mx-auto mb-3"></i>
                    <p class="text-slate-700 dark:text-slate-200 font-semibold">{{ __('Click to select a new file or drag and drop here') }}</p>
                    <p class="text-slate-500 dark:text-slate-400 text-xs font-medium mt-1">{{ __('Only .docx files are allowed') }}</p>
                    <input type="file" name="template_file" id="template_file" accept=".docx" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-slate-100 dark:border-slate-700">
                <a href="{{ route('document-templates.index') }}" class="btn-outline font-khmer px-6 py-2.5">{{ __('Cancel') }}</a>
                <button type="submit" class="btn-primary font-khmer px-8 py-2.5 inline-flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    {{ __('Save Changes') }}
                </button>
            </div>
        </form>
    </x-card-container>
</div>
@endsection
