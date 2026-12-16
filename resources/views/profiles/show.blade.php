@extends('layouts.admin')

@section('title', 'ព័ត៌មានលម្អិតប្រវត្តិរូប')
@section('page-title', 'ប្រវត្តិរូបមន្ត្រី')
@section('breadcrumb', 'EADMS / ប្រវត្តិរូបមន្ត្រី / ព័ត៌មានលម្អិត')

@section('content')
<div class="flex flex-col gap-6">
    
    <x-page-header :title="$user->name" :subtitle="'ID: ' . $user->profile->employee_id" :backUrl="route('profiles.index')">
        <x-slot:actions>
            @php
                $isProfileManagerHeader = in_array(auth()->user()?->role?->role_name, ['admin', 'director', 'deputy_director', 'admin_staff'], true);
                $canEditProfileHeader   = $isProfileManagerHeader || (int) auth()->id() === (int) $user->user_id;
            @endphp
            @if($canEditProfileHeader)
            <div class="flex flex-wrap items-center gap-2">
                @if($isProfileManagerHeader)
                <form action="{{ route('profiles.clear-fields', $user->user_id) }}"
                      method="POST"
                      onsubmit="return confirm('{{ __('តើអ្នកពិតជាចង់សម្អាតទិន្នន័យប្រវត្តិរូប (ថ្ងៃខែឆ្នាំកំណើត ទូរស័ព្ទ មុខតំណែង កម្រិតវប្បធម៌ ជំនាញ ថ្ងៃចូលធ្វើការ) មែនទេ?') }}')">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-sm font-semibold font-khmer bg-white hover:bg-amber-50 text-slate-700 hover:text-amber-700 dark:bg-slate-800 dark:hover:bg-amber-950/30 dark:text-slate-200 dark:hover:text-amber-300 border border-slate-200 dark:border-slate-700 shadow-sm transition-all cursor-pointer">
                        <i data-lucide="eraser" class="w-4 h-4"></i>
                        {{ __('សម្អាតទិន្នន័យ') }}
                    </button>
                </form>
                @endif
                <a href="{{ route('profiles.edit', $user->user_id) }}" class="btn-primary font-khmer inline-flex items-center gap-2 shadow-sm hover:shadow transition-all">
                    <i data-lucide="edit" class="w-4 h-4"></i>
                    {{ __('កែប្រែប្រវត្តិរូប') }}
                </a>
            </div>
            @endif
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        
        {{-- ── Left Sidebar (Avatar & Quick Info) ── --}}
        <x-card-container class="p-6 text-center flex flex-col gap-5 lg:col-span-1">
            @php
                $showPhotoPath = $user->profile?->avatar ?: $user->avatar;
                $hasShowPhoto = !empty($showPhotoPath) && \Illuminate\Support\Facades\Storage::disk('public')->exists($showPhotoPath);
                $showTrimmedName = trim((string) ($user->name ?? 'U'));
                $showInitial = mb_substr($showTrimmedName !== '' ? $showTrimmedName : 'U', 0, 1, 'UTF-8');
                if (preg_match('/^[a-z]/u', $showInitial)) {
                    $showInitial = mb_strtoupper($showInitial, 'UTF-8');
                }
            @endphp
            <div class="relative w-36 h-36 mx-auto">
                @if($hasShowPhoto)
                    <img src="{{ asset('storage/' . ltrim($showPhotoPath, '/')) }}"
                         alt="{{ $user->name }}"
                         class="w-full h-full object-cover rounded-full border-4 border-slate-100 dark:border-slate-700 shadow-md"
                         onerror="this.style.display='none'; if (this.nextElementSibling) this.nextElementSibling.style.display='flex';">
                    <div style="display:none;"
                         class="w-full h-full rounded-full border-4 border-slate-100 dark:border-slate-700 shadow-md flex items-center justify-center bg-[#027658] text-white font-semibold text-4xl leading-none overflow-hidden select-none"
                         aria-hidden="true">{{ $showInitial }}</div>
                @else
                    <div style="display:flex;"
                         class="w-full h-full rounded-full border-4 border-slate-100 dark:border-slate-700 shadow-md flex items-center justify-center bg-[#027658] text-white font-semibold text-4xl leading-none overflow-hidden select-none"
                         aria-hidden="true">{{ $showInitial }}</div>
                @endif
                @if($user->status === 'active')
                <div class="absolute bottom-2 right-2 w-5 h-5 bg-green-500 border-2 border-white dark:border-slate-800 rounded-full" title="{{ __('សកម្ម') }}"></div>
                @else
                <div class="absolute bottom-2 right-2 w-5 h-5 bg-red-500 border-2 border-white dark:border-slate-800 rounded-full" title="{{ __('អសកម្ម') }}"></div>
                @endif
            </div>

            <div>
                <h2 class="font-khmer-title font-bold text-xl text-slate-900 dark:text-slate-100 mb-1">{{ $user->name }}</h2>
                @if($user->profile->full_name_en)
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400 mb-1">{{ $user->profile->full_name_en }}</p>
                @endif
                <p class="font-mono text-xs text-slate-500 dark:text-slate-400 mb-3">ID: {{ $user->profile->employee_id }}</p>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-400 font-khmer">
                    {{ $user->role?->role_name }}
                </span>
            </div>

            <div class="border-t border-slate-100 dark:border-slate-700 pt-5 text-left flex flex-col gap-3.5">
                <div>
                    <p class="text-xs text-slate-400 font-khmer mb-0.5">{{ __('ផ្នែក/ការិយាល័យ') }}</p>
                    <p class="text-sm font-semibold text-slate-800 dark:text-slate-200 font-khmer">{{ $user->department?->department_name ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-khmer mb-0.5">{{ __('ក្របខ័ណ្ឌការងារ') }}</p>
                    <p class="text-sm font-semibold text-slate-800 dark:text-slate-200 font-khmer">{{ $user->profile->employment_type ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-khmer mb-0.5">{{ __('កាលបរិច្ឆេទចូលបម្រើការងារ') }}</p>
                    <p class="text-sm font-semibold text-slate-800 dark:text-slate-200 font-mono">
                        {{ $user->profile->join_date ? $user->profile->join_date->format('d/m/Y') : '—' }}
                    </p>
                </div>
            </div>

            @if($user->profile->cv_file)
            <div class="border-t border-slate-100 dark:border-slate-700 pt-4">
                <a href="{{ route('profiles.cv.download', $user->user_id) }}" class="btn-primary w-full inline-flex justify-center items-center gap-2 font-khmer text-xs py-2.5">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    {{ __('ទាញយក CV / សញ្ញាបត្រ') }}
                </a>
            </div>
            @endif
        </x-card-container>

        {{-- ── Right Side (Details) ── --}}
        <div class="flex flex-col gap-6 lg:col-span-2">
            
            <x-card-container :title="__('ព័ត៌មានផ្ទាល់ខ្លួន (Personal Information)')" accent="teal">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-khmer mb-1">{{ __('ភេទ') }}</p>
                        <p class="text-sm font-bold text-slate-800 dark:text-slate-200 font-khmer">{{ $user->profile->gender === 'male' || $user->profile->gender === 'Male' ? __('ប្រុស') : __('ស្រី') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-khmer mb-1">{{ __('ថ្ងៃខែឆ្នាំកំណើត') }}</p>
                        <p class="text-sm font-bold text-slate-800 dark:text-slate-200 font-mono">{{ $user->profile->date_of_birth ? $user->profile->date_of_birth->format('d/m/Y') : '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-khmer mb-1">{{ __('លេខទូរស័ព្ទ') }}</p>
                        <p class="text-sm font-bold text-slate-800 dark:text-slate-200 font-mono">{{ $user->profile->phone ?? '—' }}</p>
                    </div>
                    @php
                        $isProfileOwnerEmail = (int) auth()->id() === (int) $user->user_id;
                        $canRevealOtherEmail = in_array(auth()->user()?->role?->role_name, ['admin', 'director', 'deputy_director', 'admin_staff'], true);
                    @endphp
                    <div x-data="{ revealed: false }">
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-khmer mb-1">{{ __('អ៊ីមែល') }}</p>
                        @if($isProfileOwnerEmail)
                            <p class="text-sm font-bold text-slate-800 dark:text-slate-200 font-sans">{{ $user->email }}</p>
                        @else
                            <div class="flex items-center gap-2">
                                <p class="text-sm font-bold text-slate-800 dark:text-slate-200 font-sans"
                                   x-text="revealed ? @js($user->email) : @js($user->maskedEmail())">{{ $user->maskedEmail() }}</p>
                                @if($canRevealOtherEmail)
                                    <button type="button"
                                            @click="revealed = !revealed"
                                            :title="revealed ? '{{ __('Hide Email') }}' : '{{ __('Reveal Email') }}'"
                                            class="inline-flex items-center justify-center p-1 rounded text-slate-400 hover:text-[#027658] hover:bg-slate-100 dark:hover:bg-slate-700 transition cursor-pointer">
                                        <i x-show="!revealed" data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        <i x-show="revealed" x-cloak data-lucide="eye-off" class="w-3.5 h-3.5"></i>
                                    </button>
                                @endif
                            </div>
                        @endif
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-khmer mb-1">{{ __('មុខតំណែង') }}</p>
                        <p class="text-sm font-bold text-slate-800 dark:text-slate-200 font-khmer">{{ $user->position ?? ($user->profile->position ?? '—') }}</p>
                    </div>
                </div>
            </x-card-container>

            <x-card-container :title="__('ប្រវត្តិសិក្សា និងជំនាញ (Academic & Skills)')" accent="blue">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-khmer mb-1">{{ __('កម្រិតវប្បធម៌ខ្ពស់បំផុត') }}</p>
                        <p class="text-sm font-bold text-slate-800 dark:text-slate-200 font-khmer">{{ $user->profile->highest_degree ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-khmer mb-1">{{ __('ជំនាញឯកទេស') }}</p>
                        <p class="text-sm font-bold text-slate-800 dark:text-slate-200 font-khmer">{{ $user->profile->specialization ?? '—' }}</p>
                    </div>
                </div>
            </x-card-container>

            {{-- ── Profile Sheets & Supporting Documents ── --}}
            @php
                $canManageProfileDocs = in_array(auth()->user()?->role?->role_name, ['admin', 'director', 'deputy_director', 'admin_staff'], true)
                    || (int) auth()->id() === (int) $user->user_id;
                $staffDocuments = $user->profile->documents ?? collect();
                $legacyCvPreviewUrl = $user->profile->cv_file ? route('profiles.cv.preview', $user->user_id) : null;
                $legacyCvDownloadUrl = $user->profile->cv_file ? route('profiles.cv.download', $user->user_id) : null;
                $legacyCvDisplayName = $user->profile->cv_display_name;
                $hasUploadErrors = isset($errors) && ($errors->has('documents') || $errors->has('documents.*') || $errors->has('doc_types.*'));
                $docBadgeStyles = [
                    'cv_sheet'          => 'bg-emerald-50 text-[#027658] border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-300 dark:border-emerald-800',
                    'national_id'       => 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-900/30 dark:text-blue-300 dark:border-blue-800',
                    'diploma'           => 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-900/30 dark:text-amber-300 dark:border-amber-800',
                    'appointment_other' => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-700/60 dark:text-slate-300 dark:border-slate-600',
                ];
            @endphp

            <div x-data="{
                    uploadOpen: {{ $hasUploadErrors ? 'true' : 'false' }},
                    previewOpen: false,
                    previewDoc: { title: '', typeLabel: '', previewUrl: '', downloadUrl: '', isImage: false, isPdf: false },
                    openPreview(doc) {
                        this.previewDoc = doc;
                        this.previewOpen = true;
                    }
                 }"
                 @open-staff-doc-upload.window="uploadOpen = true"
                 @keydown.escape.window="previewOpen = false; uploadOpen = false">

                <x-card-container :title="__('ឯកសារសន្លឹកប្រវត្តិរូប & ឯកសារយោង (Profile Sheets & Documents)')" accent="green">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-khmer">
                            {{ __('ឯកសារសរុប៖') }}
                            <span class="font-bold text-slate-800 dark:text-slate-200">{{ $staffDocuments->count() + ($legacyCvPreviewUrl ? 1 : 0) }}</span>
                        </p>

                        @if($canManageProfileDocs)
                        <button type="button"
                                @click="uploadOpen = true"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-semibold font-khmer bg-[#027658] hover:bg-[#025c44] text-white shadow-sm transition cursor-pointer">
                            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                            {{ __('បញ្ចូលសន្លឹកប្រវត្តិរូប') }}
                        </button>
                        @endif
                    </div>

                    @if($staffDocuments->isEmpty() && !$legacyCvPreviewUrl)
                        <div class="rounded-xl border border-dashed border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-800/40 p-8 text-center">
                            <i data-lucide="file-text" class="w-10 h-10 text-slate-300 dark:text-slate-600 mx-auto mb-2.5"></i>
                            <p class="text-sm font-medium text-slate-600 dark:text-slate-300 font-khmer">
                                {{ __('មិនទាន់មានឯកសារសន្លឹកប្រវត្តិរូប ឬឯកសារយោងត្រូវបានផ្ទុកឡើងនៅឡើយទេ។') }}
                            </p>
                        </div>
                    @else
                        <div class="flex flex-col gap-3">
                            @foreach($staffDocuments as $doc)
                                @php
                                    $badgeClass = $docBadgeStyles[$doc->doc_type] ?? $docBadgeStyles['appointment_other'];
                                    $previewUrl = route('profiles.documents.preview', [$user->user_id, $doc->document_id]);
                                    $downloadUrl = route('profiles.documents.download', [$user->user_id, $doc->document_id]);
                                    $sizeLabel = $doc->file_size ? ($doc->file_size >= 1048576 ? number_format($doc->file_size / 1048576, 2) . ' MB' : number_format(max(1, $doc->file_size / 1024), 0) . ' KB') : null;
                                @endphp
                                <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/60 p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:border-emerald-300 dark:hover:border-emerald-700 transition">
                                    <div class="flex items-start gap-3 min-w-0">
                                        <div class="w-10 h-10 rounded-lg shrink-0 flex items-center justify-center {{ $doc->isImage() ? 'bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400' : 'bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-400' }}">
                                            <i data-lucide="{{ $doc->isImage() ? 'image' : 'file-text' }}" class="w-5 h-5"></i>
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold font-khmer border {{ $badgeClass }}">
                                                    {{ $doc->type_label }}
                                                </span>
                                                <span class="text-[11px] text-slate-400 dark:text-slate-500 font-mono">
                                                    {{ $doc->created_at?->format('d/m/Y') }}
                                                </span>
                                                @if($sizeLabel)
                                                    <span class="text-[11px] text-slate-400 dark:text-slate-500 font-mono">• {{ $sizeLabel }}</span>
                                                @endif
                                            </div>

                                            <p class="text-sm font-bold text-slate-800 dark:text-slate-100 font-khmer truncate" title="{{ $doc->title ?: $doc->original_name }}">
                                                {{ $doc->title ?: $doc->original_name }}
                                            </p>
                                            @if($doc->title && $doc->title !== $doc->original_name)
                                                <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $doc->original_name }}</p>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                                        <button type="button"
                                                @click="openPreview({
                                                    title: @js($doc->title ?: $doc->original_name),
                                                    typeLabel: @js($doc->type_label),
                                                    previewUrl: @js($previewUrl),
                                                    downloadUrl: @js($downloadUrl),
                                                    isImage: {{ $doc->isImage() ? 'true' : 'false' }},
                                                    isPdf: {{ $doc->isPdf() ? 'true' : 'false' }}
                                                })"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold font-khmer bg-slate-100 hover:bg-slate-200 text-slate-700 dark:bg-slate-700 dark:hover:bg-slate-600 dark:text-slate-200 transition cursor-pointer">
                                            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                            {{ __('មើលផ្ទាល់ (Preview)') }}
                                        </button>

                                        <a href="{{ $downloadUrl }}"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold font-khmer bg-emerald-50 hover:bg-emerald-100 text-[#027658] dark:bg-emerald-900/30 dark:hover:bg-emerald-900/50 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 transition">
                                            <i data-lucide="download" class="w-3.5 h-3.5"></i>
                                            {{ __('ទាញយក (Download)') }}
                                        </a>

                                        @if($canManageProfileDocs && $doc->isPdf())
                                            <form action="{{ route('profiles.documents.extract', [$user->user_id, $doc->document_id]) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('{{ __('តើអ្នកចង់ទាញទិន្នន័យពីឯកសារនេះមកជំនួសព័ត៌មានបច្ចុប្បន្នមែនទេ?') }}')">
                                                @csrf
                                                <button type="submit"
                                                        title="{{ __('ទាញយកព័ត៌មានពី PDF មកបំពេញប្រវត្តិរូប') }}"
                                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold font-khmer bg-blue-50 hover:bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:hover:bg-blue-900/50 dark:text-blue-300 border border-blue-200 dark:border-blue-800 transition cursor-pointer">
                                                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                                                    {{ __('ទាញទិន្នន័យពីឯកសារ') }}
                                                </button>
                                            </form>
                                        @endif

                                        @if($canManageProfileDocs)
                                            <form action="{{ route('profiles.documents.destroy', [$user->user_id, $doc->document_id]) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('{{ __('តើអ្នកពិតជាចង់លុបឯកសារនេះមែនទេ?') }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        title="{{ __('លុបឯកសារ') }}"
                                                        class="inline-flex items-center justify-center p-1.5 rounded-lg text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/30 transition cursor-pointer">
                                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endforeach

                            @if($legacyCvPreviewUrl)
                                <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/60 p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="flex items-start gap-3 min-w-0">
                                        <div class="w-10 h-10 rounded-lg shrink-0 flex items-center justify-center bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-400">
                                            <i data-lucide="file-text" class="w-5 h-5"></i>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold font-khmer border {{ $docBadgeStyles['cv_sheet'] }} mb-1">
                                                {{ __('សន្លឹកប្រវត្តិរូប (CV / Profile Sheet)') }}
                                            </span>
                                            <p class="text-sm font-bold text-slate-800 dark:text-slate-100 font-khmer truncate" title="{{ $legacyCvDisplayName }}">
                                                {{ $legacyCvDisplayName }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                                        <button type="button"
                                                @click="openPreview({
                                                    title: @js($legacyCvDisplayName),
                                                    typeLabel: @js(__('សន្លឹកប្រវត្តិរូប (CV / Profile Sheet)')),
                                                    previewUrl: @js($legacyCvPreviewUrl),
                                                    downloadUrl: @js($legacyCvDownloadUrl),
                                                    isImage: false,
                                                    isPdf: true
                                                })"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold font-khmer bg-slate-100 hover:bg-slate-200 text-slate-700 dark:bg-slate-700 dark:hover:bg-slate-600 dark:text-slate-200 transition cursor-pointer">
                                            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                            {{ __('មើលផ្ទាល់ (Preview)') }}
                                        </button>
                                        <a href="{{ $legacyCvDownloadUrl }}"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold font-khmer bg-emerald-50 hover:bg-emerald-100 text-[#027658] dark:bg-emerald-900/30 dark:hover:bg-emerald-900/50 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 transition">
                                            <i data-lucide="download" class="w-3.5 h-3.5"></i>
                                            {{ __('ទាញយក (Download)') }}
                                        </a>
                                        @if($canManageProfileDocs && str_ends_with(strtolower((string) $user->profile->cv_file), '.pdf'))
                                            <form action="{{ route('profiles.documents.extract', [$user->user_id, 'legacy']) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('{{ __('តើអ្នកចង់ទាញទិន្នន័យពីឯកសារនេះមកជំនួសព័ត៌មានបច្ចុប្បន្នមែនទេ?') }}')">
                                                @csrf
                                                <button type="submit"
                                                        title="{{ __('ទាញយកព័ត៌មានពី PDF មកបំពេញប្រវត្តិរូប') }}"
                                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold font-khmer bg-blue-50 hover:bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:hover:bg-blue-900/50 dark:text-blue-300 border border-blue-200 dark:border-blue-800 transition cursor-pointer">
                                                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                                                    {{ __('ទាញទិន្នន័យពីឯកសារ') }}
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif
                </x-card-container>

                {{-- ── Inline Document Preview Modal ── --}}
                <div x-show="previewOpen"
                     x-cloak
                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/75 backdrop-blur-sm"
                     @click.self="previewOpen = false">
                    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden">
                        <div class="flex items-center justify-between gap-4 px-5 py-3.5 border-b border-slate-200 dark:border-slate-700">
                            <div class="min-w-0">
                                <span class="text-[11px] font-semibold font-khmer text-[#027658] dark:text-emerald-400" x-text="previewDoc.typeLabel"></span>
                                <h3 class="text-base font-bold text-slate-900 dark:text-slate-100 font-khmer truncate" x-text="previewDoc.title"></h3>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <a :href="previewDoc.downloadUrl"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold font-khmer bg-[#027658] hover:bg-[#025c44] text-white transition">
                                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                                    {{ __('ទាញយក') }}
                                </a>
                                <button type="button"
                                        @click="previewOpen = false"
                                        class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer">
                                    <i data-lucide="x" class="w-5 h-5"></i>
                                </button>
                            </div>
                        </div>

                        <div class="p-4 bg-slate-100 dark:bg-slate-950 flex-1 overflow-auto flex items-center justify-center">
                            <template x-if="previewOpen && previewDoc.isImage">
                                <img :src="previewDoc.previewUrl" :alt="previewDoc.title" class="max-h-[72vh] w-auto rounded-lg shadow object-contain">
                            </template>
                            <template x-if="previewOpen && previewDoc.isPdf">
                                <iframe :src="previewDoc.previewUrl" class="w-full h-[72vh] rounded-lg border border-slate-200 dark:border-slate-700 bg-white"></iframe>
                            </template>
                            <template x-if="previewOpen && !previewDoc.isImage && !previewDoc.isPdf">
                                <div class="text-center py-12">
                                    <p class="text-sm font-khmer text-slate-600 dark:text-slate-300 mb-3">{{ __('មិនអាចមើលផ្ទាល់សម្រាប់ប្រភេទឯកសារនេះបានទេ។ សូមទាញយកដើម្បីបើកមើល។') }}</p>
                                    <a :href="previewDoc.downloadUrl" class="btn-primary font-khmer inline-flex items-center gap-2">
                                        <i data-lucide="download" class="w-4 h-4"></i>
                                        {{ __('ទាញយក (Download)') }}
                                    </a>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                @if($canManageProfileDocs)
                {{-- ── Quick Upload Modal ── --}}
                <div x-show="uploadOpen"
                     x-cloak
                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/70 backdrop-blur-sm"
                     @click.self="uploadOpen = false">
                    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 w-full max-w-3xl max-h-[90vh] overflow-y-auto">
                        <div class="flex items-center justify-between gap-4 px-5 py-4 border-b border-slate-200 dark:border-slate-700">
                            <div>
                                <h3 class="text-base font-bold text-slate-900 dark:text-slate-100 font-khmer">{{ __('បញ្ចូលសន្លឹកប្រវត្តិរូប & ឯកសារយោង') }}</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400 font-khmer">{{ $user->name }} ({{ $user->profile->employee_id }})</p>
                            </div>
                            <button type="button"
                                    @click="uploadOpen = false"
                                    class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer">
                                <i data-lucide="x" class="w-5 h-5"></i>
                            </button>
                        </div>

                        <form action="{{ route('profiles.documents.store', $user->user_id) }}" method="POST" enctype="multipart/form-data" class="p-5 flex flex-col gap-5">
                            @csrf

                            @if($hasUploadErrors)
                                <div class="p-3 bg-red-50 border-l-4 border-red-500 rounded-lg text-red-700 text-xs font-khmer">
                                    <ul class="list-disc pl-4">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @include('profiles.partials.staff-documents-fields')

                            <div class="flex flex-wrap justify-end gap-3 pt-3 border-t border-slate-100 dark:border-slate-700">
                                <button type="button" @click="uploadOpen = false" class="btn-outline font-khmer px-5 py-2 cursor-pointer">
                                    {{ __('បោះបង់') }}
                                </button>
                                <button type="submit" class="btn-primary font-khmer px-6 py-2 inline-flex items-center gap-2 cursor-pointer">
                                    <i data-lucide="upload" class="w-4 h-4"></i>
                                    {{ __('ផ្ទុកឡើង (Upload)') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection
