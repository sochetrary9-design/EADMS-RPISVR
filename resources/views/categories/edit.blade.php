@extends('layouts.admin')

@section('title', __('កែប្រែប្រភេទឯកសារ'))
@section('page-title', __('កែប្រែប្រភេទឯកសារ'))
@section('breadcrumb', 'EADMS / ' . __('ប្រភេទឯកសារ') . ' / ' . __('កែប្រែ'))

@section('content')
<div class="max-w-4xl mx-auto flex flex-col gap-6">

    <x-page-header 
        :title="__('កែប្រែប្រភេទឯកសារ')" 
        :subtitle="__('សូមកែប្រែព័ត៌មានប្រភេទឯកសារខាងក្រោម។')" 
        :backUrl="route('categories.index')" 
    />

    <x-card-container :title="__('ព័ត៌មានប្រភេទឯកសារ')" accent="teal">
        @if($errors->any())
            <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-lg">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('categories.update', $category->category_id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2 font-khmer">{{ __('ឈ្មោះប្រភេទឯកសារ (Khmer) *') }}</label>
                <input type="text" name="category_name" value="{{ old('category_name', $category->category_name) }}" required class="eadms-input w-full dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600 font-khmer @error('category_name') border-red-500 @enderror" placeholder="{{ __('ឧទាហរណ៍៖ លិខិតរដ្ឋបាល') }}">
                @error('category_name')
                    <p class="text-red-500 text-xs mt-1 font-khmer">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2 font-khmer">{{ __('Category Name (English)') }}</label>
                <input type="text" name="name_en" value="{{ old('name_en', $category->name_en) }}" class="eadms-input w-full dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600 font-khmer @error('name_en') border-red-500 @enderror" placeholder="e.g. Administrative Document">
                @error('name_en')
                    <p class="text-red-500 text-xs mt-1 font-khmer">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="form-label block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2 font-khmer">{{ __('លេខកូដ (Code)') }}</label>
                    <input type="text" name="code" value="{{ old('code', $category->code) }}" class="eadms-input w-full dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600 font-khmer @error('code') border-red-500 @enderror" placeholder="{{ __('ឧទាហរណ៍៖ DOC') }}">
                    @error('code')
                        <p class="text-red-500 text-xs mt-1 font-khmer">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="form-label block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2 font-khmer">{{ __('ពណ៌សម្គាល់ (Color)') }}</label>
                    <input type="color" name="color" value="{{ old('color', $category->color ?? '#3B82F6') }}" class="eadms-input h-10 p-1 w-full bg-white dark:bg-slate-900 border-slate-300 dark:border-slate-600 cursor-pointer">
                    @error('color')
                        <p class="text-red-500 text-xs mt-1 font-khmer">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2 font-khmer">{{ __('ការពិពណ៌នា') }}</label>
                <textarea name="description" class="eadms-input w-full dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600 font-khmer @error('description') border-red-500 @enderror" rows="3" placeholder="{{ __('ពិពណ៌នាអំពីប្រភេទឯកសារនេះ...') }}">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-xs mt-1 font-khmer">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="form-label block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2 font-khmer">{{ __('ស្ថានភាព') }}</label>
                <select name="is_active" class="eadms-input w-full dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600 font-khmer">
                    <option value="1" {{ old('is_active', $category->is_active) == '1' ? 'selected' : '' }}>{{ __('សកម្ម (Active)') }}</option>
                    <option value="0" {{ old('is_active', $category->is_active) == '0' ? 'selected' : '' }}>{{ __('អសកម្ម (Inactive)') }}</option>
                </select>
                @error('is_active')
                    <p class="text-red-500 text-xs mt-1 font-khmer">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-slate-100 dark:border-slate-700">
                <a href="{{ route('categories.index') }}" class="btn-outline px-6 py-2.5 font-khmer">{{ __('បោះបង់') }}</a>
                <button type="submit" class="btn-primary px-8 py-2.5 inline-flex items-center gap-2 font-khmer">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    {{ __('រក្សាទុក') }}
                </button>
            </div>
        </form>
    </x-card-container>
</div>
@endsection
