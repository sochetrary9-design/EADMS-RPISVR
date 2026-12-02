@extends('layouts.admin')

@section('title', __('កែប្រែផ្នែក/ការិយាល័យ'))
@section('page-title', __('កែប្រែផ្នែក/ការិយាល័យ'))
@section('breadcrumb', 'EADMS / ' . __('ផ្នែក និងការិយាល័យ') . ' / ' . __('កែប្រែ'))

@section('content')
<div class="max-w-4xl mx-auto flex flex-col gap-6">

    <x-page-header 
        :title="__('កែប្រែផ្នែក/ការិយាល័យ')" 
        :subtitle="__('សូមកែប្រែព័ត៌មានផ្នែក ឬការិយាល័យខាងក្រោម។')" 
        :backUrl="route('departments.index')" 
    />

    <x-card-container :title="__('ព័ត៌មានផ្នែក និងការិយាល័យ')" accent="teal">
        @if($errors->any())
            <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-lg">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('departments.update', $department->department_id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2 font-khmer">{{ __('ឈ្មោះផ្នែក/ការិយាល័យ (Khmer) *') }}</label>
                <input type="text" name="department_name" value="{{ old('department_name', $department->department_name) }}" required class="eadms-input w-full dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600 font-khmer @error('department_name') border-red-500 @enderror" placeholder="{{ __('ឧទាហរណ៍៖ ផ្នែករដ្ឋបាល') }}">
                @error('department_name')
                    <p class="text-red-500 text-xs mt-1 font-khmer">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2 font-khmer">{{ __('Department Name (English)') }}</label>
                <input type="text" name="name_en" value="{{ old('name_en', $department->name_en) }}" class="eadms-input w-full dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600 font-khmer @error('name_en') border-red-500 @enderror" placeholder="e.g. Administration">
                @error('name_en')
                    <p class="text-red-500 text-xs mt-1 font-khmer">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2 font-khmer">{{ __('លេខកូដ (Code)') }}</label>
                <input type="text" name="code" value="{{ old('code', $department->code) }}" class="eadms-input w-full dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600 font-khmer @error('code') border-red-500 @enderror" placeholder="{{ __('ឧទាហរណ៍៖ ADM') }}">
                @error('code')
                    <p class="text-red-500 text-xs mt-1 font-khmer">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="form-label block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2 font-khmer">{{ __('ស្ថានភាព') }}</label>
                <select name="status" class="eadms-input w-full dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600 font-khmer">
                    <option value="active" {{ old('status', $department->status) == 'active' ? 'selected' : '' }}>{{ __('សកម្ម (Active)') }}</option>
                    <option value="inactive" {{ old('status', $department->status) == 'inactive' ? 'selected' : '' }}>{{ __('អសកម្ម (Inactive)') }}</option>
                </select>
                @error('status')
                    <p class="text-red-500 text-xs mt-1 font-khmer">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-slate-100 dark:border-slate-700">
                <a href="{{ route('departments.index') }}" class="btn-outline px-6 py-2.5 font-khmer">{{ __('បោះបង់') }}</a>
                <button type="submit" class="btn-primary px-8 py-2.5 inline-flex items-center gap-2 font-khmer">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    {{ __('រក្សាទុក') }}
                </button>
            </div>
        </form>
    </x-card-container>
</div>
@endsection
