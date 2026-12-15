@php
    $cardNumber = $cardNumber ?? '៤';
    $accent     = $accent ?? 'teal';
@endphp

<x-card-container class="studio-left-card" :title="__($cardNumber . '. កាលបរិច្ឆេទ ហត្ថលេខា និងចម្លងជូន')" :accent="$accent">
    <div class="flex flex-col gap-3.5">
        <div>
            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                {{ __('ថ្ងៃខែឆ្នាំចន្ទគតិ (Lunar Date)') }}
            </label>
            <input type="text"
                   x-model="form.lunar_date"
                   placeholder="ឧ. ថ្ងៃព្រហស្បតិ៍ ៩រោច ខែកត្តិក ឆ្នាំមមី អដ្ឋស័ក ព.ស. ២៥៧០"
                   class="eadms-input w-full text-sm font-khmer">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                    {{ __('ទីកន្លែង និងថ្ងៃសុរិយគតិ (Solar Date)') }}
                </label>
                <input type="text"
                       x-model="form.solar_date"
                       placeholder="ស្វាយរៀង ថ្ងៃទី... ខែ... ឆ្នាំ២០២៦"
                       class="eadms-input w-full text-sm font-khmer">
            </div>
            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                    <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 font-khmer m-0">
                        {{ __('អ្នកចុះហត្ថលេខា (Signatory)') }}
                    </label>
                    @if(!empty($signatoryPresets) && is_array($signatoryPresets))
                        <select x-on:change="if ($event.target.value) { form.signatory = $event.target.value; $event.target.value = ''; }"
                                class="eadms-input text-xs font-khmer py-1 px-2 max-w-[240px]">
                            <option value="">{{ __('-- ជ្រើសគំរូហត្ថលេខា --') }}</option>
                            @foreach($signatoryPresets as $preset)
                                <option value="{{ $preset }}">{{ $preset }}</option>
                            @endforeach
                        </select>
                    @endif
                </div>
                <input type="text"
                       x-model="form.signatory"
                       placeholder="{{ $signatoryPlaceholder ?? 'នាយកវិទ្យាស្ថាន' }}"
                       class="eadms-input w-full text-sm font-khmer">
            </div>
        </div>

        <div class="pt-2 border-t border-slate-200 dark:border-slate-700">
            <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-800 dark:text-slate-200 font-khmer cursor-pointer select-none mb-2">
                <input type="checkbox" x-model="form.include_copy_to" class="w-4 h-4 accent-teal-600 rounded">
                <span>{{ __('បង្ហាញផ្នែក «ចម្លងជូន៖» ខាងក្រោមឆ្វេង (ទំហំ 9pt)') }}</span>
            </label>

            <div x-show="form.include_copy_to" x-cloak>
                <textarea x-model="form.copy_to_text"
                          rows="3"
                          placeholder="មួយបន្ទាត់មួយស្ថាប័ន (នឹងបញ្ចប់ដោយ - ឯកសារ កាលប្បវត្តិ ដោយស្វ័យប្រវត្តិ)"
                          class="eadms-input w-full text-xs font-khmer leading-relaxed"></textarea>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 font-khmer mt-1 m-0">
                    {{ __('ប្រព័ន្ធនឹងធានាបន្ថែម "- ឯកសារ កាលប្បវត្តិ" នៅខាងចុងដោយស្វ័យប្រវត្តិ។') }}
                </p>
            </div>
        </div>
    </div>
</x-card-container>
