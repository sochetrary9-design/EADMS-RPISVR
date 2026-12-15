@if($canSaveToEadms)
<div x-show="saveModalOpen"
     x-cloak
     class="studio-no-print fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-3 sm:p-4"
     x-on:keydown.escape.window="saveModalOpen = false">
    <form action="{{ $actionUrl }}"
          method="POST"
          x-on:click.away="saveModalOpen = false"
          class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden">
        @csrf
        @foreach($hiddenFields as $fieldName => $alpineExpr)
            <input type="hidden" name="{{ $fieldName }}" :value="{{ $alpineExpr }}">
        @endforeach

        <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
            <h3 class="font-khmer-title font-bold text-base text-slate-900 dark:text-slate-100 m-0">
                {{ __('ចុះបញ្ជីឯកសារចូល EADMS') }}
            </h3>
            <button type="button" x-on:click="saveModalOpen = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <div class="p-5 flex flex-col gap-4">
            <div class="p-3 rounded-xl bg-teal-50 dark:bg-teal-950/40 border border-teal-200 dark:border-teal-800 text-xs text-teal-800 dark:text-teal-300 font-khmer">
                {{ __('ប្រព័ន្ធនឹងបង្កើតឯកសារ Word (.docx) ដោយស្វ័យប្រវត្តិ និងរក្សាទុកជាសេចក្តីព្រាង (Draft) ក្នុង EADMS។') }}
            </div>

            <div>
                <label class="form-label block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5 font-khmer">
                    {{ __('លេខចុះបញ្ជីឯកសារ EADMS (Document No)') }}
                </label>
                <input type="text"
                       name="document_no"
                       x-model="saveMeta.document_no"
                       placeholder="{{ __('ទុកទទេដើម្បីបង្កើតលេខស្វ័យប្រវត្តិ') }}"
                       class="eadms-input w-full text-sm font-khmer">
            </div>

            <div>
                <label class="form-label block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5 font-khmer">
                    {{ __('ចំណងជើងឯកសារ (Title)') }}
                </label>
                <input type="text"
                       name="doc_title"
                       x-model="saveMeta.doc_title"
                       required
                       class="eadms-input w-full text-sm font-khmer">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="form-label block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5 font-khmer">
                        {{ __('ប្រភេទឯកសារ (Category)') }} <span class="text-red-500">*</span>
                    </label>
                    <select name="category_id" x-model="saveMeta.category_id" required class="eadms-input w-full text-xs font-khmer">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->category_id }}">{{ $cat->category_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5 font-khmer">
                        {{ __('ការិយាល័យ / ដេប៉ាតឺម៉ង់') }} <span class="text-red-500">*</span>
                    </label>
                    <select name="department_id" x-model="saveMeta.department_id" required class="eadms-input w-full text-xs font-khmer">
                        @foreach($departments as $dept)
                            <option value="{{ $dept->department_id }}">{{ $dept->department_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="form-label block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5 font-khmer">
                    {{ __('កម្រិតសម្ងាត់ (Security Level)') }}
                </label>
                <select name="security_level" x-model="saveMeta.security_level" class="eadms-input w-full text-xs font-khmer">
                    <option value="normal">{{ __('ធម្មតា (Normal)') }}</option>
                    <option value="public">{{ __('សាធារណៈ (Public)') }}</option>
                    <option value="confidential">{{ __('សម្ងាត់ (Confidential)') }}</option>
                    <option value="secret">{{ __('សម្ងាត់បំផុត (Secret)') }}</option>
                </select>
            </div>
        </div>

        <div class="px-5 py-3.5 border-t border-slate-200 dark:border-slate-700 flex items-center justify-end gap-2 bg-slate-50 dark:bg-slate-800/70">
            <button type="button" x-on:click="saveModalOpen = false" class="btn-outline text-xs py-2 px-4 font-khmer cursor-pointer">
                {{ __('បោះបង់') }}
            </button>
            <button type="submit" class="btn-primary text-xs py-2 px-5 inline-flex items-center gap-1.5 font-khmer cursor-pointer">
                <i data-lucide="save" class="w-4 h-4"></i>
                {{ __('រក្សាទុកចូល EADMS') }}
            </button>
        </div>
    </form>
</div>
@endif
