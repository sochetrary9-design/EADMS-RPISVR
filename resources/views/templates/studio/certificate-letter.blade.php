@extends('layouts.admin')

@section('title', __('Document Studio') . ' — ' . __('លិខិតបញ្ជាក់ (ល.ប.ជ)'))
@section('page-title', __('Document Studio'))
@section('breadcrumb', 'EADMS / ' . __('Document Templates') . ' / ' . __('លិខិតបញ្ជាក់'))

@section('content')
@include('templates.studio.partials.studio-styles')

<div x-data="certificateLetterStudio()" class="flex flex-col gap-5">

    <div class="studio-no-print">
        <x-page-header
            :title="__('ស្ទូឌីយ៉ូបង្កើតឯកសារ — លិខិតបញ្ជាក់ (ល.ប.ជ)')"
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

        {{-- LEFT PANEL --}}
        <div class="studio-no-print w-full xl:w-[45%] flex flex-col gap-5 min-w-0">

            <x-card-container class="studio-left-card" :title="__('១. ប្រភេទលិខិតបញ្ជាក់ និងក្បាលលិខិត')" accent="teal">
                <div class="flex flex-col gap-4">
                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                            {{ __('ជ្រើសរើសប្រភេទលិខិតបញ្ជាក់') }}
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <button type="button"
                                    x-on:click="switchCertMode('study')"
                                    :class="form.cert_mode === 'study' ? 'bg-teal-600 text-white border-teal-600' : 'bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700'"
                                    class="py-2 px-3 rounded-lg border text-xs font-bold font-khmer transition-colors cursor-pointer">
                                {{ __('បញ្ជាក់ការសិក្សា (សិស្ស/និស្សិត)') }}
                            </button>
                            <button type="button"
                                    x-on:click="switchCertMode('employment')"
                                    :class="form.cert_mode === 'employment' ? 'bg-teal-600 text-white border-teal-600' : 'bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700'"
                                    class="py-2 px-3 rounded-lg border text-xs font-bold font-khmer transition-colors cursor-pointer">
                                {{ __('បញ្ជាក់ការងារ (មន្ត្រី/គ្រូ)') }}
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">{{ __('លេខលិខិត') }}</label>
                            <input type="text" x-model="form.letter_no" placeholder="088/26" class="eadms-input w-full text-sm font-khmer">
                        </div>
                        <div>
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">{{ __('កូដសម្គាល់') }}</label>
                            <input type="text" x-model="form.letter_code" placeholder="ល.ប.ជ" class="eadms-input w-full text-sm font-khmer">
                        </div>
                    </div>

                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">{{ __('ចំណងជើងលិខិត') }}</label>
                        <input type="text" x-model="form.title_text" class="eadms-input w-full text-sm font-khmer">
                    </div>

                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">{{ __('ឃ្លាបញ្ជាក់បើកក្បាល') }}</label>
                        <input type="text" x-model="form.issuer_line" class="eadms-input w-full text-sm font-khmer">
                    </div>
                </div>
            </x-card-container>

            {{-- 2. Personal Information Key-Value Rows --}}
            <x-card-container class="studio-left-card" :title="__('២. ព័ត៌មានសាមីខ្លួន (តម្រឹមសញ្ញា ៖)')" accent="blue">
                <div class="flex flex-col gap-3">
                    <div x-show="form.cert_mode === 'employment'" x-cloak class="p-3 rounded-xl bg-teal-50/70 dark:bg-teal-950/30 border border-teal-200 dark:border-teal-800 flex flex-col gap-2">
                        <label class="text-xs font-bold text-teal-800 dark:text-teal-300 font-khmer">
                            {{ __('បំពេញទិន្នន័យរហ័សពីបញ្ជីមន្ត្រី/គ្រូ៖') }}
                        </label>
                        <select x-on:change="fillFromStaff($event.target.value); $event.target.value = ''" class="eadms-input w-full text-xs font-khmer">
                            <option value="">{{ __('-- ជ្រើសរើសមន្ត្រី ឬគ្រូបច្ចេកទេស --') }}</option>
                            @foreach($staffDirectory as $st)
                                <option value="{{ $st['user_id'] }}">{{ $st['honorific'] }} {{ $st['name'] }} ({{ $st['position'] ?: '—' }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs text-slate-500 font-khmer">{{ __('ជួរព័ត៌មានលម្អិត') }}</span>
                        <button type="button" x-on:click="fields.push({ label: '', value: '' })" class="btn-outline text-xs py-1 px-2.5 inline-flex items-center gap-1 font-khmer cursor-pointer">
                            <i data-lucide="plus" class="w-3.5 h-3.5"></i>{{ __('បន្ថែមជួរ') }}
                        </button>
                    </div>

                    <div class="flex flex-col gap-2">
                        <template x-for="(item, idx) in fields" :key="'pv-cf-' + idx">
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
                                <input type="text" x-model="item.label" placeholder="ចំណងជើង (ឧ. ភេទ)" class="eadms-input sm:col-span-5 text-xs font-khmer">
                                <input type="text" x-model="item.value" placeholder="តម្លៃបំពេញ" class="eadms-input sm:col-span-6 text-xs font-khmer">
                                <button type="button" x-on:click="fields.splice(idx, 1)" class="sm:col-span-1 p-2 text-red-500 hover:bg-red-50 dark:hover:bg-red-950/30 rounded-lg flex justify-center cursor-pointer">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                </button>
                            </div>
                        </template>
                    </div>

                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">{{ __('ឃ្លាបញ្ជាក់បញ្ចប់') }}</label>
                        <textarea x-model="form.closing_text" rows="2" class="eadms-input w-full text-sm font-khmer leading-relaxed"></textarea>
                    </div>
                </div>
            </x-card-container>

            @include('templates.studio.partials.copy-signatory-card', ['cardNumber' => '៣', 'accent' => 'gold'])
        </div>

        {{-- RIGHT PANEL: LIVE A4 PREVIEW --}}
        <div class="w-full xl:w-[55%] flex flex-col gap-3 min-w-0">
            @include('templates.studio.partials.studio-action-bar')

            <form x-ref="exportForm" action="{{ route('document-templates.studio.certificate-letter.export-docx') }}" method="POST" class="hidden">
                @csrf
                <input type="hidden" name="cert_mode" :value="form.cert_mode">
                <input type="hidden" name="letter_no" :value="form.letter_no">
                <input type="hidden" name="letter_code" :value="form.letter_code">
                <input type="hidden" name="title_text" :value="form.title_text">
                <input type="hidden" name="issuer_line" :value="form.issuer_line">
                <input type="hidden" name="fields_json" :value="JSON.stringify(fields)">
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
                    @include('templates.studio.partials.a4-header')

                    <div class="text-center studio-font-muol mb-4" style="font-size: 14pt; line-height: 1.35;" x-text="form.title_text.trim() || 'លិខិតបញ្ជាក់'"></div>

                    <p class="studio-indent-first text-justify mb-3 break-words" style="font-size: 12pt;" x-text="form.issuer_line.trim()"></p>

                    {{-- Aligned Key-Value Rows (12pt) --}}
                    <div class="pl-2 sm:pl-6 mb-4 flex flex-col gap-1.5" style="font-size: 12pt;">
                        <template x-for="(item, idx) in fields" :key="'pv-cf-' + idx">
                            <template x-if="(item.label || '').trim() !== ''">
                                <div class="flex flex-wrap sm:flex-nowrap items-baseline gap-x-2 gap-y-0.5">
                                    <div class="w-[175px] sm:w-[195px] shrink-0" x-text="'– ' + item.label.trim()"></div>
                                    <div class="w-[16px] text-center shrink-0 font-bold">៖</div>
                                    <div class="flex-1 min-w-[120px] break-words"
                                         :class="(idx === 0 || item.label.includes('នាមត្រកូល')) ? 'studio-font-muol' : ''"
                                         style="font-size: 12pt;"
                                         x-text="(item.value || '').trim() || '...........................'"></div>
                                </div>
                            </template>
                        </template>
                    </div>

                    <p class="studio-indent-first text-justify mb-3 break-words" style="font-size: 12pt;" x-text="form.closing_text.trim()"></p>

                    @include('templates.studio.partials.a4-footer')
                </div>
            </div>
        </div>
    </div>

    @include('templates.studio.partials.save-eadms-modal', [
        'actionUrl' => route('document-templates.studio.certificate-letter.save-to-eadms'),
        'hiddenFields' => [
            'cert_mode'        => 'form.cert_mode',
            'letter_no'        => 'form.letter_no',
            'letter_code'      => 'form.letter_code',
            'title_text'       => 'form.title_text',
            'issuer_line'      => 'form.issuer_line',
            'fields_json'      => 'JSON.stringify(fields)',
            'closing_text'     => 'form.closing_text',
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
function certificateLetterStudio() {
    const utils = window.eadmsStudioUtils;
    const directory = @json($staffDirectory);

    const studyTemplateFields = () => ([
        { label: 'នាមត្រកូល និងនាមខ្លួន', value: 'សុខ ដារ៉ា' },
        { label: 'ជាអក្សរឡាតាំង', value: 'SOK DARA' },
        { label: 'ភេទ', value: 'ប្រុស' },
        { label: 'ថ្ងៃខែឆ្នាំកំណើត', value: 'ថ្ងៃទី ០១ ខែ មករា ឆ្នាំ ២០០៥' },
        { label: 'កន្លែងកំណើត', value: 'ភូមិស្វាយរៀង សង្កាត់ស្វាយរៀង ក្រុងស្វាយរៀង ខេត្តស្វាយរៀង' },
        { label: 'ជំនាញ', value: 'បច្ចេកវិទ្យាព័ត៌មាន (Information Technology)' },
        { label: 'កម្រិតសិក្សា', value: 'បរិញ្ញាបត្ររង (Associate Degree)' },
        { label: 'ឆ្នាំសិក្សា', value: '២០២៥-២០២៦' },
    ]);

    const employmentTemplateFields = () => ([
        { label: 'នាមត្រកូល និងនាមខ្លួន', value: directory[0]?.name || 'សាន សុខបញ្ញា' },
        { label: 'ជាអក្សរឡាតាំង', value: 'SAN SOKPANHA' },
        { label: 'ភេទ', value: directory[0]?.gender || 'ប្រុស' },
        { label: 'ថ្ងៃខែឆ្នាំកំណើត', value: 'ថ្ងៃទី ១២ ខែ មីនា ឆ្នាំ ១៩៩២' },
        { label: 'កន្លែងកំណើត', value: 'ខេត្តស្វាយរៀង' },
        { label: 'មុខតំណែង', value: directory[0]?.position || 'គ្រូបច្ចេកទេស' },
        { label: 'ឋានន្តរស័ក្តិ / ក្របខណ្ឌ', value: 'មន្ត្រីរាជការក្របខណ្ឌ ក.៣' },
        { label: 'អង្គភាពបម្រើការងារ', value: directory[0]?.department || 'វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង' },
    ]);

    return {
        form: {
            cert_mode: 'study',
            letter_no: '088/26',
            letter_code: 'ល.ប.ជ',
            title_text: 'លិខិតបញ្ជាក់ការសិក្សា',
            issuer_line: 'នាយកវិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង សូមបញ្ជាក់ថា៖',
            closing_text: 'លិខិតបញ្ជាក់នេះ ត្រូវបានចេញជូនសាមីខ្លួន ដើម្បីយកទៅប្រើប្រាស់ជាផ្លូវការតាមដែលអាចប្រើបាន។',
            lunar_date: 'ថ្ងៃព្រហស្បតិ៍ ៩រោច ខែកត្តិក ឆ្នាំមមី អដ្ឋស័ក ព.ស. ២៥៧០',
            solar_date: @js($todaySolar),
            signatory: 'នាយកវិទ្យាស្ថាន',
            include_copy_to: false,
            copy_to_text: "សាមីខ្លួន\nឯកសារ កាលប្បវត្តិ",
            auto_bold_quotes: true,
        },
        fields: studyTemplateFields(),
        saveModalOpen: false,
        saveMeta: {
            document_no: '',
            doc_title: '',
            category_id: @js((string) $defaultCategoryId),
            department_id: @js((string) $defaultDepartmentId),
            security_level: 'normal',
        },
        switchCertMode(mode) {
            this.form.cert_mode = mode;
            if (mode === 'employment') {
                this.form.title_text = 'លិខិតបញ្ជាក់ការងារ';
                this.fields = employmentTemplateFields();
            } else {
                this.form.title_text = 'លិខិតបញ្ជាក់ការសិក្សា';
                this.fields = studyTemplateFields();
            }
        },
        fillFromStaff(userId) {
            if (!userId) return;
            const u = directory.find(item => String(item.user_id) === String(userId));
            if (!u) return;
            const mapVal = {
                'នាមត្រកូល និងនាមខ្លួន': u.name || '',
                'ភេទ': u.gender || '',
                'មុខតំណែង': u.position || '',
                'អង្គភាពបម្រើការងារ': u.department || 'វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង',
            };
            this.fields = this.fields.map(f => ({
                label: f.label,
                value: mapVal[f.label] !== undefined && mapVal[f.label] !== '' ? mapVal[f.label] : f.value,
            }));
        },
        normalizedCopyToLines() { return utils.normalizedCopyToLines(this.form.copy_to_text); },
        submitExportDocx() {
            if (!this.fields.some(f => (f.label || '').trim() !== '')) {
                alert(@js(__('សូមបញ្ចូលព័ត៌មានសាមីខ្លួនយ៉ាងតិច ១ ជួរ។')));
                return;
            }
            this.$refs.exportForm.submit();
        },
        openSaveModal() {
            const nameVal = (this.fields[0]?.value || '').trim();
            this.saveMeta.doc_title = (this.form.title_text.trim() || 'លិខិតបញ្ជាក់') + (nameVal ? ' — ' + nameVal : '');
            this.saveModalOpen = true;
        },
    };
}
</script>
@endsection
