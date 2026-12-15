@extends('layouts.admin')

@section('title', __('Document Studio') . ' — ' . __('លិខិតស្នើ (ល.ស.ន)'))
@section('page-title', __('Document Studio'))
@section('breadcrumb', 'EADMS / ' . __('Document Templates') . ' / ' . __('លិខិតស្នើ'))

@section('content')
@include('templates.studio.partials.studio-styles')

<div x-data="requestLetterStudio()" class="flex flex-col gap-5">

    <div class="studio-no-print">
        <x-page-header
            :title="__('ស្ទូឌីយ៉ូបង្កើតឯកសារ — លិខិតស្នើ (ល.ស.ន)')"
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
            <x-card-container class="studio-left-card" :title="__('១. ប្រភេទលិខិតស្នើ និងព័ត៌មានក្បាលលិខិត')" accent="teal">
                <div class="flex flex-col gap-4">
                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                            {{ __('ទម្រង់លិខិតស្នើ') }}
                        </label>
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button"
                                    x-on:click="switchMode('external')"
                                    :class="form.request_mode === 'external' ? 'bg-teal-600 text-white border-teal-600' : 'bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700'"
                                    class="py-2 px-3 rounded-lg border text-xs font-bold font-khmer transition-colors cursor-pointer">
                                {{ __('លិខិតស្នើផ្ទៃក្រៅ') }}
                            </button>
                            <button type="button"
                                    x-on:click="switchMode('internal')"
                                    :class="form.request_mode === 'internal' ? 'bg-teal-600 text-white border-teal-600' : 'bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700'"
                                    class="py-2 px-3 rounded-lg border text-xs font-bold font-khmer transition-colors cursor-pointer">
                                {{ __('លិខិតស្នើផ្ទៃក្នុង') }}
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                                {{ __('លេខលិខិត') }}
                            </label>
                            <input type="text" x-model="form.letter_no" placeholder="001/26" class="eadms-input w-full text-sm font-khmer">
                        </div>
                        <div>
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                                {{ __('កូដសម្គាល់') }}
                            </label>
                            <input type="text" x-model="form.letter_code" placeholder="ល.ស.ន" class="eadms-input w-full text-sm font-khmer">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                                {{ __('ពាក្យគោរព') }}
                            </label>
                            <input type="text" x-model="form.salutation" placeholder="សូមគោរពជូន" class="eadms-input w-full text-sm font-khmer">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                                {{ __('គោរពជូន / អ្នកទទួល') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text" x-model="form.recipient" placeholder="ឯកឧត្តមរដ្ឋមន្ត្រី ក្រសួងការងារ..." class="eadms-input w-full text-sm font-khmer">
                        </div>
                    </div>

                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                            {{ __('តាមរយៈ (ស្រេចចិត្ត)') }}
                        </label>
                        <input type="text" x-model="form.via" placeholder="ឧ. អគ្គនាយកដ្ឋានអប់រំបណ្តុះបណ្តាលបច្ចេកទេស និងវិជ្ជាជីវៈ" class="eadms-input w-full text-sm font-khmer">
                    </div>

                    <div class="flex flex-wrap items-center gap-4">
                        <label class="inline-flex items-center gap-2 text-xs text-slate-700 dark:text-slate-300 font-khmer cursor-pointer select-none">
                            <input type="checkbox" x-model="form.show_title" class="w-4 h-4 accent-teal-600 rounded">
                            <span>{{ __('បង្ហាញចំណងជើងកណ្តាល «លិខិតស្នើ»') }}</span>
                        </label>
                        <div x-show="form.request_mode === 'internal'" x-cloak class="flex-1 min-w-[200px]">
                            <input type="text" x-model="form.approval_heading" placeholder="ចំណាររបស់ថ្នាក់ដឹកនាំ" class="eadms-input w-full text-xs font-khmer">
                        </div>
                    </div>
                </div>
            </x-card-container>

            {{-- 2. Subject & Dynamic References --}}
            <x-card-container class="studio-left-card" :title="__('២. កម្មវត្ថុ និងយោង (Subject & References)')" accent="blue">
                <div class="flex flex-col gap-4">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 font-khmer m-0">
                                {{ __('កម្មវត្ថុ') }} <span class="text-red-500">*</span>
                            </label>
                            <button type="button" x-on:click="toggleBold('subject', $refs.subjInput)"
                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded border border-slate-300 dark:border-slate-600 bg-slate-100 dark:bg-slate-700 text-xs font-bold text-slate-800 dark:text-slate-100 cursor-pointer">
                                <span class="font-serif">B</span><span class="font-khmer font-medium">{{ __('ដិត') }}</span>
                            </button>
                        </div>
                        <textarea x-ref="subjInput" x-model="form.subject" rows="2" class="eadms-input w-full text-sm font-khmer leading-relaxed"></textarea>
                    </div>

                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 font-khmer m-0">
                                {{ __('យោង (បញ្ជីឯកសារយោង)') }}
                            </label>
                            <button type="button" x-on:click="references.push('')"
                                    class="btn-outline text-xs py-1 px-2.5 inline-flex items-center gap-1 font-khmer cursor-pointer">
                                <i data-lucide="plus" class="w-3.5 h-3.5"></i>{{ __('បន្ថែមយោង') }}
                            </button>
                        </div>
                        <div class="flex flex-col gap-2">
                            <template x-for="(refItem, rIdx) in references" :key="'ref-' + rIdx">
                                <div class="flex items-center gap-2">
                                    <input type="text" x-model="references[rIdx]" placeholder="លិខិតលេខ... ចុះថ្ងៃទី..." class="eadms-input flex-1 text-xs font-khmer">
                                    <button type="button" x-on:click="references.splice(rIdx, 1)" class="p-2 text-red-500 hover:bg-red-50 dark:hover:bg-red-950/30 rounded-lg cursor-pointer">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </x-card-container>

            {{-- 3. Body & Request Paragraphs --}}
            <x-card-container class="studio-left-card" :title="__('៣. ខ្លឹមសារលិខិត (Body & Request)')" accent="gold">
                <div class="flex flex-col gap-3.5">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 font-khmer m-0">
                                {{ __('សេចក្តីផ្តើម / ខ្លឹមសារ (មួយបន្ទាត់មួយកថាខណ្ឌ)') }} <span class="text-red-500">*</span>
                            </label>
                            <div class="flex items-center gap-1.5">
                                <button type="button" x-on:click="toggleMuol('body_text', $refs.bodyInput)"
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded border border-teal-300 dark:border-teal-700 bg-teal-50 dark:bg-teal-900/40 text-xs font-bold text-teal-800 dark:text-teal-200 cursor-pointer"
                                        title="{{ __('អក្សរមូល (Khmer OS Muol Light 12pt) សម្រាប់តួនាទី/គោរមងារ') }}">
                                    <span class="font-serif">M</span><span class="font-khmer font-medium">{{ __('តួនាទី') }}</span>
                                </button>
                                <button type="button" x-on:click="toggleBold('body_text', $refs.bodyInput)"
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded border border-slate-300 dark:border-slate-600 bg-slate-100 dark:bg-slate-700 text-xs font-bold text-slate-800 dark:text-slate-100 cursor-pointer">
                                    <span class="font-serif">B</span><span class="font-khmer font-medium">{{ __('ដិត') }}</span>
                                </button>
                            </div>
                        </div>
                        <textarea x-ref="bodyInput" x-model="form.body_text" rows="4" class="eadms-input w-full text-sm font-khmer leading-relaxed"></textarea>
                    </div>

                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                            {{ __('កថាខណ្ឌសំណើសុំ (Request Paragraph)') }}
                        </label>
                        <textarea x-model="form.request_paragraph" rows="3" class="eadms-input w-full text-sm font-khmer leading-relaxed"></textarea>
                    </div>

                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                            {{ __('ពាក្យគួរសមបញ្ចប់ (Courtesy Closing)') }}
                        </label>
                        <input type="text" x-model="form.courtesy_closing" class="eadms-input w-full text-sm font-khmer">
                    </div>

                    <label class="inline-flex items-center gap-2 text-xs text-slate-700 dark:text-slate-300 font-khmer cursor-pointer select-none">
                        <input type="checkbox" x-model="form.auto_bold_quotes" class="w-4 h-4 accent-teal-600 rounded">
                        <span>{{ __('ដិតអក្សរក្នុងសញ្ញា “...” ដោយស្វ័យប្រវត្តិ') }}</span>
                    </label>
                </div>
            </x-card-container>

            {{-- 4. Dates, Signatory & Copy To --}}
            @include('templates.studio.partials.copy-signatory-card', ['cardNumber' => '៤', 'accent' => 'teal'])
        </div>

        {{-- RIGHT PANEL: LIVE A4 PREVIEW --}}
        <div class="w-full xl:w-[55%] flex flex-col gap-3 min-w-0">
            @include('templates.studio.partials.studio-action-bar')

            <form x-ref="exportForm" action="{{ route('document-templates.studio.request-letter.export-docx') }}" method="POST" class="hidden">
                @csrf
                <input type="hidden" name="request_mode" :value="form.request_mode">
                <input type="hidden" name="show_title" :value="form.show_title ? 1 : 0">
                <input type="hidden" name="letter_no" :value="form.letter_no">
                <input type="hidden" name="letter_code" :value="form.letter_code">
                <input type="hidden" name="salutation" :value="form.salutation">
                <input type="hidden" name="recipient" :value="form.recipient">
                <input type="hidden" name="via" :value="form.via">
                <input type="hidden" name="subject" :value="form.subject">
                <input type="hidden" name="references_json" :value="JSON.stringify(references)">
                <input type="hidden" name="body_text" :value="form.body_text">
                <input type="hidden" name="request_paragraph" :value="form.request_paragraph">
                <input type="hidden" name="courtesy_closing" :value="form.courtesy_closing">
                <input type="hidden" name="approval_heading" :value="form.approval_heading">
                <input type="hidden" name="lunar_date" :value="form.lunar_date">
                <input type="hidden" name="solar_date" :value="form.solar_date">
                <input type="hidden" name="signatory" :value="form.signatory">
                <input type="hidden" name="include_copy_to" :value="form.include_copy_to ? 1 : 0">
                <input type="hidden" name="copy_to_text" :value="form.copy_to_text">
                <input type="hidden" name="auto_bold_quotes" :value="form.auto_bold_quotes ? 1 : 0">
            </form>

            <div class="studio-preview-shell bg-slate-200/80 dark:bg-slate-900/90 p-2 sm:p-5 rounded-2xl border border-slate-300 dark:border-slate-700 overflow-x-auto max-h-[82vh] overflow-y-auto">
                <div class="studio-a4-sheet shadow-xl mx-auto studio-font-siemreap">
                    @include('templates.studio.partials.a4-header')

                    <template x-if="form.show_title">
                        <div class="text-center studio-font-muol mb-3" style="font-size: 14pt; line-height: 1.35;">លិខិតស្នើ</div>
                    </template>

                    {{-- Salutation & Recipient (12pt Muol Light, Line Spacing: Single, Centered) --}}
                    <div class="text-center studio-font-muol mb-3" style="font-size: 12pt; line-height: 1.35;">
                        <span x-text="(form.salutation || 'សូមគោរពជូន') + ' '"></span>
                        <span x-text="form.recipient"></span>
                    </div>

                    {{-- Optional Via (label 0cm, colon 2.0cm, content 2.5cm) --}}
                    <template x-if="form.via.trim() !== ''">
                        <div class="flex items-baseline mb-2" style="font-size: 12pt;">
                            <div class="w-[76px] sm:w-[2cm] shrink-0 studio-font-muol">តាមរយៈ</div>
                            <div class="w-[16px] sm:w-[0.5cm] shrink-0 text-center font-bold">៖</div>
                            <div class="flex-1 min-w-0 break-words" x-text="form.via.trim()"></div>
                        </div>
                    </template>

                    {{-- Subject & References (colons at 2.0cm, content at 2.5cm) --}}
                    <div class="flex flex-col gap-1.5 mb-3" style="font-size: 12pt;">
                        <div class="flex items-baseline">
                            <div class="w-[76px] sm:w-[2cm] shrink-0 studio-font-muol">កម្មវត្ថុ</div>
                            <div class="w-[16px] sm:w-[0.5cm] shrink-0 text-center font-bold">៖</div>
                            <div class="flex-1 min-w-0 break-words" x-html="renderRich(form.subject)"></div>
                        </div>

                        <template x-if="cleanReferences().length > 0">
                            <div class="flex items-baseline">
                                <div class="w-[76px] sm:w-[2cm] shrink-0 studio-font-muol">យោង</div>
                                <div class="w-[16px] sm:w-[0.5cm] shrink-0 text-center font-bold">៖</div>
                                <div class="flex-1 min-w-0 break-words flex flex-col gap-0.5">
                                    <template x-for="(refLine, rIdx) in cleanReferences()" :key="'pv-ref-' + rIdx">
                                        <div x-html="renderRich((refLine.startsWith('-') || refLine.startsWith('–')) ? refLine : '- ' + refLine)"></div>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- Body & Request Paragraphs (2.5cm First-Line Indent, Justify, 12pt Siemreap) --}}
                    <div class="flex flex-col gap-2 mb-3" style="font-size: 12pt;">
                        <template x-for="(para, pIdx) in bodyParagraphs()" :key="'bp-' + pIdx">
                            <p class="studio-indent-first text-justify m-0 break-words" x-html="renderRich(para)"></p>
                        </template>
                        <template x-if="form.request_paragraph.trim() !== ''">
                            <p class="studio-indent-first text-justify m-0 break-words" x-html="renderRich(form.request_paragraph)"></p>
                        </template>
                        <template x-if="form.courtesy_closing.trim() !== ''">
                            <p class="studio-indent-first text-justify m-0 break-words" x-html="renderRich(form.courtesy_closing)"></p>
                        </template>
                    </div>

                    @include('templates.studio.partials.a4-footer', ['supportApprovalBox' => true])
                </div>
            </div>
        </div>
    </div>

    @include('templates.studio.partials.save-eadms-modal', [
        'actionUrl' => route('document-templates.studio.request-letter.save-to-eadms'),
        'hiddenFields' => [
            'request_mode'      => 'form.request_mode',
            'show_title'        => 'form.show_title ? 1 : 0',
            'letter_no'         => 'form.letter_no',
            'letter_code'       => 'form.letter_code',
            'salutation'        => 'form.salutation',
            'recipient'         => 'form.recipient',
            'via'               => 'form.via',
            'subject'           => 'form.subject',
            'references_json'   => 'JSON.stringify(references)',
            'body_text'         => 'form.body_text',
            'request_paragraph' => 'form.request_paragraph',
            'courtesy_closing'  => 'form.courtesy_closing',
            'approval_heading'  => 'form.approval_heading',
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
function requestLetterStudio() {
    const utils = window.eadmsStudioUtils;
    return {
        form: {
            request_mode: 'external',
            show_title: false,
            letter_no: '001/26',
            letter_code: 'ល.ស.ន',
            salutation: 'សូមគោរពជូន',
            recipient: 'ឯកឧត្តមរដ្ឋមន្ត្រី ក្រសួងការងារ និងបណ្តុះបណ្តាលវិជ្ជាជីវៈ',
            via: '',
            subject: 'សំណើសុំគោលការណ៍អនុញ្ញាតរៀបចំវគ្គបណ្តុះបណ្តាលបច្ចេកទេសប្រចាំឆ្នាំ ២០២៦។',
            body_text: 'តបតាមកម្មវត្ថុ និងយោងខាងលើ ខ្ញុំបាទសូមគោរពជម្រាបជូន ^^ឯកឧត្តមរដ្ឋមន្ត្រី^^ មេត្តាជ្រាបថា វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង មានផែនការរៀបចំវគ្គបណ្តុះបណ្តាលជំនាញវិជ្ជាជីវៈជូនដល់សិក្ខាកាម និងមន្ត្រីបច្ចេកទេស។',
            request_paragraph: 'អាស្រ័យដូចបានគោរពជម្រាបជូនខាងលើ សូម ^^ឯកឧត្តមរដ្ឋមន្ត្រី^^ មេត្តាពិនិត្យ និងផ្តល់គោលការណ៍អនុញ្ញាតដោយសេចក្តីអនុគ្រោះ។',
            courtesy_closing: 'សូម ^^ឯកឧត្តមរដ្ឋមន្ត្រី^^ ទទួលនូវការគោរពដ៏ខ្ពង់ខ្ពស់អំពីខ្ញុំ។',
            approval_heading: 'ចំណាររបស់ថ្នាក់ដឹកនាំ',
            lunar_date: 'ថ្ងៃព្រហស្បតិ៍ ៩រោច ខែកត្តិក ឆ្នាំមមី អដ្ឋស័ក ព.ស. ២៥៧០',
            solar_date: @js($todaySolar),
            signatory: 'នាយកវិទ្យាស្ថាន',
            include_copy_to: false,
            copy_to_text: "អគ្គនាយកដ្ឋានអប់រំបណ្តុះបណ្តាលបច្ចេកទេស និងវិជ្ជាជីវៈ\nឯកសារ កាលប្បវត្តិ",
            auto_bold_quotes: true,
        },
        references: ['លិខិតលេខ ... ចុះថ្ងៃទី... ខែ... ឆ្នាំ២០២៦ របស់...'],
        saveModalOpen: false,
        saveMeta: {
            document_no: '',
            doc_title: '',
            category_id: @js((string) $defaultCategoryId),
            department_id: @js((string) $defaultDepartmentId),
            security_level: 'normal',
        },
        switchMode(mode) {
            this.form.request_mode = mode;
            if (mode === 'internal') {
                this.form.recipient = 'លោកនាយកវិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង';
                this.form.signatory = 'ប្រធានការិយាល័យរដ្ឋបាល';
            } else {
                this.form.recipient = 'ឯកឧត្តមរដ្ឋមន្ត្រី ក្រសួងការងារ និងបណ្តុះបណ្តាលវិជ្ជាជីវៈ';
                this.form.signatory = 'នាយកវិទ្យាស្ថាន';
            }
        },
        toggleBold(field, el) { utils.toggleBold(this.form, field, el); },
        toggleMuol(field, el) { utils.toggleMuol(this.form, field, el); },
        renderRich(text) { return utils.renderRichTextHtml(text, this.form.auto_bold_quotes, true); },
        cleanReferences() { return this.references.map(r => r.trim()).filter(Boolean); },
        bodyParagraphs() { return utils.splitLines(this.form.body_text); },
        normalizedCopyToLines() { return utils.normalizedCopyToLines(this.form.copy_to_text); },
        submitExportDocx() {
            if (!this.form.subject.trim() || !this.form.body_text.trim()) {
                alert(@js(__('សូមបំពេញកម្មវត្ថុ និងខ្លឹមសារលិខិតជាមុនសិន។')));
                return;
            }
            this.$refs.exportForm.submit();
        },
        openSaveModal() {
            if (!this.form.subject.trim() || !this.form.body_text.trim()) {
                alert(@js(__('សូមបំពេញកម្មវត្ថុ និងខ្លឹមសារលិខិតជាមុនសិន។')));
                return;
            }
            this.saveMeta.doc_title = 'លិខិតស្នើ — ' + this.form.subject.trim().slice(0, 120);
            this.saveModalOpen = true;
        },
    };
}
</script>
@endsection
