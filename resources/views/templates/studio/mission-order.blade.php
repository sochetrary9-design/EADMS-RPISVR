@extends('layouts.admin')

@section('title', __('Document Studio') . ' — ' . __('លិខិតបញ្ជាបេសកកម្ម (ល.ប.ប)'))
@section('page-title', __('Document Studio'))
@section('breadcrumb', 'EADMS / ' . __('Document Templates') . ' / ' . __('លិខិតបញ្ជាបេសកកម្ម'))

@section('content')
@include('templates.studio.partials.studio-styles')

<div x-data="missionOrderStudio()" class="flex flex-col gap-5">

    <div class="studio-no-print">
        <x-page-header
            :title="__('ស្ទូឌីយ៉ូបង្កើតឯកសារ — លិខិតបញ្ជាបេសកកម្ម (ល.ប.ប)')"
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

            <x-card-container class="studio-left-card" :title="__('១. ព័ត៌មានក្បាលលិខិត និងយោង')" accent="teal">
                <div class="flex flex-col gap-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">{{ __('លេខលិខិត') }}</label>
                            <input type="text" x-model="form.letter_no" placeholder="024/26" class="eadms-input w-full text-sm font-khmer">
                        </div>
                        <div>
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">{{ __('កូដសម្គាល់') }}</label>
                            <input type="text" x-model="form.letter_code" placeholder="ល.ប.ប" class="eadms-input w-full text-sm font-khmer">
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
                            <template x-for="(refItem, rIdx) in references" :key="'mref-' + rIdx">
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

            <x-card-container class="studio-left-card" :title="__('២. ខ្លឹមសារបញ្ជាបេសកកម្ម')" accent="blue">
                <div class="flex flex-col gap-3.5">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 font-khmer m-0">
                                {{ __('សេចក្តីចាត់តាំងបេសកកម្ម') }} <span class="text-red-500">*</span>
                            </label>
                            <div class="flex items-center gap-1.5">
                                <button type="button" x-on:click="toggleMuol('mission_text', $refs.mTextInput)"
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded border border-teal-300 dark:border-teal-700 bg-teal-50 dark:bg-teal-900/40 text-xs font-bold text-teal-800 dark:text-teal-200 cursor-pointer"
                                        title="{{ __('អក្សរមូល (Khmer OS Muol Light 12pt) សម្រាប់តួនាទី/គោរមងារ') }}">
                                    <span class="font-serif">M</span><span class="font-khmer font-medium">{{ __('តួនាទី') }}</span>
                                </button>
                                <button type="button" x-on:click="toggleBold('mission_text', $refs.mTextInput)"
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded border border-slate-300 dark:border-slate-600 bg-slate-100 dark:bg-slate-700 text-xs font-bold text-slate-800 dark:text-slate-100 cursor-pointer">
                                    <span class="font-serif">B</span><span class="font-khmer font-medium">{{ __('ដិត') }}</span>
                                </button>
                            </div>
                        </div>
                        <textarea x-ref="mTextInput" x-model="form.mission_text" rows="4" class="eadms-input w-full text-sm font-khmer leading-relaxed"></textarea>
                    </div>

                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">{{ __('សំណូមពរគាំទ្រពីអង្គភាពមានសមត្ថកិច្ច') }}</label>
                        <textarea x-model="form.closing_text" rows="2" class="eadms-input w-full text-sm font-khmer leading-relaxed"></textarea>
                    </div>

                    <label class="inline-flex items-center gap-2 text-xs text-slate-700 dark:text-slate-300 font-khmer cursor-pointer select-none">
                        <input type="checkbox" x-model="form.auto_bold_quotes" class="w-4 h-4 accent-teal-600 rounded">
                        <span>{{ __('ដិតអក្សរក្នុងសញ្ញា “...” ដោយស្វ័យប្រវត្តិ') }}</span>
                    </label>
                </div>
            </x-card-container>

            <x-card-container class="studio-left-card" :title="__('៣. បញ្ជីមន្ត្រីចុះបេសកកម្ម')" accent="gold">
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

                    <div class="flex flex-col gap-2.5 max-h-[380px] overflow-y-auto pr-1">
                        <template x-if="staff.length === 0">
                            <div class="p-4 text-center rounded-xl border border-dashed border-slate-300 dark:border-slate-600 text-slate-500 text-xs font-khmer">
                                {{ __('មិនទាន់មានមន្ត្រីក្នុងបញ្ជីទេ។') }}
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
                                    <select x-model="person.honorific" class="eadms-input sm:col-span-4 text-xs font-khmer">
                                        <option value="លោក">លោក</option>
                                        <option value="លោកស្រី">លោកស្រី</option>
                                        <option value="កញ្ញា">កញ្ញា</option>
                                        <option value="ឯកឧត្តម">ឯកឧត្តម</option>
                                        <option value="លោកជំទាវ">លោកជំទាវ</option>
                                    </select>
                                    <input type="text" x-model="person.name" placeholder="គោត្តនាម និងនាម" class="eadms-input sm:col-span-8 text-xs font-khmer">
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    <input type="text" x-model="person.position" placeholder="តួនាទី" class="eadms-input text-xs font-khmer">
                                    <input type="text" x-model="person.department" placeholder="អង្គភាព / ដេប៉ាតឺម៉ង់" class="eadms-input text-xs font-khmer">
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </x-card-container>

            @include('templates.studio.partials.copy-signatory-card', ['cardNumber' => '៤', 'accent' => 'teal'])
        </div>

        {{-- RIGHT PANEL: LIVE A4 PREVIEW --}}
        <div class="w-full xl:w-[55%] flex flex-col gap-3 min-w-0">
            @include('templates.studio.partials.studio-action-bar')

            <form x-ref="exportForm" action="{{ route('document-templates.studio.mission-order.export-docx') }}" method="POST" class="hidden">
                @csrf
                <input type="hidden" name="letter_no" :value="form.letter_no">
                <input type="hidden" name="letter_code" :value="form.letter_code">
                <input type="hidden" name="references_json" :value="JSON.stringify(references)">
                <input type="hidden" name="mission_text" :value="form.mission_text">
                <input type="hidden" name="staff_json" :value="JSON.stringify(staff)">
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

                    <div class="text-center studio-font-muol mb-3" style="font-size: 14pt; line-height: 1.35;">លិខិតបញ្ជាបេសកកម្ម</div>

                    {{-- References (colon at 2.0cm, content at 2.5cm) --}}
                    <template x-if="cleanReferences().length > 0">
                        <div class="flex items-baseline mb-3" style="font-size: 12pt;">
                            <div class="w-[76px] sm:w-[2cm] shrink-0 studio-font-muol">យោង</div>
                            <div class="w-[16px] sm:w-[0.5cm] shrink-0 text-center font-bold">៖</div>
                            <div class="flex-1 min-w-0 break-words flex flex-col gap-0.5">
                                <template x-for="(refLine, rIdx) in cleanReferences()" :key="'pv-mref-' + rIdx">
                                    <div x-html="renderRich((refLine.startsWith('-') || refLine.startsWith('–')) ? refLine : '- ' + refLine)"></div>
                                </template>
                            </div>
                        </div>
                    </template>

                    {{-- Mission Text (2.5cm indent, Justify, 12pt) --}}
                    <p class="studio-indent-first text-justify mb-3 break-words" style="font-size: 12pt;" x-html="renderRich(form.mission_text)"></p>

                    {{-- Staff List --}}
                    <div class="pl-2 sm:pl-6 mb-3 flex flex-col gap-1" style="font-size: 12pt;">
                        <template x-for="(person, idx) in staff" :key="'pv-mis-' + person._uid">
                            <div class="flex flex-col sm:flex-row sm:items-baseline gap-0.5 sm:gap-2">
                                <div class="w-full sm:w-[225px] shrink-0 min-w-0 break-words">
                                    <span x-text="toKhmerNum(idx + 1) + '. ' + (splitStaffName(person).honorific ? splitStaffName(person).honorific + ' ' : '')"></span><span class="studio-font-muol" style="font-size: 12pt;" x-text="splitStaffName(person).name"></span>
                                </div>
                                <div class="flex-1 min-w-0 break-words pl-4 sm:pl-0" x-text="formatPosDept(person)"></div>
                            </div>
                        </template>
                    </div>

                    {{-- Authority Support Closing (2.5cm indent, Justify, 12pt) --}}
                    <template x-if="form.closing_text.trim() !== ''">
                        <p class="studio-indent-first text-justify mb-2 break-words" style="font-size: 12pt;" x-html="renderRich(form.closing_text)"></p>
                    </template>

                    @include('templates.studio.partials.a4-footer')
                </div>
            </div>
        </div>
    </div>

    @include('templates.studio.partials.staff-picker-modal')
    @include('templates.studio.partials.save-eadms-modal', [
        'actionUrl' => route('document-templates.studio.mission-order.save-to-eadms'),
        'hiddenFields' => [
            'letter_no'        => 'form.letter_no',
            'letter_code'      => 'form.letter_code',
            'references_json'  => 'JSON.stringify(references)',
            'mission_text'     => 'form.mission_text',
            'staff_json'       => 'JSON.stringify(staff)',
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
function missionOrderStudio() {
    const utils = window.eadmsStudioUtils;
    const directory = @json($staffDirectory);
    const initialStaff = directory.slice(0, 2).map((u, i) => ({
        _uid: i + 1,
        honorific: u.honorific || 'លោក',
        name: u.name || '',
        position: u.position || '',
        department: u.department || '',
    }));
    const pickerMixin = utils.createPickerMethods(directory, 'staff');
    pickerMixin.uidCounter = initialStaff.length + 10;

    return {
        ...pickerMixin,
        staff: initialStaff,
        references: ['លិខិតអញ្ជើញលេខ ... ចុះថ្ងៃទី... ខែ... ឆ្នាំ២០២៦ របស់...'],
        form: {
            letter_no: '024/26',
            letter_code: 'ល.ប.ប',
            mission_text: 'ត្រូវបានចាត់តាំងមន្ត្រីឱ្យទៅបំពេញបេសកកម្មនៅ រាជធានីភ្នំពេញ ដើម្បីចូលរួមកិច្ចប្រជុំបច្ចេកទេស និងពិនិត្យវឌ្ឍនភាពកម្មវិធីសិក្សា ចាប់ពីថ្ងៃទី ១៥ ខែធ្នូ ដល់ថ្ងៃទី ១៧ ខែធ្នូ ឆ្នាំ២០២៦ ដូចមានរាយនាមខាងក្រោម៖',
            closing_text: 'សូមបណ្តាអង្គភាពមានសមត្ថកិច្ច មេត្តាទទួលស្គាល់ ជួយសម្រួល និងផ្តល់ការគាំទ្រចាំបាច់នានាដល់មន្ត្រីខាងលើ ដើម្បីបំពេញបេសកកម្មឱ្យទទួលបានជោគជ័យ។',
            lunar_date: 'ថ្ងៃព្រហស្បតិ៍ ៩រោច ខែកត្តិក ឆ្នាំមមី អដ្ឋស័ក ព.ស. ២៥៧០',
            solar_date: @js($todaySolar),
            signatory: 'នាយកវិទ្យាស្ថាន',
            include_copy_to: false,
            copy_to_text: "សាមីខ្លួន\nការិយាល័យរដ្ឋបាល\nឯកសារ កាលប្បវត្តិ",
            auto_bold_quotes: true,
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
        splitStaffName(p) { return utils.splitStaffName(p); },
        toggleBold(field, el) { utils.toggleBold(this.form, field, el); },
        toggleMuol(field, el) { utils.toggleMuol(this.form, field, el); },
        renderRich(text) { return utils.renderRichTextHtml(text, this.form.auto_bold_quotes, true); },
        cleanReferences() { return this.references.map(r => r.trim()).filter(Boolean); },
        normalizedCopyToLines() { return utils.normalizedCopyToLines(this.form.copy_to_text); },
        formatPosDept(p) {
            const pos = (p.position || '').trim();
            const dept = (p.department || '').trim();
            if (pos && dept && !pos.includes(dept)) return `${pos} — ${dept}`;
            return pos || dept || '—';
        },
        validateStaff() {
            return this.staff.some(s => (s.name || '').trim() !== '');
        },
        submitExportDocx() {
            if (!this.form.mission_text.trim() || !this.validateStaff()) {
                alert(@js(__('សូមបំពេញខ្លឹមសារបេសកកម្ម និងជ្រើសរើសមន្ត្រីយ៉ាងតិច ១ នាក់។')));
                return;
            }
            this.$refs.exportForm.submit();
        },
        openSaveModal() {
            if (!this.form.mission_text.trim() || !this.validateStaff()) {
                alert(@js(__('សូមបំពេញខ្លឹមសារបេសកកម្ម និងជ្រើសរើសមន្ត្រីយ៉ាងតិច ១ នាក់។')));
                return;
            }
            this.saveMeta.doc_title = 'លិខិតបញ្ជាបេសកកម្ម — ' + this.form.mission_text.trim().slice(0, 120);
            this.saveModalOpen = true;
        },
    };
}
</script>
@endsection
