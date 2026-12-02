@extends('layouts.admin')

@section('title', 'កែប្រែឯកសារ')
@section('page-title', 'ឯកសារ')
@section('breadcrumb', 'EADMS / ឯកសារ / កែប្រែ')

@section('content')
<div x-data="documentUpload()" style="display:flex; flex-direction:column; gap:1.5rem; max-width:56rem; margin:0 auto;">

    {{-- Header --}}
    <x-page-header 
        :title="__('កែប្រែឯកសារ')" 
        :subtitle="$document->document_no" 
        :backUrl="route('documents.show', $document->document_id)" 
    />

    <form action="{{ route('documents.update', $document->document_id) }}" method="POST" enctype="multipart/form-data" autocomplete="off">
        @csrf
        @method('PUT')

        {{-- Document Identity --}}
        <x-card-container :title="__('ព័ត៌មានអត្តសញ្ញាណឯកសារ')" accent="gold" class="mb-6">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem;">

                <div>
                    <label class="form-label">លេខឯកសារ / លេខទីដៅ <span style="color:#EF4444;">*</span></label>
                    <input type="text" name="document_no" value="{{ old('document_no', $document->document_no) }}" required class="eadms-input" style="width:100%;">
                    @error('document_no') <p style="color:#EF4444; font-size:0.8125rem; margin-top:0.375rem; font-family:'Siemreap',sans-serif;">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">ប្រភេទឯកសារ <span style="color:#EF4444;">*</span></label>
                    <select name="category_id" required class="eadms-input" style="width:100%;">
                        <option value="">ជ្រើសរើសប្រភេទ</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->category_id }}" {{ old('category_id', $document->category_id) == $cat->category_id ? 'selected' : '' }}>
                                {{ $cat->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="grid-column:1 / -1;">
                    <label class="form-label">កម្មវត្ថុ / ចំណងជើងឯកសារ <span style="color:#EF4444;">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $document->title) }}" required class="eadms-input" style="width:100%;">
                </div>

                <div>
                    <label class="form-label">ការិយាល័យ / ដេប៉ាតឺម៉ង់ <span style="color:#EF4444;">*</span></label>
                    <select name="department_id" required class="eadms-input" style="width:100%;">
                        <option value="">ជ្រើសរើសការិយាល័យ</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->department_id }}" {{ old('department_id', $document->department_id) == $dept->department_id ? 'selected' : '' }}>
                                {{ $dept->department_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label">កម្រិតសម្ងាត់</label>
                    <select name="security_level" required class="eadms-input" style="width:100%;">
                        <option value="public"       {{ old('security_level', $document->security_level) == 'public'       ? 'selected' : '' }}>សាធារណៈ</option>
                        <option value="normal"       {{ old('security_level', $document->security_level) == 'normal'       ? 'selected' : '' }}>ធម្មតា</option>
                        <option value="confidential" {{ old('security_level', $document->security_level) == 'confidential' ? 'selected' : '' }}>ឯកជន</option>
                        <option value="secret"       {{ old('security_level', $document->security_level) == 'secret'       ? 'selected' : '' }}>សម្ងាត់</option>
                    </select>
                </div>

                <div>
                    <label class="form-label">កាលបរិច្ឆេទចេញ</label>
                    <input type="date" name="issue_date" value="{{ old('issue_date', $document->issue_date?->format('Y-m-d')) }}" class="eadms-input" style="width:100%;">
                </div>

                <div>
                    <label class="form-label">កាលបរិច្ឆេទទទួល</label>
                    <input type="date" name="receive_date" value="{{ old('receive_date', $document->receive_date?->format('Y-m-d')) }}" class="eadms-input" style="width:100%;">
                </div>

                <div style="grid-column:1 / -1;">
                    <label class="form-label">បរិយាយ / ចំណាំ</label>
                    <textarea name="description" rows="3" class="eadms-input" style="width:100%; resize:vertical;">{{ old('description', $document->description) }}</textarea>
                </div>
            </div>
        </x-card-container>

        {{-- Existing Files --}}
        @if($document->files->count() > 0)
        <x-card-container :title="__('ឯកសារដែលភ្ជាប់រួចហើយ')" accent="green" class="mb-6">
            <div style="display:flex; flex-direction:column; gap:0.625rem;">
                @foreach($document->files as $file)
                <div class="bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700" style="display:flex; align-items:center; gap:0.875rem; padding:0.75rem 1rem; border:1px solid; border-radius:0.625rem;">
                    <i data-lucide="file" class="w-5 h-5 text-slate-600 dark:text-slate-400" style="flex-shrink:0;"></i>
                    <div style="flex:1; min-width:0;">
                        <p class="text-slate-900 dark:text-slate-100" style="margin:0; font-size:0.9rem; font-weight:700;">{{ $file->file_name }}</p>
                        <p class="text-slate-600 dark:text-slate-400 font-medium" style="margin:0; font-size:0.8rem; font-family:'Inter',sans-serif;">{{ number_format($file->file_size / 1024, 1) }} KB</p>
                    </div>
                    <a href="{{ Storage::url($file->file_path) }}" target="_blank"
                       class="text-teal-600 dark:text-teal-400 font-semibold text-sm hover:underline">
                        Download
                    </a>
                </div>
                @endforeach
            </div>
        </x-card-container>
        @endif

        {{-- Add More Files --}}
        <x-card-container :title="__('ផ្ទុកឯកសារបន្ថែម')" accent="blue" class="mb-6">
            <div x-on:dragover.prevent="isDragging = true"
                 x-on:dragleave.prevent="isDragging = false"
                 x-on:drop.prevent="handleDrop($event)"
                 :class="isDragging ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/30' : 'border-slate-300 dark:border-slate-600 bg-slate-50 dark:bg-slate-800/50'"
                 class="border-2 border-dashed rounded-2xl py-10 px-8 text-center cursor-pointer transition-all duration-200"
                 @click="$refs.fileInput.click()">
                <i data-lucide="cloud-upload" class="w-10 h-10 text-slate-500 dark:text-blue-400 mx-auto mb-3"></i>
                <p class="text-slate-900 dark:text-slate-100 font-bold mb-1 font-khmer text-base">ចុច ឬ អូស &amp; ទម្លាក់ ដើម្បីបន្ថែមឯកសារ</p>
                <p class="text-slate-600 dark:text-slate-400 text-xs font-medium">PDF, DOC, XLSX, PNG, JPG (Max 20MB)</p>
                <input type="file" name="files[]" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg"
                       x-ref="fileInput" @change="handleFileSelect($event)" style="display:none;">
            </div>
            <template x-if="selectedFiles.length > 0">
                <div style="margin-top:1rem; display:flex; flex-direction:column; gap:0.5rem;">
                    <template x-for="(file, index) in selectedFiles" :key="index">
                        <div class="bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700" style="display:flex; align-items:center; gap:0.75rem; padding:0.625rem 0.875rem; border:1px solid; border-radius:0.5rem;">
                            <i data-lucide="file" class="w-4 h-4 text-slate-600 dark:text-slate-400" style="flex-shrink:0;"></i>
                            <div style="flex:1; min-width:0;">
                                <p class="text-slate-900 dark:text-slate-100 font-bold" style="margin:0; font-size:0.875rem;" x-text="file.name"></p>
                                <p class="text-slate-600 dark:text-slate-400 font-medium" style="margin:0; font-size:0.8rem;" x-text="formatBytes(file.size)"></p>
                            </div>
                            <button type="button" @click="removeFile(index)" style="color:#EF4444; background:none; border:none; cursor:pointer;">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </template>
                </div>
            </template>
        </x-card-container>

        {{-- Submit --}}
        <div style="display:flex; align-items:center; justify-content:flex-end; gap:1rem;">
            <a href="{{ route('documents.show', $document->document_id) }}" class="btn-outline" style="font-family:'Siemreap',sans-serif; font-size:1rem;">
                បោះបង់
            </a>
            <button type="submit" class="btn-primary" style="font-family:'Siemreap',sans-serif; font-size:1rem; padding:0.75rem 2rem;">
                <i data-lucide="check" class="w-5 h-5"></i>
                រក្សាទុកការកែប្រែ
            </button>
        </div>

    </form>
</div>

<style>
.form-label { display:block; font-size:0.9375rem; font-weight:600; color:#0F172A; margin-bottom:0.5rem; font-family:'Siemreap',sans-serif; }
</style>

<script>
function documentUpload() {
    return {
        isDragging: false, selectedFiles: [],
        dataTransfer: new DataTransfer(),
        handleDrop(e) { this.isDragging = false; this.addFiles(Array.from(e.dataTransfer.files)); },
        handleFileSelect(e) { this.addFiles(Array.from(e.target.files)); },
        addFiles(files) {
            files.forEach(f => {
                if (!this.selectedFiles.find(x => x.name === f.name && x.size === f.size)) {
                    this.selectedFiles.push(f); this.dataTransfer.items.add(f);
                }
            });
            this.$refs.fileInput.files = this.dataTransfer.files;
        },
        removeFile(i) {
            this.selectedFiles.splice(i, 1);
            this.dataTransfer = new DataTransfer();
            this.selectedFiles.forEach(f => this.dataTransfer.items.add(f));
            this.$refs.fileInput.files = this.dataTransfer.files;
        },
        formatBytes(b) {
            if (b < 1024) return b + ' B';
            if (b < 1048576) return (b/1024).toFixed(1) + ' KB';
            return (b/1048576).toFixed(2) + ' MB';
        }
    }
}
</script>
@endsection
