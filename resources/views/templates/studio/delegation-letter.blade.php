@extends('layouts.admin')

@section('title', __('Document Studio') . ' — ' . __('លិខិតផ្ទេរសិទ្ធិ (ល.ផ.ស)'))
@section('page-title', __('Document Studio'))
@section('breadcrumb', 'EADMS / ' . __('Document Templates') . ' / ' . __('លិខិតផ្ទេរសិទ្ធិ'))

@section('content')
@include('templates.studio.partials.studio-styles')
<style>
    @media (min-width: 640px) {
        .delegation-a4-sheet {
            padding: 1.5cm 1.5cm 1.5cm 2.5cm !important;
        }
    }
    @media print {
        .delegation-a4-sheet {
            padding: 1.5cm 1.5cm 1.5cm 2.5cm !important;
        }
    }
</style>

<div x-data="delegationLetterStudio()" class="flex flex-col gap-5">

    <div class="studio-no-print">
        <x-page-header
            :title="__('ស្ទូឌីយ៉ូបង្កើតឯកសារ — លិខិតផ្ទេរសិទ្ធិ (ល.ផ.ស)')"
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

            {{-- 1. Header Level & Reference --}}
            <x-card-container class="studio-left-card" :title="__('១. កម្រិតក្បាលលិខិត និងឯកសារយោង')" accent="teal">
                <div class="flex flex-col gap-4">
                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                            {{ __('កម្រិតក្បាលលិខិត') }}
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <button type="button"
                                    x-on:click="switchHeaderLevel('director')"
                                    :class="form.header_level === 'director' ? 'bg-teal-600 text-white border-teal-600' : 'bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700'"
                                    class="py-2 px-3 rounded-lg border text-xs font-bold font-khmer transition-colors cursor-pointer">
                                {{ __('ថ្នាក់នាយក (មានឈ្មោះក្រសួង • គ្មាន Logo)') }}
                            </button>
                            <button type="button"
                                    x-on:click="switchHeaderLevel('office')"
                                    :class="form.header_level === 'office' ? 'bg-teal-600 text-white border-teal-600' : 'bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700'"
                                    class="py-2 px-3 rounded-lg border text-xs font-bold font-khmer transition-colors cursor-pointer">
                                {{ __('ថ្នាក់ការិយាល័យ (មាន Logo 3×2.9cm)') }}
                            </button>
                        </div>
                    </div>

                    <div x-show="form.header_level === 'office'" x-cloak>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                            {{ __('ឈ្មោះការិយាល័យ / ដេប៉ាតឺម៉ង់') }}
                        </label>
                        <input type="text"
                               x-model="form.office_name"
                               list="delegationOfficeHints"
                               placeholder="ការិយាល័យរដ្ឋបាល និងបុគ្គលិក"
                               class="eadms-input w-full text-sm font-khmer">
                        <datalist id="delegationOfficeHints">
                            <option value="ការិយាល័យរដ្ឋបាល និងបុគ្គលិក">
                            @foreach($allDepartments as $dept)
                                <option value="{{ $dept->department_name }}">
                            @endforeach
                        </datalist>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                                {{ __('លេខលិខិត') }}
                                <span class="font-normal text-slate-500">({{ __('ទទេ = ចុចៗ') }})</span>
                            </label>
                            <input type="text" x-model="form.letter_no" placeholder="....................... ឬ 001/26" class="eadms-input w-full text-sm font-khmer">
                        </div>
                        <div>
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                                {{ __('កូដលិខិត') }}
                            </label>
                            <input type="text" x-model="form.letter_code" placeholder="វ.ព.ភ.ត.ស.ស្វ.រ/ល.ផ.ស" class="eadms-input w-full text-sm font-khmer">
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 font-khmer m-0">{{ __('យោង (References)') }}</label>
                            <button type="button" x-on:click="references.push('')" class="btn-outline text-xs py-1 px-2.5 inline-flex items-center gap-1 font-khmer cursor-pointer">
                                <i data-lucide="plus" class="w-3.5 h-3.5"></i>{{ __('បន្ថែមយោង') }}
                            </button>
                        </div>
                        <div class="flex flex-col gap-2">
                            <template x-for="(refItem, rIdx) in references" :key="'delref-' + rIdx">
                                <div class="flex items-center gap-2">
                                    <input type="text" x-model="references[rIdx]" class="eadms-input flex-1 text-xs font-khmer">
                                    <button type="button" x-on:click="references.splice(rIdx, 1)" class="p-2 text-red-500 hover:bg-red-50 dark:hover:bg-red-950/30 rounded-lg cursor-pointer">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </x-card-container>

            {{-- 2. Delegator & Delegate Structured Builder --}}
            <x-card-container class="studio-left-card" :title="__('២. ព័ត៌មានអ្នកផ្ទេរសិទ្ធិ និងអ្នកទទួលសិទ្ធិ')" accent="blue">
                <div class="flex flex-col gap-4">
                    {{-- Delegator --}}
                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 flex flex-col gap-2.5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-xs font-bold text-slate-800 dark:text-slate-200 font-khmer">{{ __('អ្នកផ្ទេរសិទ្ធិ (Delegator)') }}</span>
                            <select x-on:change="pickStaff('delegator', $event.target.value); $event.target.value=''" class="eadms-input text-xs font-khmer max-w-[230px]">
                                <option value="">{{ __('-- ជ្រើសពីបញ្ជីមន្ត្រី --') }}</option>
                                @foreach($staffDirectory as $st)
                                    <option value="{{ $st['user_id'] }}">{{ $st['honorific'] }} {{ $st['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2">
                            <select x-model="composer.pronoun" x-on:change="syncBodyFromComposer()" class="eadms-input sm:col-span-4 text-xs font-khmer">
                                <option value="ខ្ញុំបាទ">ខ្ញុំបាទ</option>
                                <option value="នាងខ្ញុំ">នាងខ្ញុំ</option>
                            </select>
                            <input type="text" x-model="composer.delegator_name" x-on:input="syncBodyFromComposer()" placeholder="ឈ្មោះអ្នកផ្ទេរសិទ្ធិ" class="eadms-input sm:col-span-8 text-xs font-khmer">
                        </div>
                        <input type="text" x-model="composer.delegator_position" x-on:input="syncBodyFromComposer()" placeholder="មុខតំណែងអ្នកផ្ទេរសិទ្ធិ" class="eadms-input w-full text-xs font-khmer">
                    </div>

                    {{-- Delegate --}}
                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 flex flex-col gap-2.5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-xs font-bold text-teal-700 dark:text-teal-400 font-khmer">{{ __('អ្នកទទួលសិទ្ធិ (Delegate / Acting)') }}</span>
                            <select x-on:change="pickStaff('delegate', $event.target.value); $event.target.value=''" class="eadms-input text-xs font-khmer max-w-[230px]">
                                <option value="">{{ __('-- ជ្រើសពីបញ្ជីមន្ត្រី --') }}</option>
                                @foreach($staffDirectory as $st)
                                    <option value="{{ $st['user_id'] }}">{{ $st['honorific'] }} {{ $st['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2">
                            <select x-model="composer.delegate_honorific" x-on:change="syncBodyFromComposer()" class="eadms-input sm:col-span-4 text-xs font-khmer">
                                <option value="លោក">លោក</option>
                                <option value="លោកស្រី">លោកស្រី</option>
                                <option value="កញ្ញា">កញ្ញា</option>
                                <option value="ឯកឧត្តម">ឯកឧត្តម</option>
                                <option value="លោកជំទាវ">លោកជំទាវ</option>
                            </select>
                            <input type="text" x-model="composer.delegate_name" x-on:input="syncBodyFromComposer()" placeholder="ឈ្មោះអ្នកទទួលសិទ្ធិ" class="eadms-input sm:col-span-8 text-xs font-khmer">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <input type="text" x-model="composer.delegate_position" x-on:input="syncBodyFromComposer()" placeholder="មុខតំណែងអ្នកទទួលសិទ្ធិ" class="eadms-input text-xs font-khmer">
                            <input type="text" x-model="composer.acting_scope" x-on:input="syncBodyFromComposer()" placeholder="វិសាលភាពការងារស្តីទី" class="eadms-input text-xs font-khmer">
                        </div>
                    </div>

                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                            {{ __('មូលហេតុ និងកាលបរិច្ឆេទអវត្តមាន') }}
                        </label>
                        <textarea x-model="composer.absence_reason" x-on:input="syncBodyFromComposer()" rows="2" placeholder="បានអញ្ជើញចូលរួមពិធី..." class="eadms-input w-full text-xs font-khmer leading-relaxed"></textarea>
                    </div>
                </div>
            </x-card-container>

            {{-- 3. Composed / Editable Body Text --}}
            <x-card-container class="studio-left-card" :title="__('៣. ខ្លឹមសារលិខិតផ្ទេរសិទ្ធិ (កែសម្រួលផ្ទាល់បាន)')" accent="gold">
                <div class="flex flex-col gap-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <button type="button"
                                x-on:click="customEdited = false; syncBodyFromComposer(true)"
                                class="btn-outline text-xs py-1 px-2.5 inline-flex items-center gap-1 font-khmer cursor-pointer">
                            <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                            {{ __('បង្កើតខ្លឹមសារឡើងវិញ') }}
                        </button>
                        <div class="flex items-center gap-1.5">
                            <button type="button" x-on:click="toggleMuol('body_text', $refs.delBodyInput)"
                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded border border-teal-300 dark:border-teal-700 bg-teal-50 dark:bg-teal-900/40 text-xs font-bold text-teal-800 dark:text-teal-200 cursor-pointer">
                                <span class="font-serif">M</span><span class="font-khmer font-medium">{{ __('តួនាទី') }}</span>
                            </button>
                            <button type="button" x-on:click="toggleBold('body_text', $refs.delBodyInput)"
                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded border border-slate-300 dark:border-slate-600 bg-slate-100 dark:bg-slate-700 text-xs font-bold text-slate-800 dark:text-slate-100 cursor-pointer">
                                <span class="font-serif">B</span><span class="font-khmer font-medium">{{ __('ដិត') }}</span>
                            </button>
                        </div>
                    </div>

                    <textarea x-ref="delBodyInput"
                              x-model="form.body_text"
                              x-on:input="customEdited = true"
                              rows="6"
                              class="eadms-input w-full text-sm font-khmer leading-relaxed"></textarea>

                    <label class="inline-flex items-center gap-2 text-xs text-slate-700 dark:text-slate-300 font-khmer cursor-pointer select-none">
                        <input type="checkbox" x-model="form.auto_bold_quotes" class="w-4 h-4 accent-teal-600 rounded">
                        <span>{{ __('ដិតអក្សរក្នុងសញ្ញា “...” ដោយស្វ័យប្រវត្តិ') }}</span>
                    </label>
                </div>
            </x-card-container>

            @include('templates.studio.partials.copy-signatory-card', ['cardNumber' => '៤', 'accent' => 'teal'])
        </div>

        {{-- RIGHT PANEL: LIVE A4 PREVIEW --}}
        <div class="w-full xl:w-[55%] flex flex-col gap-3 min-w-0">
            @include('templates.studio.partials.studio-action-bar')

            <form x-ref="exportForm" action="{{ route('document-templates.studio.delegation-letter.export-docx') }}" method="POST" class="hidden">
                @csrf
                <input type="hidden" name="header_level" :value="form.header_level">
                <input type="hidden" name="office_name" :value="form.office_name">
                <input type="hidden" name="letter_no" :value="form.letter_no">
                <input type="hidden" name="letter_code" :value="form.letter_code">
                <input type="hidden" name="references_json" :value="JSON.stringify(references)">
                <input type="hidden" name="body_text" :value="form.body_text">
                <input type="hidden" name="lunar_date" :value="form.lunar_date">
                <input type="hidden" name="solar_date" :value="form.solar_date">
                <input type="hidden" name="signatory" :value="form.signatory">
                <input type="hidden" name="include_copy_to" :value="form.include_copy_to ? 1 : 0">
                <input type="hidden" name="copy_to_text" :value="form.copy_to_text">
                <input type="hidden" name="auto_bold_quotes" :value="form.auto_bold_quotes ? 1 : 0">
            </form>

            <div class="studio-preview-shell bg-slate-200/80 dark:bg-slate-900/90 p-2 sm:p-5 rounded-2xl border border-slate-300 dark:border-slate-700 overflow-x-auto max-h-[82vh] overflow-y-auto">
                <div class="studio-a4-sheet delegation-a4-sheet shadow-xl mx-auto studio-font-siemreap">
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

                    {{-- 2. Header Switcher: Director Level (Ministry, No Logo) vs Office Level (Logo 3x2.9cm, No Ministry) --}}
                    <div class="mb-4 text-left flex flex-col items-start">
                        <template x-if="form.header_level === 'office'">
                            <div class="flex flex-col items-start">
                                <img src="{{ asset('images/logo.png') }}"
                                     alt="RPITSSVR Logo"
                                     style="width: 2.9cm; height: 3cm;"
                                     class="object-contain mb-1.5 select-none pointer-events-none">
                                <div class="studio-font-muol text-left sm:whitespace-nowrap" style="font-size: 12pt; line-height: 1.35;">
                                    វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង
                                </div>
                                <div class="studio-font-muol text-left sm:whitespace-nowrap" style="font-size: 12pt; line-height: 1.35;"
                                     x-text="form.office_name.trim() || 'ការិយាល័យរដ្ឋបាល និងបុគ្គលិក'"></div>
                            </div>
                        </template>

                        <template x-if="form.header_level !== 'office'">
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
                            <span class="studio-font-siemreap" x-text="' ' + (form.letter_code.trim() || 'វ.ព.ភ.ត.ស.ស្វ.រ/ល.ផ.ស')"></span>
                        </div>
                    </div>

                    {{-- 3. Centered Title --}}
                    <div class="text-center studio-font-muol mb-4" style="font-size: 14pt; line-height: 1.35;">លិខិតផ្ទេរសិទ្ធិ</div>

                    {{-- 4. Reference (យោង ៖ — label 0cm, colon 2.0cm, content 2.5cm to align vertically with ខ្ញុំបាទ) --}}
                    <template x-if="cleanReferences().length > 0">
                        <div class="flex items-baseline mb-3" style="font-size: 12pt; line-height: 1.55;">
                            <div class="w-[76px] sm:w-[2cm] shrink-0 studio-font-muol">យោង</div>
                            <div class="w-[16px] sm:w-[0.5cm] shrink-0 text-left studio-font-muol">៖</div>
                            <div class="flex-1 min-w-0 break-words flex flex-col gap-0.5">
                                <template x-for="(refLine, rIdx) in cleanReferences()" :key="'pv-delref-' + rIdx">
                                    <div x-html="renderRich(cleanReferences().length === 1 || refLine.startsWith('-') || refLine.startsWith('–') ? refLine : '- ' + refLine)"></div>
                                </template>
                            </div>
                        </div>
                    </template>

                    {{-- 5. Body Paragraph (2.5cm First-Line Indent, Justify, 12pt, single continuous flow) --}}
                    <div class="flex flex-col gap-2 mb-3" style="font-size: 12pt;">
                        <template x-for="(para, pIdx) in bodyParagraphs()" :key="'delbp-' + pIdx">
                            <p class="studio-indent-first text-justify m-0 break-words" style="text-align: justify; line-height: 1.65;" x-html="renderRich(para)"></p>
                        </template>
                    </div>

                    @include('templates.studio.partials.a4-footer', ['copyHeading' => 'ចម្លងជូន'])
                </div>
            </div>
        </div>
    </div>

    @include('templates.studio.partials.save-eadms-modal', [
        'actionUrl' => route('document-templates.studio.delegation-letter.save-to-eadms'),
        'hiddenFields' => [
            'header_level'     => 'form.header_level',
            'office_name'      => 'form.office_name',
            'letter_no'        => 'form.letter_no',
            'letter_code'      => 'form.letter_code',
            'references_json'  => 'JSON.stringify(references)',
            'body_text'        => 'form.body_text',
            'lunar_date'       => 'form.lunar_date',
            'solar_date'       => 'form.solar_date',
            'signatory'        => 'form.signatory',
            'include_copy_to'  => 'form.include_copy_to ? 1 : 0',
            'copy_to_text'     => 'form.copy_to_text',
            'auto_bold_quotes' => 'form.auto_bold_quotes ? 1 : 0',
        ],
    ])
</div>

@include('templates.studio.partials.studio-js-helpers')
<script>
function delegationLetterStudio() {
    const utils = window.eadmsStudioUtils;
    const directory = @json($staffDirectory);

    const buildDefaultBody = (c) => {
        const dName = (c.delegator_name || '').trim() || '[ឈ្មោះអ្នកផ្ទេរសិទ្ធិ]';
        const dPos  = (c.delegator_position || '').trim() || '[មុខតំណែងអ្នកផ្ទេរសិទ្ធិ]';
        const rHon  = (c.delegate_honorific || 'លោក').trim();
        const rName = (c.delegate_name || '').trim() || '[ឈ្មោះអ្នកទទួលសិទ្ធិ]';
        const rPos  = (c.delegate_position || '').trim() || '[មុខតំណែងអ្នកទទួលសិទ្ធិ]';
        const scope = (c.acting_scope || '').trim() || 'ទទួលខុសត្រូវរួម ក្នុងការដឹកនាំ គ្រប់គ្រង និងចុះហត្ថលេខាលើលិខិតស្នាមផ្សេងៗ របស់វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង';
        const abs   = (c.absence_reason || '').trim() || '[មូលហេតុ និងកាលបរិច្ឆេទអវត្តមាន]';
        const pro   = (c.pronoun || 'ខ្ញុំបាទ').trim();

        return `${pro} **${dName}** ${dPos} សូមផ្ទេរសិទ្ធិជូន${rHon} **${rName}** ${rPos} ${scope} ជំនួស${pro} ${abs} រហូតដល់${pro}មានវត្តមាន។`.replace(/ {2,}/g, ' ').trim();
    };

    const initialComposer = {
        pronoun: 'ខ្ញុំបាទ',
        delegator_name: 'មុត ចិន្តា',
        delegator_position: 'នាយកវិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង',
        delegate_honorific: 'លោក',
        delegate_name: 'ព្រាប រ៉ាវន់',
        delegate_position: 'នាយករងវិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង',
        acting_scope: 'ទទួលខុសត្រូវរួម ក្នុងការដឹកនាំ គ្រប់គ្រង និងចុះហត្ថលេខាលើលិខិតស្នាមផ្សេងៗ របស់វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង',
        absence_reason: 'បានអញ្ជើញចូលរួមពិធី “បញ្ចុះបឋមសិលា សាងសងអគារ” ដែលនឹងប្រព្រឹត្តទៅ នៅថ្ងៃទី៤ ខែធ្នូ ឆ្នាំ២០២៦',
    };

    return {
        customEdited: false,
        composer: initialComposer,
        references: ['តាមការចាំបាច់របស់វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង។'],
        form: {
            header_level: 'director',
            office_name: 'ការិយាល័យរដ្ឋបាល និងបុគ្គលិក',
            letter_no: '',
            letter_code: 'វ.ព.ភ.ត.ស.ស្វ.រ/ល.ផ.ស',
            body_text: buildDefaultBody(initialComposer),
            lunar_date: 'ថ្ងៃព្រហស្បតិ៍ ៩រោច ខែកត្តិក ឆ្នាំមមី អដ្ឋស័ក ព.ស.២៥៧០',
            solar_date: 'ស្វាយរៀង ថ្ងៃទី៣ ខែធ្នូ ឆ្នាំ២០២៦',
            signatory: 'នាយកវិទ្យាស្ថាន',
            include_copy_to: false,
            copy_to_text: "អគ្គនាយកដ្ឋានអប់រំបណ្តុះបណ្តាលបច្ចេកទេស និងវិជ្ជាជីវៈ «ដើម្បីជូនជ្រាប»\nសាមីខ្លួន «ដើម្បីអនុវត្ត»\nឯកសារកាលប្បវត្តិ",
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
        cleanReferences() { return this.references.map(r => r.trim()).filter(Boolean); },
        bodyParagraphs() {
            const raw = String(this.form.body_text || '').trim();
            if (!raw) return [];
            return raw.split(/\r?\n\s*\r?\n/).map(b => b.replace(/\s*\r?\n\s*/g, ' ').trim()).filter(Boolean);
        },
        normalizedCopyToLines() {
            const lines = utils.splitLines(this.form.copy_to_text);
            if (!lines.some(l => l.includes('កាលប្បវត្តិ'))) {
                lines.push('ឯកសារកាលប្បវត្តិ');
            }
            return lines.map(l => (l.startsWith('-') || l.startsWith('–')) ? l : '- ' + l);
        },
        switchHeaderLevel(level) {
            this.form.header_level = level;
            if (level === 'office') {
                if (this.form.signatory === 'នាយកវិទ្យាស្ថាន') {
                    this.form.signatory = 'ប្រធានការិយាល័យ';
                }
            } else {
                if (this.form.signatory === 'ប្រធានការិយាល័យ') {
                    this.form.signatory = 'នាយកវិទ្យាស្ថាន';
                }
            }
            this.syncBodyFromComposer();
        },
        pickStaff(target, userId) {
            if (!userId) return;
            const u = directory.find(item => String(item.user_id) === String(userId));
            if (!u) return;
            if (target === 'delegator') {
                this.composer.pronoun = u.honorific === 'លោកស្រី' || u.honorific === 'កញ្ញា' ? 'នាងខ្ញុំ' : 'ខ្ញុំបាទ';
                this.composer.delegator_name = u.name || '';
                if (u.position) this.composer.delegator_position = u.position;
            } else {
                this.composer.delegate_honorific = u.honorific || 'លោក';
                this.composer.delegate_name = u.name || '';
                if (u.position) this.composer.delegate_position = u.position;
            }
            this.syncBodyFromComposer();
        },
        syncBodyFromComposer(force = false) {
            if (this.customEdited && !force) return;
            this.form.body_text = buildDefaultBody(this.composer);
        },
        submitExportDocx() {
            if (!this.form.body_text.trim()) {
                alert(@js(__('សូមបំពេញខ្លឹមសារលិខិតផ្ទេរសិទ្ធិជាមុនសិន។')));
                return;
            }
            this.$refs.exportForm.submit();
        },
        openSaveModal() {
            if (!this.form.body_text.trim()) {
                alert(@js(__('សូមបំពេញខ្លឹមសារលិខិតផ្ទេរសិទ្ធិជាមុនសិន។')));
                return;
            }
            this.saveMeta.doc_title = 'លិខិតផ្ទេរសិទ្ធិ — ' + (this.composer.delegate_name || this.form.body_text).trim().slice(0, 100);
            this.saveModalOpen = true;
        },
    };
}
</script>
@endsection
