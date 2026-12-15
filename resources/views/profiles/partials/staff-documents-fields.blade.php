@php
    $docTypes = \App\Models\StaffDocument::DOC_TYPES;
    $sectionTitle = $docSectionTitle ?? __('ឯកសារសន្លឹកប្រវត្តិរូប & ឯកសារយោង (Profile Sheets & Documents)');
    $uid = 'staff_docs_' . \Illuminate\Support\Str::random(6);
@endphp

<div x-data="{
        rows: [{ id: 1, type: 'cv_sheet', title: '', fileName: '' }],
        nextId: 2,
        addRow() {
            this.rows.push({ id: this.nextId++, type: 'cv_sheet', title: '', fileName: '' });
            this.$nextTick(() => { if (window.lucide) window.lucide.createIcons(); });
        },
        removeRow(index) {
            if (this.rows.length > 1) {
                this.rows.splice(index, 1);
            }
        }
    }"
    class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-800/40 p-4 sm:p-5 flex flex-col gap-4">

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h4 class="text-sm font-bold text-slate-900 dark:text-slate-100 font-khmer flex items-center gap-2">
                <i data-lucide="files" class="w-4 h-4 text-[#027658]"></i>
                {{ $sectionTitle }}
            </h4>
            <p class="text-xs text-slate-500 dark:text-slate-400 font-khmer mt-0.5">
                {{ __('គាំទ្រឯកសារ .pdf, .jpg, .jpeg, .png (ទំហំអតិបរមា 5MB ក្នុងមួយឯកសារ)') }}
            </p>
        </div>

        <button type="button"
                @click="addRow()"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold font-khmer bg-emerald-50 text-[#027658] hover:bg-emerald-100 dark:bg-emerald-900/30 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 transition cursor-pointer">
            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
            {{ __('បន្ថែមឯកសារផ្សេងទៀត') }}
        </button>
    </div>

    <div class="flex flex-col gap-3">
        <template x-for="(row, index) in rows" :key="row.id">
            <div class="bg-white dark:bg-slate-800 rounded-lg border border-slate-200 dark:border-slate-700 p-3.5 grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                <div class="md:col-span-4">
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 font-khmer mb-1.5">
                        {{ __('ប្រភេទឯកសារ') }}
                    </label>
                    <select name="doc_types[]" x-model="row.type" class="eadms-input w-full text-xs font-khmer py-2">
                        @foreach($docTypes as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-3">
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 font-khmer mb-1.5">
                        {{ __('ចំណងជើង (ស្រេចចិត្ត)') }}
                    </label>
                    <input type="text"
                           name="doc_titles[]"
                           x-model="row.title"
                           placeholder="{{ __('ឧ. សន្លឹកប្រវត្តិរូប ២០២៦') }}"
                           class="eadms-input w-full text-xs font-khmer py-2">
                </div>

                <div class="md:col-span-4">
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 font-khmer mb-1.5">
                        {{ __('ជ្រើសរើសឯកសារ (.pdf, .jpg, .png)') }}
                    </label>
                    <input type="file"
                           name="documents[]"
                           accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png"
                           @change="row.fileName = $event.target.files[0]?.name || ''"
                           class="block w-full text-xs text-slate-600 dark:text-slate-300 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-[#027658] hover:file:bg-teal-100 dark:file:bg-teal-900/40 dark:file:text-teal-300 cursor-pointer">
                </div>

                <div class="md:col-span-1 flex justify-end">
                    <button type="button"
                            x-show="rows.length > 1"
                            @click="removeRow(index)"
                            title="{{ __('ដកចេញ') }}"
                            class="inline-flex items-center justify-center w-9 h-9 rounded-lg text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/30 transition cursor-pointer">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </template>
    </div>
</div>
