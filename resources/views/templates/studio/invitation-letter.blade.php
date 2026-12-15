@extends('layouts.admin')

@section('title', __('Document Studio') . ' — ' . __('លិខិតអញ្ជើញប្រជុំ'))
@section('page-title', __('Document Studio'))
@section('breadcrumb', 'EADMS / ' . __('Document Templates') . ' / ' . __('លិខិតអញ្ជើញប្រជុំ'))

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Moul&family=Siemreap&display=swap" rel="stylesheet">

<style>
    @font-face {
        font-family: 'Khmer OS Muol Light';
        src: url('{{ asset('fonts/KhmerOSmuollight.ttf') }}') format('truetype');
        font-weight: 400;
        font-style: normal;
        font-display: swap;
    }
    @font-face {
        font-family: 'Khmer OS Siemreap';
        src: url('{{ asset('fonts/KhmerOSsiemreap.ttf') }}') format('truetype');
        font-weight: 400;
        font-style: normal;
        font-display: swap;
    }

    .studio-left-card h2.font-khmer-title {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Khmer OS Siemreap', 'Siemreap', sans-serif !important;
        font-weight: 700 !important;
    }
    .studio-a4-sheet {
        font-family: 'Times New Roman', Times, 'Khmer OS Siemreap', serif !important;
        width: 100%;
        max-width: 794px;
        min-height: 1050px;
        padding: 36px 40px 36px 48px;
        background: #ffffff !important;
        color: #0f172a !important;
        box-sizing: border-box;
        overflow-wrap: break-word;
        font-size: 13px;
        line-height: 1.65;
    }
    .studio-a4-sheet * {
        color: #0f172a;
        font-family: 'Times New Roman', Times, 'Khmer OS Siemreap', 'Siemreap', serif !important;
    }
    .studio-double-underline {
        text-decoration-line: underline;
        text-decoration-style: double;
        text-underline-offset: 5px;
        text-decoration-thickness: 1.5px;
    }
    .studio-a4-sheet .studio-font-siemreap {
        font-family: 'Times New Roman', Times, 'Khmer OS Siemreap', 'Siemreap', 'Noto Sans Khmer', serif !important;
    }
    .studio-a4-sheet .studio-font-muol {
        font-family: 'Times New Roman', Times, 'Khmer OS Muol Light', 'Moul', serif !important;
        font-weight: 400 !important;
        font-synthesis-weight: none;
    }
    .studio-detail-val {
        padding-left: 2mm;
    }
    @media (max-width: 639px) {
        .studio-a4-sheet {
            padding: 18px 14px;
            min-height: auto;
            font-size: 12px;
            line-height: 1.55;
        }
        .studio-detail-val {
            padding-left: 0;
        }
    }
</style>

<div x-data="invitationLetterStudio()" class="flex flex-col gap-5">

    {{-- ── Header Bar ── --}}
    <div class="studio-no-print">
        <x-page-header
            :title="__('ស្ទូឌីយ៉ូបង្កើតឯកសារ — លិខិតអញ្ជើញប្រជុំ')"
            :subtitle="__('បំពេញទិន្នន័យខាងឆ្វេង ដើម្បីមើលគំរូ A4 ផ្ទាល់ខាងស្តាំ និងទាញយក Word (.docx) ឬចុះបញ្ជីចូល EADMS')"
            :backUrl="auth()->user()->hasRole('admin') ? route('document-templates.index') : route('documents.index')"
        />
    </div>

    @if(isset($errors) && $errors->any())
        <div class="studio-no-print p-4 bg-red-50 dark:bg-red-950/40 border-l-4 border-red-500 rounded-lg text-red-700 dark:text-red-300 font-khmer text-sm">
            <ul class="list-disc pl-5 m-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ── Split-Screen Workspace ── --}}
    <div class="flex flex-col xl:flex-row gap-6 items-start">

        {{-- ═══════════════════════════════════════════════════════════════ --}}
        {{-- LEFT PANEL (~45%): INTERACTIVE FORM                            --}}
        {{-- ═══════════════════════════════════════════════════════════════ --}}
        <div class="studio-no-print w-full xl:w-[45%] flex flex-col gap-5 min-w-0">

            {{-- 1. Invitation / Event Details --}}
            <x-card-container class="studio-left-card" :title="__('១. ខ្លឹមសារកិច្ចប្រជុំ / កម្មវិធី (Invitation Details)')" accent="teal">
                <div class="flex flex-col gap-4">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 font-khmer m-0">
                                {{ __('ដើម្បីចូលរួម (ប្រធានបទ / កម្មវិធី)') }} <span class="text-red-500">*</span>
                            </label>
                            <button type="button"
                                    x-on:click="toggleBold('subject', $refs.subjectInput)"
                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded border border-slate-300 dark:border-slate-600 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-xs font-bold text-slate-800 dark:text-slate-100 cursor-pointer"
                                    title="{{ __('Bold selected text') }}">
                                <span class="font-serif">B</span>
                                <span class="font-khmer font-medium">{{ __('ដិត') }}</span>
                            </button>
                        </div>
                        <textarea x-ref="subjectInput"
                                  x-model="form.subject"
                                  rows="3"
                                  placeholder="ឧ. កិច្ចប្រជុំពិភាក្សាការងារ “ត្រៀមរៀបចំផែនការបណ្តុះបណ្តាលប្រចាំឆ្នាំ២០២៦”។"
                                  class="eadms-input w-full font-khmer leading-relaxed"></textarea>
                        <label class="inline-flex items-center gap-2 mt-2 text-xs text-slate-700 dark:text-slate-300 font-khmer cursor-pointer select-none">
                            <input type="checkbox" x-model="form.auto_bold_quotes" class="w-4 h-4 accent-teal-600 rounded">
                            <span>{{ __('ដិតអក្សរក្នុងសញ្ញា “...” ដោយស្វ័យប្រវត្តិ') }}</span>
                        </label>
                    </div>

                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                            {{ __('ដែលនឹងប្រព្រឹត្តិទៅ (កាលបរិច្ឆេទ និងម៉ោង)') }} <span class="text-red-500">*</span>
                        </label>
                        <div class="flex gap-1.5">
                            <input type="text"
                                   x-model="form.event_datetime"
                                   placeholder="ថ្ងៃទី៩ ខែធ្នូ ឆ្នាំ២០២៦ ម៉ោង ៩:៣០នាទីព្រឹក។"
                                   class="eadms-input flex-1 text-xs font-khmer">
                            <input type="date"
                                   x-on:change="form.event_datetime = toKhmerDate($event.target.value, false) + ' ម៉ោង ៩:៣០នាទីព្រឹក។'"
                                   class="eadms-input w-10 px-1.5 text-xs cursor-pointer shrink-0"
                                   title="{{ __('Pick Date') }}">
                        </div>
                    </div>

                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                            {{ __('ទីកន្លែង (Venue)') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               x-model="form.venue"
                               placeholder="ឧ. នៅសាលប្រជុំព្រៃបាសាក់"
                               class="eadms-input w-full text-xs font-khmer">
                    </div>

                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                            {{ __('បញ្ជាក់') }}
                            <span class="font-normal text-slate-400">({{ __('Optional — លាក់ដោយស្វ័យប្រវត្តិបើទុកទទេ') }})</span>
                        </label>
                        <input type="text"
                               x-model="form.notes"
                               placeholder="ឧ. ពាក់ឯកសណ្ឋានអាវធំ"
                               class="eadms-input w-full text-xs font-khmer">
                    </div>
                </div>
            </x-card-container>

            {{-- 2. Dynamic Invited Attendees Picker --}}
            <x-card-container class="studio-left-card" :title="__('២. បញ្ជីអ្នកចូលរួមដែលត្រូវអញ្ជើញ')" accent="gold">
                <div class="flex flex-col gap-4">
                    {{-- Toolbar --}}
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-slate-600 dark:text-slate-300 font-khmer">
                            {{ __('ចំនួនដែលបានជ្រើសរើស៖') }}
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-teal-100 dark:bg-teal-900/50 text-teal-800 dark:text-teal-300 font-bold ml-1"
                                  x-text="toKhmerNum(attendees.length) + ' នាក់'"></span>
                        </span>
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button"
                                    x-on:click="openPickerModal()"
                                    class="btn-primary text-xs py-2 px-3 min-h-[38px] inline-flex items-center gap-1.5 font-khmer cursor-pointer">
                                <i data-lucide="users" class="w-3.5 h-3.5"></i>
                                {{ __('ជ្រើសរើសពីប្រវត្តិរូបមន្ត្រី & គ្រូ') }}
                            </button>
                            <button type="button"
                                    x-on:click="addManualRow()"
                                    class="btn-outline text-xs py-2 px-3 min-h-[38px] inline-flex items-center gap-1.5 font-khmer cursor-pointer">
                                <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                                {{ __('បន្ថែមដោយដៃ') }}
                            </button>
                        </div>
                    </div>

                    {{-- Attendee Rows --}}
                    <div class="flex flex-col gap-2.5 max-h-[380px] overflow-y-auto pr-1">
                        <template x-if="attendees.length === 0">
                            <div class="p-5 text-center rounded-xl border border-dashed border-slate-300 dark:border-slate-600 text-slate-500 dark:text-slate-400 text-xs font-khmer">
                                {{ __('មិនទាន់មានអ្នកចូលរួមក្នុងបញ្ជីទេ។ សូមចុច "ជ្រើសរើសពីប្រវត្តិរូបមន្ត្រី & គ្រូ" ឬ "បន្ថែមដោយដៃ"។') }}
                            </div>
                        </template>

                        <template x-for="(person, index) in attendees" :key="person._uid">
                            <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 flex flex-col gap-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold text-teal-700 dark:text-teal-400 font-khmer truncate"
                                          x-text="toKhmerNum(index + 1) + '. ' + (person.name || '{{ __('អ្នកចូលរួមថ្មី') }}')"></span>
                                    <div class="flex items-center gap-1 shrink-0">
                                        <button type="button"
                                                x-on:click="moveRow(index, -1)"
                                                :disabled="index === 0"
                                                class="p-1.5 rounded border border-slate-200 dark:border-slate-600 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 disabled:opacity-40 cursor-pointer"
                                                title="{{ __('Move Up') }}">
                                            <i data-lucide="chevron-up" class="w-3.5 h-3.5"></i>
                                        </button>
                                        <button type="button"
                                                x-on:click="moveRow(index, 1)"
                                                :disabled="index === attendees.length - 1"
                                                class="p-1.5 rounded border border-slate-200 dark:border-slate-600 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 disabled:opacity-40 cursor-pointer"
                                                title="{{ __('Move Down') }}">
                                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                        </button>
                                        <button type="button"
                                                x-on:click="removeRow(index)"
                                                class="p-1.5 rounded border border-red-200 dark:border-red-900/60 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/50 cursor-pointer"
                                                title="{{ __('Remove') }}">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="grid grid-cols-12 gap-2">
                                    <div class="col-span-5 sm:col-span-3">
                                        <select x-model="person.honorific" class="eadms-input w-full text-xs py-1.5 px-2 font-khmer">
                                            <option value="លោក">លោក</option>
                                            <option value="លោកស្រី">លោកស្រី</option>
                                            <option value="កញ្ញា">កញ្ញា</option>
                                            <option value="ឯកឧត្តម">ឯកឧត្តម</option>
                                            <option value="លោកជំទាវ">លោកជំទាវ</option>
                                            <option value="">—</option>
                                        </select>
                                    </div>
                                    <div class="col-span-7 sm:col-span-9">
                                        <input type="text"
                                               x-model="person.name"
                                               placeholder="{{ __('គោត្តនាម និងនាម') }}"
                                               class="eadms-input w-full text-xs py-1.5 px-2.5 font-khmer">
                                    </div>
                                    <div class="col-span-12">
                                        <input type="text"
                                               x-model="person.position"
                                               placeholder="{{ __('តួនាទី / មុខងារ (ឧ. ប្រធានដេប៉ាតឺម៉ង់ / គ្រូបច្ចេកទេស)') }}"
                                               class="eadms-input w-full text-xs py-1.5 px-2.5 font-khmer">
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </x-card-container>

            {{-- 3. Date & Signatory --}}
            <x-card-container class="studio-left-card" :title="__('៣. កាលបរិច្ឆេទ និងហត្ថលេខា')" accent="blue">
                <div class="flex flex-col gap-3.5">
                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">{{ __('ថ្ងៃចន្ទគតិ') }}</label>
                        <input type="text" x-model="form.lunar_date" placeholder="ថ្ងៃព្រហស្បតិ៍ ៩រោច ខែកត្តិក ឆ្នាំមមី អដ្ឋស័ក ព.ស. ២៥៧០" class="eadms-input w-full text-xs font-khmer">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">{{ __('ថ្ងៃសុរិយគតិ') }}</label>
                            <input type="text" x-model="form.solar_date" class="eadms-input w-full text-xs font-khmer">
                        </div>
                        <div>
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">{{ __('អ្នកចុះហត្ថលេខា') }}</label>
                            <input type="text" x-model="form.signatory" class="eadms-input w-full text-xs font-khmer">
                        </div>
                    </div>
                </div>
            </x-card-container>
        </div>

        {{-- ═══════════════════════════════════════════════════════════════ --}}
        {{-- RIGHT PANEL (~55%): ACTION BAR + REAL-TIME A4 LIVE PREVIEW     --}}
        {{-- ═══════════════════════════════════════════════════════════════ --}}
        <div class="w-full xl:w-[55%] xl:sticky xl:top-20 flex flex-col gap-4 min-w-0">

            {{-- Output Action Buttons --}}
            <div class="studio-no-print bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl p-3.5 shadow-sm flex flex-wrap items-center justify-between gap-2.5">
                <span class="text-xs font-bold text-slate-600 dark:text-slate-300 font-khmer flex items-center gap-1.5">
                    <i data-lucide="eye" class="w-4 h-4 text-teal-600 dark:text-teal-400"></i>
                    {{ __('មើលគំរូ A4 ផ្ទាល់ (Live A4 Preview)') }}
                </span>

                <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                    <button type="button"
                            x-on:click="submitExportDocx()"
                            class="min-h-[40px] flex-1 sm:flex-initial justify-center inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-semibold font-khmer bg-blue-600 hover:bg-blue-700 text-white shadow-xs transition-colors cursor-pointer">
                        <i data-lucide="file-down" class="w-4 h-4"></i>
                        {{ __('ទាញយក Word (.docx)') }}
                    </button>

                    @if($canSaveToEadms)
                    <button type="button"
                            x-on:click="openSaveModal()"
                            class="min-h-[40px] flex-1 sm:flex-initial justify-center inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-semibold font-khmer bg-teal-600 hover:bg-teal-700 text-white shadow-xs transition-colors cursor-pointer">
                        <i data-lucide="folder-check" class="w-4 h-4"></i>
                        {{ __('រក្សាទុកចុះបញ្ជីចូល EADMS') }}
                    </button>
                    @endif
                </div>
            </div>

            {{-- Hidden Form for Export Word (.docx) --}}
            <form x-ref="exportForm" action="{{ route('document-templates.studio.invitation-letter.export-docx') }}" method="POST" class="hidden">
                @csrf
                <input type="hidden" name="subject" :value="form.subject">
                <input type="hidden" name="event_datetime" :value="form.event_datetime">
                <input type="hidden" name="venue" :value="form.venue">
                <input type="hidden" name="notes" :value="form.notes">
                <input type="hidden" name="attendees_json" :value="JSON.stringify(attendees)">
                <input type="hidden" name="lunar_date" :value="form.lunar_date">
                <input type="hidden" name="solar_date" :value="form.solar_date">
                <input type="hidden" name="signatory" :value="form.signatory">
                <input type="hidden" name="auto_bold_quotes" :value="form.auto_bold_quotes ? 1 : 0">
            </form>

            {{-- A4 Live Preview Shell (Always crisp white sheet) --}}
            <div class="studio-preview-shell bg-slate-200/80 dark:bg-slate-900/90 p-2 sm:p-5 rounded-2xl border border-slate-300 dark:border-slate-700 overflow-x-auto max-h-[82vh] overflow-y-auto flex flex-col gap-6">

                <div class="studio-a4-sheet shadow-xl mx-auto studio-font-siemreap">
                    {{-- 1. National Motto + Genuine Tacteing Ornament --}}
                    <div class="text-center mb-2">
                        <div class="studio-font-muol text-[13.5px] leading-[1.6]">ព្រះរាជាណាចក្រកម្ពុជា</div>
                        <div class="studio-font-siemreap font-normal text-[13.5px] leading-[1.6]">ជាតិ សាសនា ព្រះមហាក្សត្រ</div>
                        <div class="flex justify-center mt-1 mb-1">
                            <img src="{{ asset('images/tacteing-3.svg') }}"
                                 alt=""
                                 style="width: 24mm; height: auto;"
                                 class="select-none pointer-events-none">
                        </div>
                    </div>

                    {{-- Institute Emblem + Institute Name (Left Block) --}}
                    <div class="mb-3.5 text-left">
                        <div class="inline-flex flex-col items-center max-w-full">
                            <img src="{{ asset('images/logo.png') }}"
                                 alt="RPITSSVR Logo"
                                 style="width: 23mm; height: auto;"
                                 class="mb-1.5 select-none pointer-events-none">
                            <div class="studio-font-muol text-[10.5px] sm:text-[11.5px] leading-[1.55] text-center sm:whitespace-nowrap">
                                វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង
                            </div>
                        </div>
                    </div>

                    {{-- 2. Title (Double Underline) & Issuer & Lead-in --}}
                    <div class="text-center mb-2">
                        <span class="studio-font-muol studio-double-underline text-[14.5px] inline-block">លិខិតអញ្ជើញ</span>
                    </div>
                    <div class="text-center studio-font-muol text-[12.5px] leading-[1.6] mb-3.5">
                        នាយកវិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង
                    </div>

                    <div class="text-left mb-2 pl-1 sm:pl-3">
                        <span class="studio-font-muol underline text-[12.5px]">សូមអញ្ជើញ៖</span>
                    </div>

                    {{-- 3. Dynamic Invited Attendees List --}}
                    <template x-if="attendees.length > 0">
                        <div class="pl-2 sm:pl-6 mb-5 sm:mb-6 flex flex-col gap-0.5 leading-[1.42]">
                            <template x-for="(person, idx) in attendees" :key="'inv-pv-' + person._uid">
                                <div class="flex flex-col sm:flex-row sm:items-baseline gap-0.5 sm:gap-2">
                                    <div class="w-full sm:w-[215px] shrink-0 min-w-0 break-words">
                                        <span x-text="toKhmerNum(idx + 1) + '. ' + (splitStaffName(person).honorific ? splitStaffName(person).honorific + ' ' : '')"></span><span class="studio-font-muol text-[12.5px]" x-text="splitStaffName(person).name"></span>
                                    </div>
                                    <div class="hidden sm:block w-[16px] shrink-0"></div>
                                    <div class="flex-1 min-w-0 break-words pl-4 sm:pl-0" x-text="(person.position || '').trim() || (person.department || '').trim() || '—'"></div>
                                </div>
                            </template>
                        </div>
                    </template>

                    {{-- 4. Meeting / Event Details (Flush-Left Aligned '៖' Colons) --}}
                    <div class="mb-4 flex flex-col gap-1">
                        <div class="flex flex-wrap sm:flex-nowrap items-baseline gap-x-2 gap-y-0.5">
                            <div class="w-[140px] sm:w-[145px] shrink-0">ដើម្បីចូលរួម</div>
                            <div class="w-[14px] sm:w-[16px] text-center shrink-0 font-bold">៖</div>
                            <div class="studio-detail-val flex-1 min-w-[120px] break-words text-left"
                                 x-html="form.subject.trim() ? renderRichTextHtml(form.subject.trim(), form.auto_bold_quotes, true) : 'ចូលរួមកិច្ចប្រជុំ។'"></div>
                        </div>

                        <div class="flex flex-wrap sm:flex-nowrap items-baseline gap-x-2 gap-y-0.5">
                            <div class="w-[140px] sm:w-[145px] shrink-0">ដែលនឹងប្រព្រឹត្តិទៅ</div>
                            <div class="w-[14px] sm:w-[16px] text-center shrink-0 font-bold">៖</div>
                            <div class="studio-detail-val flex-1 min-w-[120px] break-words"
                                 x-text="form.event_datetime.trim() || '...........................'"></div>
                        </div>

                        <div class="flex flex-wrap sm:flex-nowrap items-baseline gap-x-2 gap-y-0.5">
                            <div class="w-[140px] sm:w-[145px] shrink-0">ទីកន្លែង</div>
                            <div class="w-[14px] sm:w-[16px] text-center shrink-0 font-bold">៖</div>
                            <div class="studio-detail-val flex-1 min-w-[120px] break-words"
                                 x-text="form.venue.trim() || '...........................'"></div>
                        </div>

                        <template x-if="form.notes.trim() !== ''">
                            <div class="flex flex-wrap sm:flex-nowrap items-baseline gap-x-2 gap-y-0.5 font-bold">
                                <div class="w-[140px] sm:w-[145px] shrink-0">បញ្ជាក់</div>
                                <div class="w-[14px] sm:w-[16px] text-center shrink-0 font-bold">៖</div>
                                <div class="studio-detail-val flex-1 min-w-[120px] break-words"
                                     x-text="form.notes.trim()"></div>
                            </div>
                        </template>
                    </div>

                    {{-- 5. Center-Right Date & Signature Block --}}
                    <div class="flex justify-end sm:pr-10 mt-7">
                        <div class="w-full sm:w-[62%] text-center">
                            <template x-if="form.lunar_date.trim() !== ''">
                                <div class="text-[12px] sm:text-[12.5px] sm:whitespace-nowrap break-words" x-text="form.lunar_date.trim()"></div>
                            </template>
                            <template x-if="form.solar_date.trim() !== ''">
                                <div class="text-[12px] sm:text-[12.5px]" x-text="form.solar_date.trim()"></div>
                            </template>
                            <div class="studio-font-muol text-[13px] mt-1.5" x-text="form.signatory.trim() || 'នាយកវិទ្យាស្ថាន'"></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════════ --}}
    {{-- MODAL 1: SMART MULTI-STAFF PICKER                                   --}}
    {{-- ═══════════════════════════════════════════════════════════════════ --}}
    <div x-show="pickerOpen"
         x-cloak
         class="studio-no-print fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-3 sm:p-4"
         x-on:keydown.escape.window="pickerOpen = false">
        <div class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden flex flex-col max-h-[85vh]"
             x-on:click.away="pickerOpen = false">
            <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
                <h3 class="font-khmer-title font-bold text-base text-slate-900 dark:text-slate-100 m-0">
                    {{ __('ជ្រើសរើសមន្ត្រី និងគ្រូបច្ចេកទេស') }}
                </h3>
                <button type="button" x-on:click="pickerOpen = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="p-4 border-b border-slate-200 dark:border-slate-700 grid grid-cols-1 sm:grid-cols-12 gap-2.5 bg-slate-50 dark:bg-slate-800/70">
                <div class="sm:col-span-6">
                    <input type="text"
                           x-model="pickerSearch"
                           placeholder="{{ __('ស្វែងរកឈ្មោះ ឬតួនាទី...') }}"
                           class="eadms-input w-full text-xs font-khmer">
                </div>
                <div class="sm:col-span-4">
                    <select x-model="pickerDept" class="eadms-input w-full text-xs font-khmer">
                        <option value="">{{ __('គ្រប់ការិយាល័យ / ដេប៉ាតឺម៉ង់') }}</option>
                        @foreach($allDepartments as $dept)
                            <option value="{{ $dept->department_name }}">{{ $dept->department_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2 flex">
                    <button type="button"
                            x-on:click="toggleAllFiltered()"
                            class="btn-outline w-full text-xs py-1.5 px-2 font-khmer cursor-pointer">
                        {{ __('ទាំងអស់') }}
                    </button>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto p-3 flex flex-col gap-1.5">
                <template x-for="u in filteredDirectory()" :key="u.user_id">
                    <label class="flex items-center gap-3 p-2.5 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/50 cursor-pointer transition-colors">
                        <input type="checkbox"
                               :value="String(u.user_id)"
                               x-model="pickerSelectedIds"
                               class="w-4 h-4 accent-teal-600 rounded shrink-0">
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-bold text-slate-900 dark:text-slate-100 font-khmer truncate"
                                 x-text="u.honorific + ' ' + u.name"></div>
                            <div class="text-xs text-slate-500 dark:text-slate-400 font-khmer truncate"
                                 x-text="(u.position || '—') + (u.department ? ' • ' + u.department : '')"></div>
                        </div>
                    </label>
                </template>
                <template x-if="filteredDirectory().length === 0">
                    <p class="text-center py-8 text-xs text-slate-500 dark:text-slate-400 font-khmer">{{ __('រកមិនឃើញមន្ត្រីដែលត្រូវនឹងការស្វែងរកទេ។') }}</p>
                </template>
            </div>

            <div class="px-5 py-3.5 border-t border-slate-200 dark:border-slate-700 flex flex-wrap items-center justify-between gap-2 bg-slate-50 dark:bg-slate-800/70">
                <span class="text-xs text-slate-600 dark:text-slate-300 font-khmer"
                      x-text="'{{ __('បានជ្រើស៖ ') }}' + pickerSelectedIds.length"></span>
                <div class="flex items-center gap-2">
                    <button type="button" x-on:click="pickerOpen = false" class="btn-outline text-xs py-2 px-4 font-khmer cursor-pointer">
                        {{ __('បោះបង់') }}
                    </button>
                    <button type="button" x-on:click="confirmPickerSelection()" class="btn-primary text-xs py-2 px-4 font-khmer cursor-pointer">
                        {{ __('បន្ថែមចូលលិខិត') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════════ --}}
    {{-- MODAL 2: SAVE & REGISTER INTO EADMS                                 --}}
    {{-- ═══════════════════════════════════════════════════════════════════ --}}
    @if($canSaveToEadms)
    <div x-show="saveModalOpen"
         x-cloak
         class="studio-no-print fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-3 sm:p-4"
         x-on:keydown.escape.window="saveModalOpen = false">
        <form action="{{ route('document-templates.studio.invitation-letter.save-to-eadms') }}"
              method="POST"
              x-on:click.away="saveModalOpen = false"
              class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
            @csrf
            <input type="hidden" name="subject" :value="form.subject">
            <input type="hidden" name="event_datetime" :value="form.event_datetime">
            <input type="hidden" name="venue" :value="form.venue">
            <input type="hidden" name="notes" :value="form.notes">
            <input type="hidden" name="attendees_json" :value="JSON.stringify(attendees)">
            <input type="hidden" name="lunar_date" :value="form.lunar_date">
            <input type="hidden" name="solar_date" :value="form.solar_date">
            <input type="hidden" name="signatory" :value="form.signatory">
            <input type="hidden" name="auto_bold_quotes" :value="form.auto_bold_quotes ? 1 : 0">

            <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
                <h3 class="font-khmer-title font-bold text-base text-slate-900 dark:text-slate-100 m-0">
                    {{ __('រក្សាទុក និងចុះបញ្ជីចូល EADMS') }}
                </h3>
                <button type="button" x-on:click="saveModalOpen = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="p-5 flex flex-col gap-4">
                <div>
                    <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                        {{ __('លេខឯកសារ (Document No)') }}
                        <span class="font-normal text-slate-400">({{ __('ទុកទទេដើម្បីបង្កើតស្វ័យប្រវត្តិ') }})</span>
                    </label>
                    <input type="text" name="document_no" x-model="saveMeta.document_no" placeholder="ឧ. INV-2026-001" class="eadms-input w-full text-xs">
                </div>

                <div>
                    <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                        {{ __('កម្មវត្ថុ / ចំណងជើងឯកសារ') }}
                    </label>
                    <input type="text" name="doc_title" x-model="saveMeta.doc_title" required class="eadms-input w-full text-xs font-khmer">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">{{ __('ប្រភេទឯកសារ') }}</label>
                        <select name="category_id" required class="eadms-input w-full text-xs font-khmer">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->category_id }}" {{ (int) $cat->category_id === (int) $defaultCategoryId ? 'selected' : '' }}>
                                    {{ $cat->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">{{ __('ការិយាល័យ / ដេប៉ាតឺម៉ង់') }}</label>
                        <select name="department_id" required class="eadms-input w-full text-xs font-khmer">
                            @foreach($departments as $dept)
                                <option value="{{ $dept->department_id }}" {{ (int) $dept->department_id === (int) $defaultDepartmentId ? 'selected' : '' }}>
                                    {{ $dept->department_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">{{ __('កម្រិតសម្ងាត់') }}</label>
                    <select name="security_level" class="eadms-input w-full text-xs font-khmer">
                        <option value="normal" selected>{{ __('ធម្មតា') }}</option>
                        <option value="public">{{ __('សាធារណៈ') }}</option>
                        <option value="confidential">{{ __('ឯកជន') }}</option>
                        <option value="secret">{{ __('សម្ងាត់') }}</option>
                    </select>
                </div>
            </div>

            <div class="px-5 py-3.5 border-t border-slate-200 dark:border-slate-700 flex flex-wrap items-center justify-end gap-2 bg-slate-50 dark:bg-slate-800/70">
                <button type="button" x-on:click="saveModalOpen = false" class="btn-outline text-xs py-2 px-4 font-khmer cursor-pointer">
                    {{ __('បោះបង់') }}
                </button>
                <button type="submit" class="btn-primary text-xs py-2 px-5 font-khmer inline-flex items-center gap-1.5 cursor-pointer">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    {{ __('បង្កើត .docx & ចុះបញ្ជី') }}
                </button>
            </div>
        </form>
    </div>
    @endif
</div>

<script>
function invitationLetterStudio() {
    const directory = @json($staffDirectory);
    const khDigits = ['០', '១', '២', '៣', '៤', '៥', '៦', '៧', '៨', '៩'];
    const khMonths = ['', 'មករា', 'កុម្ភៈ', 'មីនា', 'មេសា', 'ឧសភា', 'មិថុនា', 'កក្កដា', 'សីហា', 'កញ្ញា', 'តុលា', 'វិច្ឆិកា', 'ធ្នូ'];

    return {
        directory,
        uidSeq: 1,
        pickerOpen: false,
        pickerSearch: '',
        pickerDept: '',
        pickerSelectedIds: [],
        saveModalOpen: false,

        form: {
            subject: 'កិច្ចប្រជុំត្រីភាគីរវាង “វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង ក្រុមហ៊ុន វ៉ាន់លី ថាយអឺរ ខេមបូឌា ឯ.ក និងវិទ្យាស្ថានឧស្សាហកម្មវិជ្ជាជីវៈ និងបច្ចេកទេសក្វាងស៊ី”។',
            event_datetime: @json($todayTravel) + ' ម៉ោង ៩:៣០នាទីព្រឹក។',
            venue: 'នៅសាលប្រជុំព្រៃបាសាក់',
            notes: '',
            auto_bold_quotes: true,
            lunar_date: 'ថ្ងៃព្រហស្បតិ៍ ៩រោច ខែកត្តិក ឆ្នាំមមី អដ្ឋស័ក ព.ស. ២៥៧០',
            solar_date: @json($todaySolar),
            signatory: 'នាយកវិទ្យាស្ថាន',
        },

        attendees: [
            {
                _uid: 1001,
                user_id: null,
                honorific: 'លោក',
                name: 'សុខ សំណាង',
                position: 'ប្រធានដេប៉ាតឺម៉ង់',
                department: 'ដេប៉ាតឺម៉ង់កុំព្យូទ័រព័ត៌មានវិទ្យា',
            },
        ],

        saveMeta: {
            document_no: '',
            doc_title: '',
        },

        toKhmerNum(val) {
            return String(val ?? '').replace(/[0-9]/g, d => khDigits[Number(d)] ?? d);
        },

        toKhmerDate(isoDate, withProvince = false) {
            if (!isoDate) return '';
            const parts = isoDate.split('-');
            if (parts.length !== 3) return isoDate;
            const y = this.toKhmerNum(parseInt(parts[0], 10));
            const m = khMonths[parseInt(parts[1], 10)] || '';
            const d = this.toKhmerNum(parseInt(parts[2], 10));
            return (withProvince ? 'ស្វាយរៀង ' : '') + `ថ្ងៃទី${d} ខែ${m} ឆ្នាំ${y}`;
        },

        splitStaffName(person) {
            const honorific = (person.honorific || '').trim();
            let name = (person.name || '').trim();
            if (honorific && name.startsWith(honorific)) {
                name = name.slice(honorific.length).trimStart();
            }
            return { honorific, name };
        },

        escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        },

        renderRichTextHtml(text, autoBoldQuotes = true, preserveLineBreaks = false) {
            const raw = String(text ?? '');
            if (!raw) return '';

            const regex = autoBoldQuotes
                ? /(\*\*[^*\r\n]+?\*\*|“[^”\r\n]+”|"[^"\r\n]+")/g
                : /(\*\*[^*\r\n]+?\*\*)/g;

            let html = '';
            let lastIndex = 0;
            let match;

            while ((match = regex.exec(raw)) !== null) {
                if (match.index > lastIndex) {
                    html += this.escapeHtml(raw.slice(lastIndex, match.index));
                }
                const token = match[0];
                if (token.length >= 4 && token.startsWith('**') && token.endsWith('**')) {
                    html += '<strong>' + this.escapeHtml(token.slice(2, -2)) + '</strong>';
                } else {
                    const openQuote = token.slice(0, 1);
                    const closeQuote = token.slice(-1);
                    const inner = token.slice(1, -1).replaceAll('**', '');
                    html += this.escapeHtml(openQuote) + '<strong>' + this.escapeHtml(inner) + '</strong>' + this.escapeHtml(closeQuote);
                }
                lastIndex = regex.lastIndex;
            }

            if (lastIndex < raw.length) {
                html += this.escapeHtml(raw.slice(lastIndex));
            }

            return preserveLineBreaks ? html.replace(/\r?\n/g, '<br>') : html;
        },

        toggleBold(fieldKey, textareaEl) {
            if (!textareaEl) return;
            const value = String(this.form[fieldKey] ?? '');
            const start = textareaEl.selectionStart ?? value.length;
            const end = textareaEl.selectionEnd ?? value.length;

            if (start === end) {
                const placeholder = '**អក្សរដិត**';
                this.form[fieldKey] = value.slice(0, start) + placeholder + value.slice(end);
                this.$nextTick(() => {
                    textareaEl.focus();
                    textareaEl.setSelectionRange(start + 2, start + placeholder.length - 2);
                });
                return;
            }

            const selected = value.slice(start, end);
            const isWrapped = selected.length >= 4 && selected.startsWith('**') && selected.endsWith('**');
            const replacement = isWrapped ? selected.slice(2, -2) : `**${selected}**`;

            this.form[fieldKey] = value.slice(0, start) + replacement + value.slice(end);
            this.$nextTick(() => {
                textareaEl.focus();
                textareaEl.setSelectionRange(start, start + replacement.length);
            });
        },

        refreshIcons() {
            this.$nextTick(() => {
                if (window.lucide) window.lucide.createIcons();
            });
        },

        addManualRow() {
            this.uidSeq++;
            this.attendees.push({
                _uid: Date.now() + this.uidSeq,
                user_id: null,
                honorific: 'លោក',
                name: '',
                position: '',
                department: '',
            });
            this.refreshIcons();
        },

        moveRow(index, delta) {
            const target = index + delta;
            if (target < 0 || target >= this.attendees.length) return;
            const item = this.attendees.splice(index, 1)[0];
            this.attendees.splice(target, 0, item);
            this.refreshIcons();
        },

        removeRow(index) {
            this.attendees.splice(index, 1);
            this.refreshIcons();
        },

        openPickerModal() {
            this.pickerSelectedIds = this.attendees
                .map(s => s.user_id)
                .filter(id => id !== null && id !== undefined)
                .map(id => String(id));
            this.pickerOpen = true;
            this.refreshIcons();
        },

        filteredDirectory() {
            const q = this.pickerSearch.trim().toLowerCase();
            return this.directory.filter(u => {
                const matchDept = !this.pickerDept || u.department === this.pickerDept;
                const matchText = !q
                    || (u.name || '').toLowerCase().includes(q)
                    || (u.position || '').toLowerCase().includes(q)
                    || (u.department || '').toLowerCase().includes(q);
                return matchDept && matchText;
            });
        },

        toggleAllFiltered() {
            const visibleIds = this.filteredDirectory().map(u => String(u.user_id));
            const allChecked = visibleIds.length > 0 && visibleIds.every(id => this.pickerSelectedIds.includes(id));
            if (allChecked) {
                this.pickerSelectedIds = this.pickerSelectedIds.filter(id => !visibleIds.includes(id));
            } else {
                const merged = new Set([...this.pickerSelectedIds, ...visibleIds]);
                this.pickerSelectedIds = Array.from(merged);
            }
        },

        confirmPickerSelection() {
            const existingIds = new Set(
                this.attendees.map(s => s.user_id).filter(id => id !== null).map(id => Number(id))
            );
            this.pickerSelectedIds.forEach(rawId => {
                const id = Number(rawId);
                if (existingIds.has(id)) return;
                const found = this.directory.find(u => Number(u.user_id) === id);
                if (!found) return;
                this.uidSeq++;
                this.attendees.push({
                    _uid: Date.now() + this.uidSeq,
                    user_id: found.user_id,
                    honorific: found.honorific || 'លោក',
                    name: found.name,
                    position: found.position || '',
                    department: found.department || '',
                });
            });
            this.pickerOpen = false;
            this.refreshIcons();
        },

        validateBeforeSubmit() {
            const validAttendees = this.attendees.filter(s => (s.name || '').trim() !== '');
            if (!(this.form.subject || '').trim()) {
                alert(@json(__('សូមបញ្ចូលខ្លឹមសារកម្មវិធី / កិច្ចប្រជុំជាមុនសិន។')));
                return false;
            }
            if (validAttendees.length === 0) {
                alert(@json(__('សូមជ្រើសរើស ឬបញ្ចូលឈ្មោះអ្នកចូលរួមយ៉ាងហោចណាស់ ១ នាក់។')));
                return false;
            }
            return true;
        },

        submitExportDocx() {
            if (!this.validateBeforeSubmit()) return;
            this.$refs.exportForm.submit();
        },

        openSaveModal() {
            if (!this.validateBeforeSubmit()) return;
            const subjectSnippet = (this.form.subject || '').trim().slice(0, 100);
            this.saveMeta.doc_title = 'លិខិតអញ្ជើញ — ' + subjectSnippet;
            this.saveModalOpen = true;
            this.refreshIcons();
        },
    };
}
</script>
@endsection
