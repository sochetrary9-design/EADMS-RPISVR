@extends('layouts.admin')

@section('title', __('Document Studio') . ' — ' . __('សេចក្តីជូនដំណឹង (ស.ជ.ណ)'))
@section('page-title', __('Document Studio'))
@section('breadcrumb', 'EADMS / ' . __('Document Templates') . ' / ' . __('សេចក្តីជូនដំណឹង'))

@section('content')
@include('templates.studio.partials.studio-styles')

<div x-data="notificationLetterStudio()" class="flex flex-col gap-5">

    <div class="studio-no-print">
        <x-page-header
            :title="__('ស្ទូឌីយ៉ូបង្កើតឯកសារ — សេចក្តីជូនដំណឹង (ស.ជ.ណ)')"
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

        {{-- LEFT PANEL: INTERACTIVE FORM --}}
        <div class="studio-no-print w-full xl:w-[45%] flex flex-col gap-5 min-w-0">

            {{-- 1. Mode & Header --}}
            <x-card-container class="studio-left-card" :title="__('១. ទម្រង់សេចក្តីជូនដំណឹង និងព័ត៌មានក្បាលលិខិត')" accent="teal">
                <div class="flex flex-col gap-4">
                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                            {{ __('ទម្រង់បង្ហាញ') }}
                        </label>
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button"
                                    x-on:click="form.title_mode = 'titled'"
                                    :class="form.title_mode === 'titled' ? 'bg-teal-600 text-white border-teal-600' : 'bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700'"
                                    class="py-2 px-3 rounded-lg border text-xs font-bold font-khmer transition-colors cursor-pointer">
                                {{ __('មានចំណងជើង (៣បន្ទាត់)') }}
                            </button>
                            <button type="button"
                                    x-on:click="form.title_mode = 'untitled'"
                                    :class="form.title_mode === 'untitled' ? 'bg-teal-600 text-white border-teal-600' : 'bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700'"
                                    class="py-2 px-3 rounded-lg border text-xs font-bold font-khmer transition-colors cursor-pointer">
                                {{ __('ពុំមានចំណងជើង (ជូន + កម្មវត្ថុ)') }}
                            </button>
                        </div>
                    </div>

                    {{-- Optional Letter Number Toggle (Unchecked by default matching standard notice) --}}
                    <div class="pt-1">
                        <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 dark:text-slate-300 font-khmer cursor-pointer select-none">
                            <input type="checkbox" x-model="form.include_letter_no" class="w-4 h-4 accent-teal-600 rounded">
                            <span>{{ __('បង្ហាញលេខលិខិត (លេខ ៖ ...) ក្រោមឈ្មោះវិទ្យាស្ថាន') }}</span>
                        </label>
                        <div x-show="form.include_letter_no" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-2.5">
                            <div>
                                <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                                    {{ __('លេខលិខិត') }}
                                </label>
                                <input type="text" x-model="form.letter_no" placeholder="012/26" class="eadms-input w-full text-sm font-khmer">
                            </div>
                            <div>
                                <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                                    {{ __('កូដសម្គាល់') }}
                                </label>
                                <input type="text" x-model="form.letter_code" placeholder="ស.ជ.ណ" class="eadms-input w-full text-sm font-khmer">
                            </div>
                        </div>
                    </div>

                    <div x-show="form.title_mode === 'titled'" x-cloak>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                            {{ __('ប្រធានបទក្រោមបន្ទាត់ «ស្តីពី»') }}
                        </label>
                        <textarea x-model="form.topic_line" rows="2" placeholder="ការចូលរួមកម្មវិធី សហគ្រិនមហាវិទ្យាល័យ" class="eadms-input w-full text-sm font-khmer leading-relaxed"></textarea>
                    </div>

                    <div x-show="form.title_mode === 'untitled'" x-cloak class="flex flex-col gap-3">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                                    {{ __('ពាក្យគោរព') }}
                                </label>
                                <input type="text" x-model="form.salutation" placeholder="សូមជម្រាបជូន" class="eadms-input w-full text-sm font-khmer">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                                    {{ __('អ្នកទទួល') }}
                                </label>
                                <input type="text" x-model="form.recipient" placeholder="សាស្ត្រាចារ្យ លោកគ្រូ អ្នកគ្រូ និងនិស្សិតទាំងអស់" class="eadms-input w-full text-sm font-khmer">
                            </div>
                        </div>
                        <div>
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                                {{ __('កម្មវត្ថុ') }}
                            </label>
                            <textarea x-model="form.subject" rows="2" class="eadms-input w-full text-sm font-khmer leading-relaxed"></textarea>
                        </div>
                    </div>
                </div>
            </x-card-container>

            {{-- 2. Optional References & Body --}}
            <x-card-container class="studio-left-card" :title="__('២. ខ្លឹមសារជូនដំណឹង និងយោង')" accent="blue">
                <div class="flex flex-col gap-4">
                    {{-- Optional Reference Toggle (Unchecked by default) --}}
                    <div>
                        <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 dark:text-slate-300 font-khmer cursor-pointer select-none">
                            <input type="checkbox" x-model="form.include_reference" class="w-4 h-4 accent-teal-600 rounded">
                            <span>{{ __('បង្ហាញផ្នែក «យោង ៖» (ស្រេចចិត្ត)') }}</span>
                        </label>
                        <div x-show="form.include_reference" x-cloak class="mt-2.5">
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 font-khmer m-0">
                                    {{ __('បញ្ជីឯកសារយោង') }}
                                </label>
                                <button type="button" x-on:click="references.push('')"
                                        class="btn-outline text-xs py-1 px-2.5 inline-flex items-center gap-1 font-khmer cursor-pointer">
                                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>{{ __('បន្ថែមយោង') }}
                                </button>
                            </div>
                            <div class="flex flex-col gap-2">
                                <template x-for="(refItem, rIdx) in references" :key="'nref-' + rIdx">
                                    <div class="flex items-center gap-2">
                                        <input type="text" x-model="references[rIdx]" placeholder="សេចក្តីជូនដំណឹងលេខ..." class="eadms-input flex-1 text-xs font-khmer">
                                        <button type="button" x-on:click="references.splice(rIdx, 1)" class="p-2 text-red-500 hover:bg-red-50 dark:hover:bg-red-950/30 rounded-lg cursor-pointer">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 font-khmer m-0">
                                {{ __('ខ្លឹមសារជូនដំណឹង (ចូលបន្ទាត់ 2.5cm)') }} <span class="text-red-500">*</span>
                            </label>
                            <div class="flex items-center gap-1.5">
                                <button type="button" x-on:click="toggleMuolUnderline('body_text', $refs.nBodyInput)"
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded border border-teal-300 dark:border-teal-700 bg-teal-50 dark:bg-teal-900/40 text-xs font-bold text-teal-800 dark:text-teal-200 cursor-pointer"
                                        title="{{ __('អក្សរមូលមានបន្ទាត់ក្រោម (__...__)') }}">
                                    <span class="font-serif underline">M</span><span class="font-khmer font-medium">{{ __('មូល+បន្ទាត់') }}</span>
                                </button>
                                <button type="button" x-on:click="toggleMuol('body_text', $refs.nBodyInput)"
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded border border-slate-300 dark:border-slate-600 bg-slate-100 dark:bg-slate-700 text-xs font-bold text-slate-800 dark:text-slate-100 cursor-pointer"
                                        title="{{ __('អក្សរមូល (^^...^^)') }}">
                                    <span class="font-serif">M</span>
                                </button>
                            </div>
                        </div>
                        <textarea x-ref="nBodyInput" x-model="form.body_text" rows="6" class="eadms-input w-full text-sm font-khmer leading-relaxed"></textarea>
                    </div>

                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                            {{ __('កថាខណ្ឌបញ្ចប់បន្ថែម (ស្រេចចិត្ត)') }}
                        </label>
                        <textarea x-model="form.closing_text" rows="2" placeholder="{{ __('ទទេប្រសិនបើខ្លឹមសារនៅក្នុងកថាខណ្ឌតែមួយ...') }}" class="eadms-input w-full text-sm font-khmer leading-relaxed"></textarea>
                    </div>

                    <label class="inline-flex items-center gap-2 text-xs text-slate-700 dark:text-slate-300 font-khmer cursor-pointer select-none">
                        <input type="checkbox" x-model="form.auto_bold_quotes" class="w-4 h-4 accent-teal-600 rounded">
                        <span>{{ __('ដិតអក្សរក្នុងសញ្ញា “...” ដោយស្វ័យប្រវត្តិ') }}</span>
                    </label>
                </div>
            </x-card-container>

            {{-- 3. Dates, Signatory & Copy To --}}
            @include('templates.studio.partials.copy-signatory-card', [
                'cardNumber' => '៣',
                'accent' => 'gold',
                'signatoryPlaceholder' => 'វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង',
                'signatoryPresets' => [
                    'វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង',
                    'នាយកវិទ្យាស្ថាន',
                ],
            ])
        </div>

        {{-- RIGHT PANEL: LIVE A4 PREVIEW --}}
        <div class="w-full xl:w-[55%] flex flex-col gap-3 min-w-0">
            @include('templates.studio.partials.studio-action-bar')

            <form x-ref="exportForm" action="{{ route('document-templates.studio.notification-letter.export-docx') }}" method="POST" class="hidden">
                @csrf
                <input type="hidden" name="title_mode" :value="form.title_mode">
                <input type="hidden" name="include_letter_no" :value="form.include_letter_no ? 1 : 0">
                <input type="hidden" name="letter_no" :value="form.letter_no">
                <input type="hidden" name="letter_code" :value="form.letter_code">
                <input type="hidden" name="topic_line" :value="form.topic_line">
                <input type="hidden" name="salutation" :value="form.salutation">
                <input type="hidden" name="recipient" :value="form.recipient">
                <input type="hidden" name="subject" :value="form.subject">
                <input type="hidden" name="include_reference" :value="form.include_reference ? 1 : 0">
                <input type="hidden" name="references_json" :value="JSON.stringify(references)">
                <input type="hidden" name="body_text" :value="form.body_text">
                <input type="hidden" name="closing_text" :value="form.closing_text">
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

                    {{-- 2. Left Header: Ministry + Institute (No school logo) + Optional Letter Number --}}
                    <div class="mb-4 text-left flex flex-col items-start">
                        <div class="studio-font-muol text-left sm:whitespace-nowrap" style="font-size: 12pt; line-height: 1.35;">
                            ក្រសួងការងារ និងបណ្តុះបណ្តាលវិជ្ជាជីវៈ
                        </div>
                        <div class="studio-font-muol text-left sm:whitespace-nowrap" style="font-size: 12pt; line-height: 1.35;">
                            វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង
                        </div>
                        <div x-show="form.include_letter_no" x-cloak class="text-left mt-0.5" style="font-size: 12pt; line-height: 1.35;">
                            <span class="studio-font-muol">លេខ ៖ </span>
                            <span class="studio-font-siemreap" x-text="(form.letter_no || '').trim() ? toKhmerNum(form.letter_no.trim()) : '.......................'"></span>
                            <span class="studio-font-siemreap" x-show="(form.letter_code || '').trim() !== ''" x-text="' ' + (form.letter_code || '').trim()"></span>
                        </div>
                    </div>

                    {{-- 3. Three-Line Centered & Underlined Title Block --}}
                    <template x-if="form.title_mode === 'titled'">
                        <div class="mb-4 text-center studio-font-muol" style="font-size: 13pt; line-height: 1.55;">
                            <div><span class="underline underline-offset-4">សេចក្តីជូនដំណឹង</span></div>
                            <div><span class="underline underline-offset-4">ស្តីពី</span></div>
                            <template x-if="displayTopicLine() !== ''">
                                <div class="break-words"><span class="underline underline-offset-4" x-text="displayTopicLine()"></span></div>
                            </template>
                        </div>
                    </template>

                    {{-- Untitled Mode --}}
                    <template x-if="form.title_mode === 'untitled'">
                        <div class="mb-3">
                            <div class="text-center studio-font-muol mb-3" style="font-size: 12pt; line-height: 1.35;">
                                <span x-text="(form.salutation || 'សូមជម្រាបជូន') + ' '"></span>
                                <span x-text="form.recipient"></span>
                            </div>
                            <template x-if="form.subject.trim() !== ''">
                                <div class="flex items-baseline mb-1.5" style="font-size: 12pt;">
                                    <div class="w-[76px] sm:w-[2cm] shrink-0 studio-font-muol">កម្មវត្ថុ</div>
                                    <div class="w-[16px] sm:w-[0.5cm] shrink-0 text-left studio-font-muol">៖</div>
                                    <div class="flex-1 min-w-0 break-words" x-html="renderRich(form.subject)"></div>
                                </div>
                            </template>
                        </div>
                    </template>

                    {{-- Optional References (colon at 2.0cm, content at 2.5cm) --}}
                    <template x-if="form.include_reference && cleanReferences().length > 0">
                        <div class="flex items-baseline mb-3" style="font-size: 12pt;">
                            <div class="w-[76px] sm:w-[2cm] shrink-0 studio-font-muol">យោង</div>
                            <div class="w-[16px] sm:w-[0.5cm] shrink-0 text-left studio-font-muol">៖</div>
                            <div class="flex-1 min-w-0 break-words flex flex-col gap-0.5">
                                <template x-for="(refLine, rIdx) in cleanReferences()" :key="'pv-nref-' + rIdx">
                                    <div x-html="renderRich((refLine.startsWith('-') || refLine.startsWith('–')) ? refLine : '- ' + refLine)"></div>
                                </template>
                            </div>
                        </div>
                    </template>

                    {{-- Body & Closing Paragraphs (2.5cm indent, Align Left, 12pt Siemreap + Times New Roman, __...__ / **...** = Muol Underlined) --}}
                    <div class="flex flex-col gap-2 mb-3" style="font-size: 12pt;">
                        <template x-for="(para, pIdx) in bodyParagraphs()" :key="'nbp-' + pIdx">
                            <p class="studio-indent-first text-left m-0 break-words" style="text-align: left; line-height: 1.65;" x-html="renderRich(para)"></p>
                        </template>
                        <template x-for="(cpara, cIdx) in closingParagraphs()" :key="'ncp-' + cIdx">
                            <p class="studio-indent-first text-left m-0 break-words" style="text-align: left; line-height: 1.65;" x-html="renderRich(cpara)"></p>
                        </template>
                    </div>

                    @include('templates.studio.partials.a4-footer', ['signatoryWidthClass' => 'sm:w-[72%]'])
                </div>
            </div>
        </div>
    </div>

    @include('templates.studio.partials.save-eadms-modal', [
        'actionUrl' => route('document-templates.studio.notification-letter.save-to-eadms'),
        'hiddenFields' => [
            'title_mode'        => 'form.title_mode',
            'include_letter_no' => 'form.include_letter_no ? 1 : 0',
            'letter_no'         => 'form.letter_no',
            'letter_code'       => 'form.letter_code',
            'topic_line'        => 'form.topic_line',
            'salutation'        => 'form.salutation',
            'recipient'         => 'form.recipient',
            'subject'           => 'form.subject',
            'include_reference' => 'form.include_reference ? 1 : 0',
            'references_json'   => 'JSON.stringify(references)',
            'body_text'         => 'form.body_text',
            'closing_text'      => 'form.closing_text',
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
function notificationLetterStudio() {
    const utils = window.eadmsStudioUtils;
    return {
        form: {
            title_mode: 'titled',
            include_letter_no: false,
            letter_no: '012/26',
            letter_code: 'ស.ជ.ណ',
            topic_line: 'ការចូលរួមកម្មវិធី សហគ្រិនមហាវិទ្យាល័យ',
            salutation: 'សូមជម្រាបជូន',
            recipient: 'សាស្ត្រាចារ្យ លោកគ្រូ អ្នកគ្រូ និងសិស្ស-និស្សិតទាំងអស់',
            subject: 'ការចូលរួមកម្មវិធី សហគ្រិនមហាវិទ្យាល័យ។',
            include_reference: false,
            body_text: 'វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង មានកិត្តិយស សូមជម្រាបជូន ដំណឹងដល់ សិស្ស-និស្សិត គ្រប់ជំនាញ គ្រប់កម្រិតសិក្សាទាំងអស់ ជ្រាបថា នៅថ្ងៃអង្គារ ៩កើត ខែបឋមាសាឍ ឆ្នាំមមី អដ្ឋស័ក ព.ស. ២៥៧០ ត្រូវនឹងថ្ងៃទី ២៣ ខែមិថុនា ឆ្នាំ២០២៦ វេលាម៉ោង ១០:០០នាទី ដល់ម៉ោង ១១:៤៥នាទីព្រឹក វិទ្យាស្ថាន នឹងរៀបចំកម្មវិធី __សហគ្រិនមហាវិទ្យាល័យ__ ដែលនឹងប្រព្រឹត្តទៅ នៅសាលប្រជុំ ប្រាសាទតាក្របី (អគារ L) អាស្រ័យដូចបានជម្រាបជូនខាងលើ សូមអញ្ជើញប្អូនៗ សិស្ស-និស្សិត ទាំងអស់ ចូលរួម តាមកាលបរិច្ឆេទ និងទីតាំងខាងលើ ។',
            closing_text: '',
            lunar_date: 'ថ្ងៃអង្គារ ៩កើត ខែបឋមាសាឍ ឆ្នាំមមី អដ្ឋស័ក ព.ស. ២៥៧០',
            solar_date: 'ស្វាយរៀង ថ្ងៃទី ២៣ ខែមិថុនា ឆ្នាំ២០២៦',
            signatory: 'វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង',
            include_copy_to: false,
            copy_to_text: "អគ្គនាយកដ្ឋានអប់រំបណ្តុះបណ្តាលបច្ចេកទេស និងវិជ្ជាជីវៈ «ដើម្បីជូនជ្រាប»\nការិយាល័យជំនាញ និងដេប៉ាតឺម៉ង់ពាក់ព័ន្ធ «ដើម្បីសហការអនុវត្ត»\nឯកសារ កាលប្បវត្តិ",
            auto_bold_quotes: false,
        },
        references: [''],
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
        toggleMuolUnderline(field, el) { utils.toggleMuolUnderline(this.form, field, el); },
        renderRich(text) { return utils.renderRichTextHtml(text, this.form.auto_bold_quotes, true, true); },
        displayTopicLine() {
            let t = (this.form.topic_line || '').trim();
            if (t.startsWith('ស្តីពី')) {
                t = t.slice(5).trim();
            }
            return t;
        },
        cleanReferences() { return this.references.map(r => r.trim()).filter(Boolean); },
        bodyParagraphs() { return utils.splitLines(this.form.body_text); },
        closingParagraphs() { return utils.splitLines(this.form.closing_text); },
        normalizedCopyToLines() { return utils.normalizedCopyToLines(this.form.copy_to_text); },
        submitExportDocx() {
            if (!this.form.body_text.trim()) {
                alert(@js(__('សូមបំពេញខ្លឹមសារជូនដំណឹងជាមុនសិន។')));
                return;
            }
            this.$refs.exportForm.submit();
        },
        openSaveModal() {
            if (!this.form.body_text.trim()) {
                alert(@js(__('សូមបំពេញខ្លឹមសារជូនដំណឹងជាមុនសិន។')));
                return;
            }
            const topic = this.form.title_mode === 'titled' ? (this.form.topic_line || this.form.body_text) : (this.form.subject || this.form.body_text);
            this.saveMeta.doc_title = 'សេចក្តីជូនដំណឹង — ' + topic.trim().slice(0, 120);
            this.saveModalOpen = true;
        },
    };
}
</script>
@endsection
