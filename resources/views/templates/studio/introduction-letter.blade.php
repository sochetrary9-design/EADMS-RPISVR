@extends('layouts.admin')

@section('title', __('Document Studio') . ' — ' . __('លិខិតឧទ្ទេសនាម'))
@section('page-title', __('Document Studio'))
@section('breadcrumb', 'EADMS / ' . __('Document Templates') . ' / ' . __('លិខិតឧទ្ទេសនាម'))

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
        padding: 36px 40px;
        background: #ffffff !important;
        color: #0f172a !important;
        box-sizing: border-box;
        overflow-wrap: break-word;
        font-size: 13px;
        line-height: 1.6;
    }
    .studio-a4-sheet * {
        color: #0f172a;
        font-family: 'Times New Roman', Times, 'Khmer OS Siemreap', 'Siemreap', serif !important;
    }
    .studio-a4-sheet .studio-font-siemreap {
        font-family: 'Times New Roman', Times, 'Khmer OS Siemreap', 'Siemreap', 'Noto Sans Khmer', serif !important;
    }
    .studio-a4-sheet .studio-font-muol {
        font-family: 'Times New Roman', Times, 'Khmer OS Muol Light', 'Moul', serif !important;
        font-weight: 400 !important;
    }
    .studio-val-col {
        padding-left: 6mm;
    }
    @media (max-width: 639px) {
        .studio-a4-sheet {
            padding: 18px 14px;
            min-height: auto;
            font-size: 12px;
            line-height: 1.55;
        }
        .studio-val-col {
            padding-left: 0;
        }
    }
    @media print {
        @page {
            size: A4 portrait;
            margin: 0;
        }
        html, body {
            background: #ffffff !important;
            margin: 0 !important;
            padding: 0 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .sidebar, .top-header, .app-footer, .studio-no-print {
            display: none !important;
        }
        .main-area, .content-area {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            background: #ffffff !important;
        }
        .studio-preview-shell {
            background: transparent !important;
            border: none !important;
            padding: 0 !important;
            margin: 0 !important;
            max-height: none !important;
            overflow: visible !important;
        }
        .studio-a4-sheet {
            box-shadow: none !important;
            margin: 0 !important;
            width: 210mm !important;
            max-width: none !important;
            min-height: 296mm !important;
            padding: 12.7mm 15.8mm 12.7mm 17.6mm !important;
            font-size: 11pt !important;
            line-height: 1.55 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            page-break-after: auto;
        }
        .studio-font-muol {
            font-family: 'Times New Roman', Times, 'Khmer OS Muol Light', 'Moul', serif !important;
            font-weight: 400 !important;
        }
        .studio-font-siemreap {
            font-family: 'Times New Roman', Times, 'Khmer OS Siemreap', 'Siemreap', 'Noto Sans Khmer', serif !important;
        }
    }
</style>

<div x-data="introLetterStudio()" class="flex flex-col gap-5">

    {{-- ── Header Bar ── --}}
    <div class="studio-no-print">
        <x-page-header
            :title="__('ស្ទូឌីយ៉ូបង្កើតឯកសារ — លិខិតឧទ្ទេសនាម')"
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
        <div class="studio-no-print w-full xl:w-[45%] flex flex-col gap-5">

            {{-- 1. Letter Header --}}
            <x-card-container class="studio-left-card" :title="__('១. ព័ត៌មានលិខិត (Letter Header)')" accent="teal">
                <div class="flex flex-col gap-4">
                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                            {{ __('លេខលិខិត') }}
                            <span class="font-normal text-slate-500 dark:text-slate-400">({{ __('ទុកទទេប្រសិនបើមិនទាន់មានលេខ') }})</span>
                        </label>
                        <div class="flex flex-wrap sm:flex-nowrap items-center gap-2">
                            <input type="text"
                                   x-model="form.letter_no"
                                   placeholder="ឧ. ១២៥"
                                   class="eadms-input flex-1 min-w-0 font-khmer">
                            <span class="text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap font-khmer bg-slate-100 dark:bg-slate-700 px-2.5 py-2 rounded-lg border border-slate-200 dark:border-slate-600">
                                វ.ព.ភ.ត.ស.ស្វរ/ឧ.ទ.ន
                            </span>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 font-khmer m-0">
                                {{ __('យោង (Reference)') }}
                            </label>
                            <button type="button"
                                    x-on:click="toggleBold('reference', $refs.referenceInput)"
                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded border border-slate-300 dark:border-slate-600 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-xs font-bold text-slate-800 dark:text-slate-100 cursor-pointer"
                                    title="{{ __('Bold selected text') }}">
                                <span class="font-serif">B</span>
                                <span class="font-khmer font-medium">{{ __('ដិត') }}</span>
                            </button>
                        </div>
                        <textarea x-ref="referenceInput"
                                  x-model="form.reference"
                                  rows="3"
                                  placeholder="ឧ. លិខិតអញ្ជើញលេខ ... ចុះថ្ងៃទី... ខែ... ឆ្នាំ២០២៦ របស់..."
                                  class="eadms-input w-full font-khmer leading-relaxed"></textarea>
                    </div>
                </div>
            </x-card-container>

            {{-- 2. Mission Details --}}
            <x-card-container class="studio-left-card" :title="__('២. ខ្លឹមសារបេសកកម្ម (Mission Details)')" accent="blue">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 font-khmer m-0">
                            {{ __('កម្មវិធី / សិក្ខាសាលា / បេសកកម្ម') }} <span class="text-red-500">*</span>
                        </label>
                        <button type="button"
                                x-on:click="toggleBold('mission', $refs.missionInput)"
                                class="inline-flex items-center gap-1 px-2 py-0.5 rounded border border-slate-300 dark:border-slate-600 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-xs font-bold text-slate-800 dark:text-slate-100 cursor-pointer"
                                title="{{ __('Bold selected text') }}">
                            <span class="font-serif">B</span>
                            <span class="font-khmer font-medium">{{ __('ដិត') }}</span>
                        </button>
                    </div>
                    <textarea x-ref="missionInput"
                              x-model="form.mission"
                              rows="3"
                              placeholder="ឧ. ចូលរួមវគ្គ “ការបណ្តុះបណ្តាលផ្អែកលើសមត្ថភាព (CBT)” នៅរាជធានីភ្នំពេញ។"
                              class="eadms-input w-full font-khmer leading-relaxed"></textarea>
                    <label class="inline-flex items-center gap-2 mt-2 text-xs text-slate-700 dark:text-slate-300 font-khmer cursor-pointer select-none">
                        <input type="checkbox" x-model="form.auto_bold_quotes" class="w-4 h-4 accent-teal-600 rounded">
                        <span>{{ __('ដិតអក្សរក្នុងសញ្ញា “...” ដោយស្វ័យប្រវត្តិ') }}</span>
                    </label>
                    <p class="text-xs text-slate-500 dark:text-slate-400 font-khmer mt-1.5 m-0">
                        {{ __('ប្រព័ន្ធនឹងភ្ជាប់ឃ្លានាំមុខដោយស្វ័យប្រវត្តិ៖ "មន្ត្រីរាជការ នៃវិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង ...ត្រូវបានចាត់តាំងដើម្បី"') }}
                    </p>
                </div>
            </x-card-container>

            {{-- 3. Smart Multi-Staff Picker --}}
            <x-card-container class="studio-left-card" :title="__('៣. បញ្ជីមន្ត្រី និងគ្រូបច្ចេកទេស')" accent="gold">
                <div class="flex flex-col gap-4">
                    {{-- Toolbar --}}
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-slate-600 dark:text-slate-300 font-khmer">
                            {{ __('ចំនួនដែលបានជ្រើសរើស៖') }}
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-teal-100 dark:bg-teal-900/50 text-teal-800 dark:text-teal-300 font-bold ml-1"
                                  x-text="toKhmerNum(staff.length) + ' នាក់'"></span>
                        </span>
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button"
                                    x-on:click="openPickerModal()"
                                    class="btn-primary text-xs py-2 px-3 inline-flex items-center gap-1.5 font-khmer cursor-pointer">
                                <i data-lucide="users" class="w-3.5 h-3.5"></i>
                                {{ __('ជ្រើសរើសពីបញ្ជីមន្ត្រី') }}
                            </button>
                            <button type="button"
                                    x-on:click="addManualRow()"
                                    class="btn-outline text-xs py-2 px-3 inline-flex items-center gap-1.5 font-khmer cursor-pointer">
                                <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                                {{ __('បន្ថែមដោយដៃ') }}
                            </button>
                        </div>
                    </div>

                    {{-- Staff Rows --}}
                    <div class="flex flex-col gap-2.5 max-h-[380px] overflow-y-auto pr-1">
                        <template x-if="staff.length === 0">
                            <div class="p-5 text-center rounded-xl border border-dashed border-slate-300 dark:border-slate-600 text-slate-500 dark:text-slate-400 text-xs font-khmer">
                                {{ __('មិនទាន់មានមន្ត្រីក្នុងបញ្ជីទេ។ សូមចុច "ជ្រើសរើសពីបញ្ជីមន្ត្រី" ឬ "បន្ថែមដោយដៃ"។') }}
                            </div>
                        </template>

                        <template x-for="(person, index) in staff" :key="person._uid">
                            <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 flex flex-col gap-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold text-teal-700 dark:text-teal-400 font-khmer"
                                          x-text="toKhmerNum(index + 1) + '. ' + (person.name || '{{ __('មន្ត្រីថ្មី') }}')"></span>
                                    <div class="flex items-center gap-1">
                                        <button type="button"
                                                x-on:click="moveRow(index, -1)"
                                                :disabled="index === 0"
                                                class="p-1 rounded border border-slate-200 dark:border-slate-600 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 disabled:opacity-40 cursor-pointer"
                                                title="{{ __('Move Up') }}">
                                            <i data-lucide="chevron-up" class="w-3.5 h-3.5"></i>
                                        </button>
                                        <button type="button"
                                                x-on:click="moveRow(index, 1)"
                                                :disabled="index === staff.length - 1"
                                                class="p-1 rounded border border-slate-200 dark:border-slate-600 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 disabled:opacity-40 cursor-pointer"
                                                title="{{ __('Move Down') }}">
                                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                        </button>
                                        <button type="button"
                                                x-on:click="removeRow(index)"
                                                class="p-1 rounded border border-red-200 dark:border-red-900/60 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/50 cursor-pointer"
                                                title="{{ __('Remove') }}">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="grid grid-cols-12 gap-2">
                                    <div class="col-span-4 sm:col-span-3">
                                        <select x-model="person.honorific" class="eadms-input w-full text-xs py-1.5 px-2 font-khmer">
                                            <option value="លោក">លោក</option>
                                            <option value="លោកស្រី">លោកស្រី</option>
                                            <option value="កញ្ញា">កញ្ញា</option>
                                            <option value="ឯកឧត្តម">ឯកឧត្តម</option>
                                            <option value="លោកជំទាវ">លោកជំទាវ</option>
                                            <option value="">—</option>
                                        </select>
                                    </div>
                                    <div class="col-span-8 sm:col-span-6">
                                        <input type="text"
                                               x-model="person.name"
                                               placeholder="{{ __('គោត្តនាម និងនាម') }}"
                                               class="eadms-input w-full text-xs py-1.5 px-2.5 font-khmer">
                                    </div>
                                    <div class="col-span-12 sm:col-span-3">
                                        <select x-model="person.gender" class="eadms-input w-full text-xs py-1.5 px-2 font-khmer">
                                            <option value="ប្រុស">ប្រុស</option>
                                            <option value="ស្រី">ស្រី</option>
                                        </select>
                                    </div>
                                    <div class="col-span-12 sm:col-span-6">
                                        <input type="text"
                                               x-model="person.position"
                                               placeholder="{{ __('តួនាទី (ឧ. គ្រូបច្ចេកទេស)') }}"
                                               class="eadms-input w-full text-xs py-1.5 px-2.5 font-khmer">
                                    </div>
                                    <div class="col-span-12 sm:col-span-6">
                                        <input type="text"
                                               x-model="person.department"
                                               placeholder="{{ __('ការិយាល័យ / ដេប៉ាតឺម៉ង់') }}"
                                               class="eadms-input w-full text-xs py-1.5 px-2.5 font-khmer">
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </x-card-container>

            {{-- 4. Travel & Optional Notes --}}
            <x-card-container class="studio-left-card" :title="__('៤. ព័ត៌មានធ្វើដំណើរ & បន្ថែម')" accent="green">
                <div class="flex flex-col gap-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">{{ __('កាលបរិច្ឆេទចេញដំណើរ') }}</label>
                            <div class="flex gap-1.5">
                                <input type="text" x-model="form.departure_date" placeholder="ថ្ងៃទី... ខែ... ឆ្នាំ២០២៦" class="eadms-input flex-1 text-xs font-khmer">
                                <input type="date" x-on:change="form.departure_date = toKhmerDate($event.target.value, false)" class="eadms-input w-10 px-1.5 text-xs cursor-pointer" title="{{ __('Pick Date') }}">
                            </div>
                        </div>
                        <div>
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">{{ __('កាលបរិច្ឆេទត្រឡប់មកវិញ') }}</label>
                            <div class="flex gap-1.5">
                                <input type="text" x-model="form.return_date" placeholder="ថ្ងៃទី... ខែ... ឆ្នាំ២០២៦" class="eadms-input flex-1 text-xs font-khmer">
                                <input type="date" x-on:change="form.return_date = toKhmerDate($event.target.value, false)" class="eadms-input w-10 px-1.5 text-xs cursor-pointer" title="{{ __('Pick Date') }}">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">{{ __('មធ្យោបាយធ្វើដំណើរ') }}</label>
                            <input type="text" x-model="form.transport" class="eadms-input w-full text-xs font-khmer">
                        </div>
                        <div>
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">{{ __('សម្លៀកបំពាក់') }} <span class="font-normal text-slate-400">({{ __('Optional') }})</span></label>
                            <input type="text" x-model="form.dress_code" placeholder="ឧ. សមរម្យ។" class="eadms-input w-full text-xs font-khmer">
                        </div>
                    </div>

                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">{{ __('បញ្ជាក់') }} <span class="font-normal text-slate-400">({{ __('Optional') }})</span></label>
                        <input type="text" x-model="form.remarks" placeholder="ឧ. ការចំណាយជាបន្ទុករបស់វិទ្យាស្ថាន។" class="eadms-input w-full text-xs font-khmer">
                    </div>
                </div>
            </x-card-container>

            {{-- 5. Date & Signatory --}}
            <x-card-container class="studio-left-card" :title="__('៥. កាលបរិច្ឆេទ និងហត្ថលេខា')" accent="teal">
                <div class="flex flex-col gap-3.5">
                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">{{ __('ថ្ងៃចន្ទគតិ') }}</label>
                        <input type="text" x-model="form.lunar_date" placeholder="ថ្ងៃអង្គារ ៧កើត ខែទុតិយាសាឍ ឆ្នាំមមី អដ្ឋស័ក ព.ស.២៥៧០" class="eadms-input w-full text-xs font-khmer">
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
        <div class="w-full xl:w-[55%] xl:sticky xl:top-20 flex flex-col gap-4">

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
            <form x-ref="exportForm" action="{{ route('document-templates.studio.introduction-letter.export-docx') }}" method="POST" class="hidden">
                @csrf
                <input type="hidden" name="letter_no" :value="form.letter_no">
                <input type="hidden" name="reference" :value="form.reference">
                <input type="hidden" name="mission" :value="form.mission">
                <input type="hidden" name="staff_json" :value="JSON.stringify(staff)">
                <input type="hidden" name="departure_date" :value="form.departure_date">
                <input type="hidden" name="return_date" :value="form.return_date">
                <input type="hidden" name="transport" :value="form.transport">
                <input type="hidden" name="remarks" :value="form.remarks">
                <input type="hidden" name="dress_code" :value="form.dress_code">
                <input type="hidden" name="lunar_date" :value="form.lunar_date">
                <input type="hidden" name="solar_date" :value="form.solar_date">
                <input type="hidden" name="signatory" :value="form.signatory">
                <input type="hidden" name="auto_bold_quotes" :value="form.auto_bold_quotes ? 1 : 0">
            </form>

            {{-- A4 Live Preview Shell (Always crisp white sheet) --}}
            <div class="studio-preview-shell bg-slate-200/80 dark:bg-slate-900/90 p-2 sm:p-5 rounded-2xl border border-slate-300 dark:border-slate-700 overflow-x-auto max-h-[82vh] overflow-y-auto flex flex-col gap-6">

                {{-- PAGE 1 --}}
                <div class="studio-a4-sheet shadow-xl mx-auto studio-font-siemreap">
                    {{-- National Motto + Genuine Tacteing Ornament --}}
                    <div class="text-center mb-3">
                        <div class="studio-font-muol text-[13.5px] leading-[1.6]">ព្រះរាជាណាចក្រកម្ពុជា</div>
                        <div class="studio-font-siemreap font-normal text-[13.5px] leading-[1.6]">ជាតិ សាសនា ព្រះមហាក្សត្រ</div>
                        <div class="flex justify-center mt-1 mb-1">
                            <img src="{{ asset('images/tacteing-3.svg') }}"
                                 alt=""
                                 style="width: 24mm; height: auto;"
                                 class="select-none pointer-events-none">
                        </div>
                    </div>

                    {{-- Ministry & Institute Left Header --}}
                    <div class="mb-4 text-left">
                        <div class="studio-font-muol text-[12.5px] leading-[1.6]">ក្រសួងការងារ និងបណ្តុះបណ្តាលវិជ្ជាជីវៈ</div>
                        <div class="studio-font-muol text-[12.5px] leading-[1.6]">វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង</div>
                        <div class="text-[13px] mt-1">
                            <span class="studio-font-muol text-[12.5px]">លេខ ៖</span>
                            <span class="studio-font-siemreap px-1" x-text="form.letter_no.trim() ? toKhmerNum(form.letter_no.trim()) : '.........................'"></span>
                            <span class="studio-font-muol text-[12.5px]">វ.ព.ភ.ត.ស.ស្វរ/ឧ.ទ.ន</span>
                        </div>
                    </div>

                    {{-- Document Title --}}
                    <div class="text-center studio-font-muol text-[14.5px] mb-4">លិខិតឧទ្ទេសនាម</div>

                    {{-- Reference (យោង ៖) --}}
                    <template x-if="form.reference.trim() !== ''">
                        <div class="flex items-start gap-2 mb-3">
                            <div class="shrink-0 w-[64px] whitespace-nowrap">
                                <span class="studio-font-muol underline">យោង</span>
                                <span class="font-bold"> ៖</span>
                            </div>
                            <div class="flex-1 min-w-0 break-words text-left" x-html="renderRichTextHtml(form.reference.trim(), form.auto_bold_quotes, true)"></div>
                        </div>
                    </template>

                    {{-- Mission Paragraph --}}
                    <p class="text-left mb-3 indent-9 break-words" x-html="renderMissionHtml()"></p>

                    {{-- Inline Staff List --}}
                    <template x-if="staff.length > 0">
                        <div class="pl-2 sm:pl-8 mb-2.5 flex flex-col gap-1 sm:gap-0.5">
                            <template x-for="(person, idx) in staff" :key="'pv-' + person._uid">
                                <div class="flex flex-col sm:flex-row sm:items-baseline gap-0.5 sm:gap-2">
                                    <div class="w-full sm:w-[185px] shrink-0 min-w-0 break-words">
                                        <span x-text="toKhmerNum(idx + 1) + '. ' + (splitStaffName(person).honorific ? splitStaffName(person).honorific + ' ' : '')"></span><span class="studio-font-muol text-[12.5px]" x-text="splitStaffName(person).name"></span>
                                    </div>
                                    <div class="hidden sm:block w-[18px] shrink-0"></div>
                                    <div class="studio-val-col flex-1 min-w-0 break-words pl-4 sm:pl-0" x-text="(person.position || '').trim() || (person.department || '').trim() || '—'"></div>
                                </div>
                            </template>
                        </div>
                    </template>

                    {{-- Travel Details --}}
                    <div class="pl-2 sm:pl-8 mb-2.5 flex flex-col gap-1 sm:gap-0.5">
                        <div class="flex flex-wrap sm:flex-nowrap items-baseline gap-x-2 gap-y-0.5">
                            <div class="w-[155px] sm:w-[185px] shrink-0">– កាលបរិច្ឆេទចេញដំណើរ</div>
                            <div class="w-[14px] sm:w-[18px] text-center shrink-0 font-bold">៖</div>
                            <div class="studio-val-col flex-1 min-w-[100px] break-words" x-text="form.departure_date.trim() || '...........................'"></div>
                        </div>
                        <div class="flex flex-wrap sm:flex-nowrap items-baseline gap-x-2 gap-y-0.5">
                            <div class="w-[155px] sm:w-[185px] shrink-0">– កាលបរិច្ឆេទត្រឡប់មកវិញ</div>
                            <div class="w-[14px] sm:w-[18px] text-center shrink-0 font-bold">៖</div>
                            <div class="studio-val-col flex-1 min-w-[100px] break-words" x-text="form.return_date.trim() || '...........................'"></div>
                        </div>
                        <div class="flex flex-wrap sm:flex-nowrap items-baseline gap-x-2 gap-y-0.5">
                            <div class="w-[155px] sm:w-[185px] shrink-0">– មធ្យោបាយធ្វើដំណើរ</div>
                            <div class="w-[14px] sm:w-[18px] text-center shrink-0 font-bold">៖</div>
                            <div class="studio-val-col flex-1 min-w-[100px] break-words" x-text="form.transport.trim() || 'រថយន្ត។'"></div>
                        </div>
                    </div>

                    {{-- Closing Sentence --}}
                    <p class="text-left mb-2.5 indent-6 sm:indent-9 break-words">
                        សំណូមពរដល់អាជ្ញាធរមានសមត្ថកិច្ចគ្រប់លំដាប់ថ្នាក់មេត្តាជួយសម្រួលបេសកកម្មនេះឱ្យទទួលបានជោគជ័យ។
                    </p>

                    {{-- Optional Notes (Flush Left, Entire Line Bold) --}}
                    <template x-if="form.remarks.trim() !== '' || form.dress_code.trim() !== ''">
                        <div class="mb-4 flex flex-col gap-0.5 font-bold">
                            <template x-if="form.remarks.trim() !== ''">
                                <div class="flex items-baseline gap-2">
                                    <div class="w-[95px] sm:w-[115px] shrink-0">បញ្ជាក់</div>
                                    <div class="w-[14px] sm:w-[18px] text-center shrink-0 font-bold">៖</div>
                                    <div class="flex-1 min-w-0 break-words" x-text="form.remarks.trim()"></div>
                                </div>
                            </template>
                            <template x-if="form.dress_code.trim() !== ''">
                                <div class="flex items-baseline gap-2">
                                    <div class="w-[95px] sm:w-[115px] shrink-0">សម្លៀកបំពាក់</div>
                                    <div class="w-[14px] sm:w-[18px] text-center shrink-0 font-bold">៖</div>
                                    <div class="flex-1 min-w-0 break-words" x-text="form.dress_code.trim()"></div>
                                </div>
                            </template>
                        </div>
                    </template>

                    {{-- Bottom-Right Date & Signatory --}}
                    <div class="flex justify-end mt-6">
                        <div class="w-full sm:w-[64%] text-center">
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
         class="studio-no-print fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4"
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

            <div class="px-5 py-3.5 border-t border-slate-200 dark:border-slate-700 flex items-center justify-between bg-slate-50 dark:bg-slate-800/70">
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
         class="studio-no-print fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4"
         x-on:keydown.escape.window="saveModalOpen = false">
        <form action="{{ route('document-templates.studio.introduction-letter.save-to-eadms') }}"
              method="POST"
              x-on:click.away="saveModalOpen = false"
              class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden">
            @csrf
            <input type="hidden" name="letter_no" :value="form.letter_no">
            <input type="hidden" name="reference" :value="form.reference">
            <input type="hidden" name="mission" :value="form.mission">
            <input type="hidden" name="staff_json" :value="JSON.stringify(staff)">
            <input type="hidden" name="departure_date" :value="form.departure_date">
            <input type="hidden" name="return_date" :value="form.return_date">
            <input type="hidden" name="transport" :value="form.transport">
            <input type="hidden" name="remarks" :value="form.remarks">
            <input type="hidden" name="dress_code" :value="form.dress_code">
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
                    <input type="text" name="document_no" x-model="saveMeta.document_no" placeholder="ឧ. UDN-2026-001" class="eadms-input w-full text-xs">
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

            <div class="px-5 py-3.5 border-t border-slate-200 dark:border-slate-700 flex items-center justify-end gap-2 bg-slate-50 dark:bg-slate-800/70">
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
function introLetterStudio() {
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
            letter_no: '',
            reference: 'លិខិតលេខ .......... ចុះថ្ងៃទី... ខែ... ឆ្នាំ២០២៦ របស់នាយកដ្ឋានបណ្តុះបណ្តាលវិជ្ជាជីវៈ។',
            mission: 'ចូលរួមវគ្គ “ការបណ្តុះបណ្តាលផ្អែកលើសមត្ថភាព (CBT)” នៅរាជធានីភ្នំពេញ។',
            auto_bold_quotes: true,
            departure_date: @json($todayTravel),
            return_date: @json($todayTravel),
            transport: 'រថយន្ត។',
            remarks: '',
            dress_code: '',
            lunar_date: 'ថ្ងៃអង្គារ ៧កើត ខែទុតិយាសាឍ ឆ្នាំមមី អដ្ឋស័ក ព.ស.២៥៧០',
            solar_date: @json($todaySolar),
            signatory: 'នាយកវិទ្យាស្ថាន',
        },

        staff: [
            {
                _uid: 1001,
                user_id: null,
                honorific: 'លោក',
                name: 'សុខ សំណាង',
                gender: 'ប្រុស',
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

        formatPersonName(person) {
            const parts = this.splitStaffName(person);
            return [parts.honorific, parts.name].filter(Boolean).join(' ');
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
                ? /(\*\*.*?\*\*|“[^”]+”|"[^"]+")/gs
                : /(\*\*.*?\*\*)/gs;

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
                    html += '<strong>' + this.escapeHtml(token) + '</strong>';
                }
                lastIndex = regex.lastIndex;
            }

            if (lastIndex < raw.length) {
                html += this.escapeHtml(raw.slice(lastIndex));
            }

            return preserveLineBreaks ? html.replace(/\r?\n/g, '<br>') : html;
        },

        renderMissionHtml() {
            const lead = 'មន្ត្រីរាជការ នៃវិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង ដែលមាននាមដូចខាងក្រោមត្រូវបានចាត់តាំងដើម្បី';
            const body = (this.form.mission || '').trim();
            if (!body) {
                return this.escapeHtml(lead + 'ចុះបំពេញបេសកកម្ម។');
            }
            const spacer = (body.startsWith('“') || body.startsWith('"') || body.startsWith('**')) ? ' ' : '';
            return this.escapeHtml(lead + spacer) + this.renderRichTextHtml(body, this.form.auto_bold_quotes, false);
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
            this.staff.push({
                _uid: Date.now() + this.uidSeq,
                user_id: null,
                honorific: 'លោក',
                name: '',
                gender: 'ប្រុស',
                position: '',
                department: '',
            });
            this.refreshIcons();
        },

        moveRow(index, delta) {
            const target = index + delta;
            if (target < 0 || target >= this.staff.length) return;
            const item = this.staff.splice(index, 1)[0];
            this.staff.splice(target, 0, item);
            this.refreshIcons();
        },

        removeRow(index) {
            this.staff.splice(index, 1);
            this.refreshIcons();
        },

        openPickerModal() {
            this.pickerSelectedIds = this.staff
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
                this.staff.map(s => s.user_id).filter(id => id !== null).map(id => Number(id))
            );
            this.pickerSelectedIds.forEach(rawId => {
                const id = Number(rawId);
                if (existingIds.has(id)) return;
                const found = this.directory.find(u => Number(u.user_id) === id);
                if (!found) return;
                this.uidSeq++;
                this.staff.push({
                    _uid: Date.now() + this.uidSeq,
                    user_id: found.user_id,
                    honorific: found.honorific || 'លោក',
                    name: found.name,
                    gender: found.gender || 'ប្រុស',
                    position: found.position || '',
                    department: found.department || '',
                });
            });
            this.pickerOpen = false;
            this.refreshIcons();
        },

        validateBeforeSubmit() {
            const validStaff = this.staff.filter(s => (s.name || '').trim() !== '');
            if (!(this.form.mission || '').trim()) {
                alert(@json(__('សូមបញ្ចូលខ្លឹមសារកម្មវិធី / បេសកកម្មជាមុនសិន។')));
                return false;
            }
            if (validStaff.length === 0) {
                alert(@json(__('សូមជ្រើសរើស ឬបញ្ចូលឈ្មោះមន្ត្រីយ៉ាងហោចណាស់ ១ នាក់។')));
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
            const missionSnippet = (this.form.mission || '').trim().slice(0, 100);
            this.saveMeta.doc_title = 'លិខិតឧទ្ទេសនាម — ' + missionSnippet;
            this.saveMeta.document_no = (this.form.letter_no || '').trim();
            this.saveModalOpen = true;
            this.refreshIcons();
        },
    };
}
</script>
@endsection
