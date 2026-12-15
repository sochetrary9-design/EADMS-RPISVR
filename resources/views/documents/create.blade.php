@extends('layouts.admin')

@section('title', __('ចុះបញ្ជីឯកសារថ្មី'))
@section('page-title', __('ឯកសារ'))
@section('breadcrumb', 'EADMS / ' . __('ឯកសារ') . ' / ' . __('ចុះបញ្ជីថ្មី'))

@section('content')
<style>
    .create-doc-page-header {
        border-bottom: none !important;
        padding-bottom: 0.25rem !important;
    }
    .create-doc-page-header .page-header-title {
        text-decoration: none !important;
        border-bottom: none !important;
    }
</style>
<div x-data="documentUpload()" class="flex flex-col gap-6 max-w-4xl mx-auto w-full min-w-0">

    {{-- Header --}}
    <x-page-header 
        class="create-doc-page-header border-b-0 pb-1"
        :title="__('ចុះបញ្ជីឯកសារថ្មី')" 
        :subtitle="__('បំពេញព័ត៌មានឯកសារ និងផ្ទុកឯកសារឡើង')" 
        :backUrl="route('documents.index')" 
    />

    <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data" autocomplete="off">
        @csrf

        {{-- ── Section 1: Document Identity ─────────────────────── --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-6 md:p-8 shadow-sm mb-6">
            {{-- Section Title Header --}}
            <div class="flex items-center gap-3 pb-4 mb-6 border-b border-gray-200">
                <div class="w-1.5 h-6 rounded-full bg-teal-600 shrink-0"></div>
                <h2 class="font-khmer-title font-bold text-xl text-gray-900 leading-snug">
                    {{ __('ព័ត៌មានអត្តសញ្ញាណឯកសារ') }}
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- Document Number --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 font-khmer mb-2">
                        {{ __('លេខឯកសារ / លេខទីដៅ') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="document_no" value="{{ old('document_no') }}" required
                           placeholder="{{ __('Ex. 001/26-RPITSSVR') }}"
                           class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 px-4 py-2.5 text-base font-khmer focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all shadow-xs @error('document_no') border-red-400 @enderror">
                    @error('document_no')
                        <p class="text-red-500 text-xs mt-1.5 font-khmer">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Category --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 font-khmer mb-2">
                        {{ __('ប្រភេទឯកសារ') }} <span class="text-red-500">*</span>
                    </label>
                    <select name="category_id" required autocomplete="off"
                            class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 px-4 py-2.5 text-base font-khmer focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all shadow-xs @error('category_id') border-red-400 @enderror">
                        <option value="" {{ old('category_id') ? '' : 'selected' }}>{{ __('Select Document Type') }}</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->category_id }}" {{ (string) old('category_id') === (string) $cat->category_id ? 'selected' : '' }}>
                                {{ app()->getLocale() === 'en' && !empty($cat->name_en) ? $cat->name_en : __($cat->category_name) }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-red-500 text-xs mt-1.5 font-khmer">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Title --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 font-khmer mb-2">
                        {{ __('កម្មវត្ថុ / ចំណងជើងឯកសារ') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" value="{{ old('title') }}" required
                           placeholder="{{ __('បញ្ចូលកម្មវត្ថុឯកសារ...') }}"
                           class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 px-4 py-2.5 text-base font-khmer focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all shadow-xs @error('title') border-red-400 @enderror">
                    @error('title')
                        <p class="text-red-500 text-xs mt-1.5 font-khmer">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Department --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 font-khmer mb-2">
                        {{ __('ការិយាល័យ / ដេប៉ាតឺម៉ង់') }} <span class="text-red-500">*</span>
                    </label>
                    <select name="department_id" required autocomplete="off"
                            class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 px-4 py-2.5 text-base font-khmer focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all shadow-xs @error('department_id') border-red-400 @enderror">
                        <option value="" {{ old('department_id') ? '' : 'selected' }}>{{ __('Select Office / Department') }}</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->department_id }}" {{ (string) old('department_id') === (string) $dept->department_id ? 'selected' : '' }}>
                                {{ $dept->localized_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('department_id')
                        <p class="text-red-500 text-xs mt-1.5 font-khmer">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Security Level --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 font-khmer mb-2">
                        {{ __('កម្រិតសម្ងាត់') }} <span class="text-red-500">*</span>
                    </label>
                    <select name="security_level" required 
                            class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 px-4 py-2.5 text-base font-khmer focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all shadow-xs">
                        <option value="public"       {{ old('security_level') == 'public'       ? 'selected' : '' }}>{{ __('សាធារណៈ (Public)') }}</option>
                        <option value="normal"       {{ old('security_level', 'normal') == 'normal' ? 'selected' : '' }}>{{ __('ធម្មតា (Normal)') }}</option>
                        <option value="confidential" {{ old('security_level') == 'confidential' ? 'selected' : '' }}>{{ __('ឯកជន (Confidential)') }}</option>
                        <option value="secret"       {{ old('security_level') == 'secret'       ? 'selected' : '' }}>{{ __('សម្ងាត់ (Secret)') }}</option>
                    </select>
                </div>

                {{-- Issue Date --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 font-khmer mb-2">
                        {{ __('កាលបរិច្ឆេទចេញ') }}
                    </label>
                    <input type="date" name="issue_date" value="{{ old('issue_date') }}" 
                           class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 px-4 py-2.5 text-base font-inter focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all shadow-xs">
                </div>

                {{-- Receive Date --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 font-khmer mb-2">
                        {{ __('កាលបរិច្ឆេទទទួល') }}
                    </label>
                    <input type="date" name="receive_date" value="{{ old('receive_date') }}" 
                           class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 px-4 py-2.5 text-base font-inter focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all shadow-xs">
                </div>

                {{-- Description --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 font-khmer mb-2">
                        {{ __('បរិយាយ / ចំណាំ') }}
                    </label>
                    <textarea name="description" rows="3"
                              placeholder="{{ __('បញ្ចូលបរិយាយ ឬ ចំណាំបន្ថែម...') }}"
                              class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 px-4 py-2.5 text-base font-khmer focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all shadow-xs resize-y">{{ old('description') }}</textarea>
                </div>

            </div>
        </div>

        {{-- ── Section 2: File Upload ─────────────────────────────── --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-6 md:p-8 shadow-sm mb-6">
            {{-- Section Title Header --}}
            <div class="flex items-center gap-3 pb-4 mb-6 border-b border-gray-200">
                <div class="w-1.5 h-6 rounded-full bg-blue-500 shrink-0"></div>
                <h2 class="font-khmer-title font-bold text-xl text-gray-900 leading-snug">
                    {{ __('ផ្ទុកឯកសារ') }}
                    <span class="text-sm font-normal text-gray-400 dark:text-slate-400 font-khmer ml-1.5">({{ __('ស្រេចចិត្ត') }})</span>
                </h2>
            </div>

            {{-- Drag & Drop Zone --}}
            <div
                x-on:dragover.prevent="isDragging = true"
                x-on:dragleave.prevent="isDragging = false"
                x-on:drop.prevent="handleDrop($event)"
                :class="isDragging ? 'border-teal-500 bg-teal-50/50' : 'border-gray-300 bg-gray-50/50 hover:bg-gray-50'"
                class="border-2 border-dashed rounded-xl py-12 px-8 text-center cursor-pointer transition-all duration-200"
                @click="$refs.fileInput.click()">

                <i data-lucide="cloud-upload" class="w-12 h-12 text-slate-400 mx-auto mb-4"></i>
                <p class="text-gray-900 text-base font-bold mb-1.5 font-khmer">
                    {{ __('អូស & ទម្លាក់ឯកសារនៅទីនេះ ឬ ចុចដើម្បីជ្រើសរើស') }}
                </p>
                <p class="text-gray-500 text-sm font-sans">
                    {{ __('PDF, DOC, DOCX, XLS, XLSX, PNG, JPG (Max: 20MB per file)') }}
                </p>

                <input type="file" name="files[]" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg"
                       x-ref="fileInput" @change="handleFileSelect($event)"
                       class="hidden">
            </div>

            {{-- File Preview List --}}
            <template x-if="selectedFiles.length > 0">
                <div class="mt-5 flex flex-col gap-2.5">
                    <p class="text-gray-900 font-bold text-sm font-khmer">{{ __('ឯកសារដែលបានជ្រើសរើស') }} (<span x-text="selectedFiles.length"></span>):</p>
                    <template x-for="(file, index) in selectedFiles" :key="index">
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 flex items-center gap-3">
                            <i data-lucide="file" class="w-5 h-5 text-gray-500 shrink-0"></i>
                            <div class="flex-1 min-w-0">
                                <p class="text-gray-900 font-semibold text-sm truncate" x-text="file.name"></p>
                                <p class="text-gray-500 text-xs font-mono" x-text="formatBytes(file.size)"></p>
                            </div>
                            <button type="button" @click="removeFile(index)"
                                    class="text-red-500 hover:text-red-700 p-1 rounded-md transition-colors">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </template>
                </div>
            </template>
        </div>

        {{-- ── Submit Buttons ─────────────────────────────────────── --}}
        <div class="flex flex-wrap items-center justify-end gap-3 mt-6">
            <a href="{{ route('documents.index') }}" class="btn-outline font-khmer px-6 py-2.5 min-h-[42px]">
                {{ __('បោះបង់') }}
            </a>
            <button type="submit" class="btn-primary font-khmer px-6 sm:px-8 py-2.5 min-h-[42px] inline-flex items-center gap-2">
                <i data-lucide="check" class="w-4 h-4"></i>
                {{ __('ចុះបញ្ជី & រក្សាទុក') }}
            </button>
        </div>

    </form>
</div>

<script>
function documentUpload() {
    return {
        isDragging: false,
        selectedFiles: [],
        dataTransfer: new DataTransfer(),

        handleDrop(event) {
            this.isDragging = false;
            const files = Array.from(event.dataTransfer.files);
            this.addFiles(files);
        },

        handleFileSelect(event) {
            const files = Array.from(event.target.files);
            this.addFiles(files);
        },

        addFiles(files) {
            files.forEach(file => {
                // Avoid duplicates by name and size
                if (!this.selectedFiles.find(f => f.name === file.name && f.size === file.size)) {
                    this.selectedFiles.push(file);
                    this.dataTransfer.items.add(file);
                }
            });
            // Sync back to the input
            this.$refs.fileInput.files = this.dataTransfer.files;
            this.$nextTick(() => {
                if (window.lucide) lucide.createIcons();
            });
        },

        removeFile(index) {
            this.selectedFiles.splice(index, 1);
            this.dataTransfer = new DataTransfer();
            this.selectedFiles.forEach(f => this.dataTransfer.items.add(f));
            this.$refs.fileInput.files = this.dataTransfer.files;
            this.$nextTick(() => {
                if (window.lucide) lucide.createIcons();
            });
        },

        formatBytes(bytes) {
            if (bytes < 1024) return bytes + ' B';
            if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
            return (bytes / 1048576).toFixed(2) + ' MB';
        }
    }
}
</script>
@endsection