@extends('layouts.admin')

@section('title', __('Document Studio') . ' — ' . __('លិខិតគោរពជូន (សំណើចាត់តាំងមន្ត្រី)'))
@section('page-title', __('Document Studio'))
@section('breadcrumb', 'EADMS / ' . __('Document Templates') . ' / ' . __('លិខិតគោរពជូន'))

@section('content')
@include('templates.studio.partials.studio-styles')

<div x-data="officialRequestLetterStudio()" class="flex flex-col gap-5">

    <div class="studio-no-print">
        <x-page-header
            :title="__('ស្ទូឌីយ៉ូបង្កើតឯកសារ — លិខិតគោរពជូន (សំណើចាត់តាំងមន្ត្រី)')"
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

    <div class="flex flex-col xl:flex-row gap-6 items-start">

        {{-- LEFT PANEL: FORM EDITOR --}}
        <div class="studio-no-print w-full xl:w-[45%] flex flex-col gap-5 min-w-0">

            {{-- 1. Header & Recipient --}}
            <x-card-container class="studio-left-card" :title="__('១. ក្បាលលិខិត លេខ និងអ្នកទទួល')" accent="teal">
                <div class="flex flex-col gap-4">
                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 dark:text-slate-300 font-khmer cursor-pointer select-none">
                        <input type="checkbox" x-model="form.show_ministry" class="w-4 h-4 accent-teal-600 rounded">
                        <span>{{ __('បង្ហាញឈ្មោះក្រសួង (មិនបង្ហាញ Logo វិទ្យាស្ថាន — លំនាំដើម)') }}</span>
                    </label>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                                {{ __('លេខលិខិត') }}
                                <span class="font-normal text-slate-500">({{ __('ទទេ = ចុចៗ') }})</span>
                            </label>
                            <input type="text" x-model="form.letter_no" placeholder="....................... ឬ ០១២/២៥" class="eadms-input w-full text-sm font-khmer">
                        </div>
                        <div>
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                                {{ __('កូដសម្គាល់') }}
                            </label>
                            <input type="text" x-model="form.letter_code" placeholder="វ.ព.ភ.ត.ស.ស្វ.រ/ឧ.ទ.ន" class="eadms-input w-full text-sm font-khmer">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                                {{ __('ពាក្យគោរព') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text" x-model="form.salutation" placeholder="សូមគោរពជូន" class="eadms-input w-full text-sm font-khmer">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                                {{ __('គោរពជូន / អ្នកទទួល') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text" x-model="form.recipient" placeholder="ឯកឧត្តមរដ្ឋមន្ត្រីក្រសួងការងារ និងបណ្តុះបណ្តាលវិជ្ជាជីវៈ" class="eadms-input w-full text-sm font-khmer">
                        </div>
                    </div>
                </div>
            </x-card-container>

            {{-- 2. Routing (តាមរយៈ), Subject (កម្មវត្ថុ), References (យោង) & Opening Paragraph --}}
            <x-card-container class="studio-left-card" :title="__('២. តាមរយៈ កម្មវត្ថុ យោង និងខ្លឹមសារដើម')" accent="blue">
                <div class="flex flex-col gap-4">
                    {{-- តាមរយៈ --}}
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 font-khmer m-0">{{ __('តាមរយៈ (ច្រើនបន្ទាត់បាន)') }}</label>
                            <button type="button" x-on:click="viaLines.push('')" class="btn-outline text-xs py-1 px-2.5 inline-flex items-center gap-1 font-khmer cursor-pointer">
                                <i data-lucide="plus" class="w-3.5 h-3.5"></i>{{ __('បន្ថែមតាមរយៈ') }}
                            </button>
                        </div>
                        <div class="flex flex-col gap-2">
                            <template x-for="(viaItem, vIdx) in viaLines" :key="'via-' + vIdx">
                                <div class="flex items-center gap-2">
                                    <input type="text" x-model="viaLines[vIdx]" class="eadms-input flex-1 text-xs font-khmer" placeholder="- លោកប្រធាន...">
                                    <button type="button" x-on:click="viaLines.splice(vIdx, 1)" class="p-2 text-red-500 hover:bg-red-50 dark:hover:bg-red-950/30 rounded-lg cursor-pointer">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- កម្មវត្ថុ --}}
                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                            {{ __('កម្មវត្ថុ') }} <span class="text-red-500">*</span>
                        </label>
                        <textarea x-model="form.subject" rows="2" class="eadms-input w-full text-sm font-khmer leading-relaxed"></textarea>
                    </div>

                    {{-- យោង --}}
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 font-khmer m-0">{{ __('យោង') }}</label>
                            <button type="button" x-on:click="references.push('')" class="btn-outline text-xs py-1 px-2.5 inline-flex items-center gap-1 font-khmer cursor-pointer">
                                <i data-lucide="plus" class="w-3.5 h-3.5"></i>{{ __('បន្ថែមយោង') }}
                            </button>
                        </div>
                        <div class="flex flex-col gap-2">
                            <template x-for="(refItem, rIdx) in references" :key="'ref-' + rIdx">
                                <div class="flex items-center gap-2">
                                    <input type="text" x-model="references[rIdx]" class="eadms-input flex-1 text-xs font-khmer">
                                    <button type="button" x-on:click="references.splice(rIdx, 1)" class="p-2 text-red-500 hover:bg-red-50 dark:hover:bg-red-950/30 rounded-lg cursor-pointer">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Opening Paragraph --}}
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 font-khmer m-0">
                                {{ __('កថាខណ្ឌបើក (ចូលបន្ទាត់ 2.5cm)') }} <span class="text-red-500">*</span>
                            </label>
                            <div class="flex items-center gap-1.5">
                                <button type="button" x-on:click="toggleMuol('opening_paragraph', $refs.openingInput)"
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded border border-teal-300 dark:border-teal-700 bg-teal-50 dark:bg-teal-900/40 text-xs font-bold text-teal-800 dark:text-teal-200 cursor-pointer">
                                    <span class="font-serif">M</span><span class="font-khmer font-medium">{{ __('តួនាទី') }}</span>
                                </button>
                                <button type="button" x-on:click="toggleBold('opening_paragraph', $refs.openingInput)"
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded border border-slate-300 dark:border-slate-600 bg-slate-100 dark:bg-slate-700 text-xs font-bold text-slate-800 dark:text-slate-100 cursor-pointer">
                                    B
                                </button>
                            </div>
                        </div>
                        <textarea x-ref="openingInput" x-model="form.opening_paragraph" rows="4" class="eadms-input w-full text-sm font-khmer leading-relaxed"></textarea>
                    </div>
                </div>
            </x-card-container>

            {{-- 3. Dynamic 2-Tier Staff Table Editor --}}
            <x-card-container class="studio-left-card" :title="__('៣. តារាងបញ្ជីមន្ត្រីស្នើចាត់តាំង (២ជាន់)')" accent="gold">
                <div class="flex flex-col gap-3.5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-slate-600 dark:text-slate-300 font-khmer">
                            {{ __('ចំនួន៖') }}
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-teal-100 dark:bg-teal-900/50 text-teal-800 dark:text-teal-300 font-bold ml-1"
                                  x-text="toKhmerNum(staff.length) + ' នាក់'"></span>
                        </span>
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button" x-on:click="openPickerModal()" class="btn-primary text-xs py-2 px-3 inline-flex items-center gap-1.5 font-khmer cursor-pointer">
                                <i data-lucide="users" class="w-3.5 h-3.5"></i>{{ __('ជ្រើសរើសពីបញ្ជីមន្ត្រី') }}
                            </button>
                            <button type="button" x-on:click="addManualRow()" class="btn-outline text-xs py-2 px-3 inline-flex items-center gap-1.5 font-khmer cursor-pointer">
                                <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>{{ __('បន្ថែមដោយដៃ') }}
                            </button>
                        </div>
                    </div>

                    <div class="flex flex-col gap-2.5 max-h-[420px] overflow-y-auto pr-1">
                        <template x-if="staff.length === 0">
                            <div class="p-4 text-center rounded-xl border border-dashed border-slate-300 dark:border-slate-600 text-slate-500 text-xs font-khmer">
                                {{ __('មិនទាន់មានមន្ត្រីក្នុងតារាងទេ។') }}
                            </div>
                        </template>
                        <template x-for="(person, index) in staff" :key="person._uid">
                            <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 flex flex-col gap-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold text-teal-700 dark:text-teal-400 font-khmer" x-text="'ល.រ ' + toKhmerNum(index + 1)"></span>
                                    <div class="flex items-center gap-1">
                                        <button type="button" x-on:click="moveRow(index, -1)" :disabled="index === 0" class="p-1 text-slate-500 hover:text-slate-800 disabled:opacity-30 cursor-pointer"><i data-lucide="arrow-up" class="w-3.5 h-3.5"></i></button>
                                        <button type="button" x-on:click="moveRow(index, 1)" :disabled="index === staff.length - 1" class="p-1 text-slate-500 hover:text-slate-800 disabled:opacity-30 cursor-pointer"><i data-lucide="arrow-down" class="w-3.5 h-3.5"></i></button>
                                        <button type="button" x-on:click="removeRow(index)" class="p-1 text-red-500 hover:text-red-700 cursor-pointer"><i data-lucide="trash-2" class="w-3.5 h-3.5"></i></button>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-2">
                                    <input type="text" x-model="person.name_km" placeholder="នាម និងគោត្តនាម (អក្សរខ្មែរ)" class="eadms-input sm:col-span-5 text-xs font-khmer">
                                    <input type="text" x-model="person.name_latin" placeholder="Latin Name (e.g. CHORK RATANA)" class="eadms-input sm:col-span-5 text-xs">
                                    <select x-model="person.gender" class="eadms-input sm:col-span-2 text-xs font-khmer">
                                        <option value="ប្រុស">ប្រុស</option>
                                        <option value="ស្រី">ស្រី</option>
                                    </select>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                    <input type="text" x-model="person.position" placeholder="តួនាទី" class="eadms-input text-xs font-khmer">
                                    <input type="text" x-model="person.phone" placeholder="លេខទូរស័ព្ទ" class="eadms-input text-xs">
                                    <input type="email" x-model="person.email" placeholder="អ៊ីម៉ែល" class="eadms-input text-xs">
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </x-card-container>

            {{-- 4. Travel Dates, Request & Courtesy Closing --}}
            <x-card-container class="studio-left-card" :title="__('៤. កាលបរិច្ឆេទធ្វើដំណើរ សំណើ និងការគួរសម')" accent="teal">
                <div class="flex flex-col gap-3.5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                                {{ __('កាលបរិច្ឆេទចេញដំណើរ') }}
                            </label>
                            <input type="text" x-model="form.departure_date" placeholder="ថ្ងៃទី១៥ ខែវិច្ឆិកា ឆ្នាំ២០២៥" class="eadms-input w-full text-xs font-khmer">
                        </div>
                        <div>
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                                {{ __('កាលបរិច្ឆេទត្រឡប់មកវិញ') }}
                            </label>
                            <input type="text" x-model="form.return_date" placeholder="ថ្ងៃទី៣០ ខែវិច្ឆិកា ឆ្នាំ២០២៥" class="eadms-input w-full text-xs font-khmer">
                        </div>
                    </div>

                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 font-khmer m-0">
                                {{ __('កថាខណ្ឌសំណើ (អាស្រ័យដូចបានគោរពជម្រាបជូន...)') }}
                            </label>
                            <button type="button" x-on:click="toggleMuol('request_paragraph', $refs.reqParaInput)"
                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded border border-teal-300 dark:border-teal-700 bg-teal-50 dark:bg-teal-900/40 text-xs font-bold text-teal-800 dark:text-teal-200 cursor-pointer">
                                <span class="font-serif">M</span><span class="font-khmer font-medium">{{ __('តួនាទី') }}</span>
                            </button>
                        </div>
                        <textarea x-ref="reqParaInput" x-model="form.request_paragraph" rows="2" class="eadms-input w-full text-sm font-khmer leading-relaxed"></textarea>
                    </div>

                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 font-khmer m-0">
                                {{ __('កថាខណ្ឌគួរសម (សូមឯកឧត្តមរដ្ឋមន្ត្រី...)') }}
                            </label>
                            <button type="button" x-on:click="toggleMuol('courtesy_closing', $refs.courtesyInput)"
                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded border border-teal-300 dark:border-teal-700 bg-teal-50 dark:bg-teal-900/40 text-xs font-bold text-teal-800 dark:text-teal-200 cursor-pointer">
                                <span class="font-serif">M</span><span class="font-khmer font-medium">{{ __('តួនាទី') }}</span>
                            </button>
                        </div>
                        <textarea x-ref="courtesyInput" x-model="form.courtesy_closing" rows="2" class="eadms-input w-full text-sm font-khmer leading-relaxed"></textarea>
                    </div>

                    <label class="inline-flex items-center gap-2 text-xs text-slate-700 dark:text-slate-300 font-khmer cursor-pointer select-none">
                        <input type="checkbox" x-model="form.auto_bold_quotes" class="w-4 h-4 accent-teal-600 rounded">
                        <span>{{ __('ដិតអក្សរក្នុងសញ្ញា “...” ដោយស្វ័យប្រវត្តិ') }}</span>
                    </label>
                </div>
            </x-card-container>

            @include('templates.studio.partials.copy-signatory-card', ['cardNumber' => '៥', 'accent' => 'blue'])
        </div>

        {{-- RIGHT PANEL: LIVE A4 PREVIEW --}}
        <div class="w-full xl:w-[55%] flex flex-col gap-3 min-w-0">
            @include('templates.studio.partials.studio-action-bar')

            <form x-ref="exportForm" action="{{ route('document-templates.studio.official-request-letter.export-docx') }}" method="POST" class="hidden">
                @csrf
                <input type="hidden" name="show_ministry" :value="form.show_ministry ? 1 : 0">
                <input type="hidden" name="letter_no" :value="form.letter_no">
                <input type="hidden" name="letter_code" :value="form.letter_code">
                <input type="hidden" name="salutation" :value="form.salutation">
                <input type="hidden" name="recipient" :value="form.recipient">
                <input type="hidden" name="via_json" :value="JSON.stringify(viaLines)">
                <input type="hidden" name="subject" :value="form.subject">
                <input type="hidden" name="references_json" :value="JSON.stringify(references)">
                <input type="hidden" name="opening_paragraph" :value="form.opening_paragraph">
                <input type="hidden" name="staff_json" :value="JSON.stringify(staff)">
                <input type="hidden" name="departure_date" :value="form.departure_date">
                <input type="hidden" name="return_date" :value="form.return_date">
                <input type="hidden" name="request_paragraph" :value="form.request_paragraph">
                <input type="hidden" name="courtesy_closing" :value="form.courtesy_closing">
                <input type="hidden" name="lunar_date" :value="form.lunar_date">
                <input type="hidden" name="solar_date" :value="form.solar_date">
                <input type="hidden" name="signatory" :value="form.signatory">
                <input type="hidden" name="include_copy_to" :value="form.include_copy_to ? 1 : 0">
                <input type="hidden" name="copy_to_text" :value="form.copy_to_text">
                <input type="hidden" name="auto_bold_quotes" :value="form.auto_bold_quotes ? 1 : 0">
            </form>

            <div class="studio-preview-shell bg-slate-200/80 dark:bg-slate-900/90 p-2 sm:p-5 rounded-2xl border border-slate-300 dark:border-slate-700 overflow-x-auto max-h-[82vh] overflow-y-auto">
                <div class="studio-a4-sheet shadow-xl mx-auto studio-font-siemreap">
                    {{-- 1. Top-Center National Motto + Tacteing Ornament --}}
                    <div class="text-center mb-2">
                        <div class="studio-font-muol" style="font-size: 13pt; line-height: 1.45;">ព្រះរាជាណាចក្រកម្ពុជា</div>
                        <div class="studio-font-siemreap font-normal" style="font-size: 13pt; line-height: 1.4;">ជាតិ សាសនា ព្រះមហាក្សត្រ</div>
                        <div class="flex justify-center mt-0.5 mb-1">
                            <img src="{{ asset('images/tacteing-3.svg') }}"
                                 alt=""
                                 style="width: 22mm; height: auto;"
                                 class="select-none pointer-events-none">
                        </div>
                    </div>

                    {{-- 2. Conditional Header: Ministry + Institute (No Logo) vs Institute + Logo (3x2.9cm) --}}
                    <div class="mb-3 text-left flex flex-col items-start">
                        <template x-if="!form.show_ministry">
                            <div class="flex flex-col items-start">
                                <img src="{{ asset('images/logo.png') }}"
                                     alt="RPITSSVR Logo"
                                     style="width: 2.9cm; height: 3cm;"
                                     class="object-contain mb-1.5 select-none pointer-events-none">
                                <div class="studio-font-muol text-left sm:whitespace-nowrap" style="font-size: 12pt; line-height: 1.35;">
                                    វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង
                                </div>
                            </div>
                        </template>

                        <template x-if="form.show_ministry">
                            <div class="flex flex-col items-start">
                                <div class="studio-font-muol text-left sm:whitespace-nowrap" style="font-size: 12pt; line-height: 1.35;">
                                    ក្រសួងការងារ និងបណ្តុះបណ្តាលវិជ្ជាជីវៈ
                                </div>
                                <div class="studio-font-muol text-left sm:whitespace-nowrap" style="font-size: 12pt; line-height: 1.35;">
                                    វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង
                                </div>
                            </div>
                        </template>

                        <div class="text-left mt-0.5" style="font-size: 12pt; line-height: 1.35;">
                            <span class="studio-font-muol">លេខ ៖ </span>
                            <span class="studio-font-siemreap" x-text="form.letter_no.trim() ? toKhmerNum(form.letter_no.trim()) : '.......................'"></span>
                            <span class="studio-font-siemreap" x-text="' ' + (form.letter_code.trim() || 'វ.ព.ភ.ត.ស.ស្វ.រ/ឧ.ទ.ន')"></span>
                        </div>
                    </div>

                    {{-- 3. Salutation & Recipient --}}
                    <div class="text-center studio-font-muol mb-3" style="font-size: 12pt; line-height: 1.45;">
                        <div x-text="form.salutation || 'សូមគោរពជូន'"></div>
                        <div x-text="form.recipient"></div>
                    </div>

                    {{-- 4. Aligned តាមរយៈ ៖, កម្មវត្ថុ ៖, យោង ៖ (label 0cm, colon 2.0cm, content 2.5cm) --}}
                    <template x-if="cleanViaLines().length > 0">
                        <div class="flex items-baseline mb-1.5" style="font-size: 12pt; line-height: 1.45;">
                            <div class="w-[76px] sm:w-[2cm] shrink-0 studio-font-muol">តាមរយៈ</div>
                            <div class="w-[16px] sm:w-[0.5cm] shrink-0 text-left studio-font-muol">៖</div>
                            <div class="flex-1 min-w-0 break-words flex flex-col gap-0.5">
                                <template x-for="(vLine, vIdx) in cleanViaLines()" :key="'pv-via-' + vIdx">
                                    <div x-html="renderRich(cleanViaLines().length === 1 || vLine.startsWith('-') || vLine.startsWith('–') ? vLine : '- ' + vLine)"></div>
                                </template>
                            </div>
                        </div>
                    </template>

                    <div class="flex items-baseline mb-1.5" style="font-size: 12pt; line-height: 1.45;">
                        <div class="w-[76px] sm:w-[2cm] shrink-0 studio-font-muol">កម្មវត្ថុ</div>
                        <div class="w-[16px] sm:w-[0.5cm] shrink-0 text-left studio-font-muol">៖</div>
                        <div class="flex-1 min-w-0 break-words" x-html="renderRich(form.subject)"></div>
                    </div>

                    <template x-if="cleanReferences().length > 0">
                        <div class="flex items-baseline mb-2.5" style="font-size: 12pt; line-height: 1.45;">
                            <div class="w-[76px] sm:w-[2cm] shrink-0 studio-font-muol">យោង</div>
                            <div class="w-[16px] sm:w-[0.5cm] shrink-0 text-left studio-font-muol">៖</div>
                            <div class="flex-1 min-w-0 break-words flex flex-col gap-0.5">
                                <template x-for="(refLine, rIdx) in cleanReferences()" :key="'pv-ref-' + rIdx">
                                    <div x-html="renderRich(cleanReferences().length === 1 || refLine.startsWith('-') || refLine.startsWith('–') ? refLine : '- ' + refLine)"></div>
                                </template>
                            </div>
                        </div>
                    </template>

                    {{-- 5. Opening Body Paragraph (2.5cm indent, Align Left, Before/After 0) --}}
                    <p x-show="(form.opening_paragraph || '').trim() !== ''"
                       class="studio-indent-first text-left m-0 break-words mb-2.5"
                       style="text-align: left; font-size: 12pt; line-height: 1.55;"
                       x-html="renderRich(form.opening_paragraph)"></p>

                    {{-- 6. Dynamic 2-Tier Staff Table --}}
                    <template x-if="validStaff().length > 0">
                        <div class="mb-2.5 overflow-x-auto">
                            <table class="w-full border-collapse border border-black" style="font-size: 10.5pt; line-height: 1.35;">
                                <thead>
                                    <tr>
                                        <th rowspan="2" class="border border-black px-1 py-1 text-center studio-font-muol align-middle w-[7%]">ល.រ</th>
                                        <th colspan="2" class="border border-black px-1.5 py-1 text-center studio-font-muol align-middle">នាម និងគោត្តនាម</th>
                                        <th rowspan="2" class="border border-black px-1 py-1 text-center studio-font-muol align-middle w-[8%]">ភេទ</th>
                                        <th rowspan="2" class="border border-black px-1.5 py-1 text-center studio-font-muol align-middle w-[18%]">តួនាទី</th>
                                        <th rowspan="2" class="border border-black px-1.5 py-1 text-center studio-font-muol align-middle w-[15%]">លេខទូរស័ព្ទ</th>
                                        <th rowspan="2" class="border border-black px-1.5 py-1 text-center studio-font-muol align-middle w-[20%]">អ៊ីម៉ែល</th>
                                    </tr>
                                    <tr>
                                        <th class="border border-black px-1.5 py-1 text-center studio-font-muol align-middle w-[16%]">អក្សរខ្មែរ</th>
                                        <th class="border border-black px-1.5 py-1 text-center studio-font-muol align-middle w-[16%]">ឡាតាំង</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(p, idx) in validStaff()" :key="'pv-st-' + p._uid">
                                        <tr>
                                            <td class="border border-black px-1 py-1 text-center align-middle" x-text="toKhmerNum(idx + 1)"></td>
                                            <td class="border border-black px-1.5 py-1 text-left align-middle" x-text="p.name_km"></td>
                                            <td class="border border-black px-1.5 py-1 text-left align-middle studio-font-times" x-text="p.name_latin"></td>
                                            <td class="border border-black px-1 py-1 text-center align-middle" x-text="p.gender"></td>
                                            <td class="border border-black px-1.5 py-1 text-left align-middle" x-text="p.position"></td>
                                            <td class="border border-black px-1.5 py-1 text-center align-middle studio-font-times" x-text="p.phone"></td>
                                            <td class="border border-black px-1.5 py-1 text-left align-middle studio-font-times break-all" x-text="p.email"></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </template>

                    {{-- 7. Travel Dates (Indented 2.5cm) --}}
                    <div x-show="(form.departure_date || '').trim() !== '' || (form.return_date || '').trim() !== ''"
                         class="pl-6 sm:pl-[2.5cm] flex flex-col gap-0.5 mb-2"
                         style="font-size: 12pt; line-height: 1.45;">
                        <div x-show="(form.departure_date || '').trim() !== ''"
                             x-html="renderRich('- កាលបរិច្ឆេទចេញដំណើរ ៖ ' + form.departure_date.trim())"></div>
                        <div x-show="(form.return_date || '').trim() !== ''"
                             x-html="renderRich('- កាលបរិច្ឆេទត្រឡប់មកវិញ ៖ ' + form.return_date.trim())"></div>
                    </div>

                    {{-- 8. Request & Courtesy Closing Paragraphs (2.5cm indent, Align Left, Before/After 0) --}}
                    <p x-show="(form.request_paragraph || '').trim() !== ''"
                       class="studio-indent-first text-left m-0 break-words"
                       style="text-align: left; font-size: 12pt; line-height: 1.55;"
                       x-html="renderRich(form.request_paragraph)"></p>
                    <p x-show="(form.courtesy_closing || '').trim() !== ''"
                       class="studio-indent-first text-left m-0 break-words"
                       style="text-align: left; font-size: 12pt; line-height: 1.55;"
                       x-html="renderRich(form.courtesy_closing)"></p>

                    @include('templates.studio.partials.a4-footer', ['copyHeading' => 'ចម្លងជូនៈ'])
                </div>
            </div>
        </div>
    </div>

    @include('templates.studio.partials.staff-picker-modal')

    @include('templates.studio.partials.save-eadms-modal', [
        'actionUrl' => route('document-templates.studio.official-request-letter.save-to-eadms'),
        'hiddenFields' => [
            'show_ministry'     => 'form.show_ministry ? 1 : 0',
            'letter_no'         => 'form.letter_no',
            'letter_code'       => 'form.letter_code',
            'salutation'        => 'form.salutation',
            'recipient'         => 'form.recipient',
            'via_json'          => 'JSON.stringify(viaLines)',
            'subject'           => 'form.subject',
            'references_json'   => 'JSON.stringify(references)',
            'opening_paragraph' => 'form.opening_paragraph',
            'staff_json'        => 'JSON.stringify(staff)',
            'departure_date'    => 'form.departure_date',
            'return_date'       => 'form.return_date',
            'request_paragraph' => 'form.request_paragraph',
            'courtesy_closing'  => 'form.courtesy_closing',
            'lunar_date'        => 'form.lunar_date',
            'solar_date'        => 'form.solar_date',
            'signatory'         => 'form.signatory',
            'include_copy_to'   => 'form.include_copy_to ? 1 : 0',
            'copy_to_text'      => 'form.copy_to_text',
            'auto_bold_quotes'  => 'form.auto_bold_quotes ? 1 : 0',
        ],
    ])
</div>

@include('templates.studio.partials.studio-js-helpers')
<script>
function officialRequestLetterStudio() {
    const utils = window.eadmsStudioUtils;
    const directory = @json($staffDirectory);
    const pickerMixin = utils.createPickerMethods(directory, 'staff', {});
    pickerMixin.uidCounter = 10;

    return {
        ...pickerMixin,
        staff: [
            {
                _uid: 1,
                name_km: 'យ៉ាន់ រត្ថា',
                name_latin: 'CHORK RATANA',
                gender: 'ប្រុស',
                position: 'ប្រធានដេប៉ាតឺម៉ង់',
                phone: '012 345 678',
                email: 'ratana@rpitssr.edu.kh',
            },
            {
                _uid: 2,
                name_km: 'ចក់ រតនា',
                name_latin: '',
                gender: 'ប្រុស',
                position: 'អនុប្រធានដេប៉ាតឺម៉ង់',
                phone: '',
                email: '',
            },
        ],
        viaLines: [
            '- លោកប្រធាននាយកដ្ឋានគ្រប់គ្រងគ្រឹះស្ថានសិក្សា។',
            '- ឯកឧត្តមបណ្ឌិតប្រតិភូរដ្ឋាភិបាលទទួលបន្ទុកជាអគ្គនាយក អ.ប.វ។',
        ],
        references: [
            'លិខិតលេខ ... ចុះថ្ងៃទី... ខែ... ឆ្នាំ២០២៥ របស់ក្រសួងការងារ និងបណ្តុះបណ្តាលវិជ្ជាជីវៈ។',
        ],
        form: {
            show_ministry: true,
            letter_no: '',
            letter_code: 'វ.ព.ភ.ត.ស.ស្វ.រ/ឧ.ទ.ន',
            salutation: 'សូមគោរពជូន',
            recipient: 'ឯកឧត្តមរដ្ឋមន្ត្រីក្រសួងការងារ និងបណ្តុះបណ្តាលវិជ្ជាជីវៈ',
            subject: 'សំណើសុំចាត់តាំងមន្ត្រីរាជការចូលរួមវគ្គបណ្តុះបណ្តាល និងកម្មវិធីផ្លាស់ប្តូរបទពិសោធន៍។',
            opening_paragraph: 'សេចក្តីដូចមានចែងក្នុងកម្មវត្ថុ និងយោងខាងលើ ខ្ញុំបាទមានកិត្តិយសសូមគោរពជម្រាបជូន ^^ឯកឧត្តមរដ្ឋមន្ត្រី^^ មេត្តាជ្រាបដ៏ខ្ពង់ខ្ពស់ថា វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង សូមគោរពស្នើសុំចាត់តាំងមន្ត្រីរាជការចំនួន ០២ រូប ដើម្បីចូលរួមវគ្គបណ្តុះបណ្តាល និងកម្មវិធីផ្លាស់ប្តូរបទពិសោធន៍ ដូចមានឈ្មោះដូចខាងក្រោម៖',
            departure_date: 'ថ្ងៃទី១៥ ខែវិច្ឆិកា ឆ្នាំ២០២៥',
            return_date: 'ថ្ងៃទី៣០ ខែវិច្ឆិកា ឆ្នាំ២០២៥',
            request_paragraph: 'អាស្រ័យដូចបានគោរពជម្រាបជូនខាងលើ សូម ^^ឯកឧត្តមរដ្ឋមន្ត្រី^^ មេត្តាពិនិត្យ និងសម្រេចចាត់តាំងមន្ត្រីខាងលើតាមការគួរ។',
            courtesy_closing: 'សូម ^^ឯកឧត្តមរដ្ឋមន្ត្រី^^ មេត្តាទទួលនូវការគោរពដ៏ខ្ពង់ខ្ពស់អំពីខ្ញុំបាទ។',
            lunar_date: 'ថ្ងៃពុធ ១កើត ខែកត្តិក ឆ្នាំម្សាញ់ សប្តស័ក ព.ស. ២៥៦៩',
            solar_date: 'ស្វាយរៀង ថ្ងៃទី២២ ខែតុលា ឆ្នាំ២០២៥',
            signatory: 'នាយកវិទ្យាស្ថាន',
            include_copy_to: false,
            copy_to_text: "អគ្គនាយកដ្ឋានអប់រំបណ្តុះបណ្តាលបច្ចេកទេស និងវិជ្ជាជីវៈ «ដើម្បីជូនជ្រាប»\nការិយាល័យរដ្ឋបាល និងបុគ្គលិក\nឯកសារ កាលប្បវត្តិ",
            auto_bold_quotes: false,
        },
        saveModalOpen: false,
        saveMeta: {
            document_no: '',
            doc_title: '',
            category_id: @js((string) $defaultCategoryId),
            department_id: @js((string) $defaultDepartmentId),
            security_level: 'normal',
        },
        toKhmerNum(v) { return utils.toKhmerNum(v); },
        toggleBold(field, el) { utils.toggleBold(this.form, field, el); },
        toggleMuol(field, el) { utils.toggleMuol(this.form, field, el); },
        renderRich(text) { return utils.renderRichTextHtml(text, this.form.auto_bold_quotes, true); },
        cleanViaLines() { return this.viaLines.map(v => v.trim()).filter(Boolean); },
        cleanReferences() { return this.references.map(r => r.trim()).filter(Boolean); },
        validStaff() {
            return this.staff.filter(s => (s.name_km || '').trim() !== '' || (s.name_latin || '').trim() !== '');
        },
        normalizedCopyToLines() { return utils.normalizedCopyToLines(this.form.copy_to_text); },
        confirmPickerSelection() {
            const existingNames = new Set(this.staff.map(s => (s.name_km || '').trim().toLowerCase()));
            for (const id of this.pickerSelectedIds) {
                const u = this.directory.find(item => String(item.user_id) === String(id));
                if (!u || existingNames.has((u.name || '').trim().toLowerCase())) continue;
                this.staff.push({
                    _uid: ++this.uidCounter,
                    name_km: u.name || '',
                    name_latin: u.latin_name || '',
                    gender: u.gender || 'ប្រុស',
                    position: u.position || '',
                    phone: u.phone || '',
                    email: u.email || '',
                });
            }
            this.pickerOpen = false;
        },
        addManualRow() {
            this.staff.push({
                _uid: ++this.uidCounter,
                name_km: '',
                name_latin: '',
                gender: 'ប្រុស',
                position: '',
                phone: '',
                email: '',
            });
        },
        submitExportDocx() {
            if (!this.form.recipient.trim() || !this.form.subject.trim() || !this.form.opening_paragraph.trim()) {
                alert(@js(__('សូមបំពេញអ្នកទទួល កម្មវត្ថុ និងខ្លឹមសារដើមជាមុនសិន។')));
                return;
            }
            this.$refs.exportForm.submit();
        },
        openSaveModal() {
            if (!this.form.recipient.trim() || !this.form.subject.trim() || !this.form.opening_paragraph.trim()) {
                alert(@js(__('សូមបំពេញអ្នកទទួល កម្មវត្ថុ និងខ្លឹមសារដើមជាមុនសិន។')));
                return;
            }
            this.saveMeta.doc_title = 'លិខិតគោរពជូន — ' + this.form.subject.trim().slice(0, 120);
            this.saveModalOpen = true;
        },
    };
}
</script>
@endsection
