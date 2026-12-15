@php
    $isEdit = isset($documentTemplate);
    $locale = app()->getLocale();

    $initialTitle = (string) old('title', $documentTemplate->title ?? '');
    $initialCatId = (string) old('category_id', $documentTemplate->category_id ?? '');
    $initialStudio = (string) old('studio_key', $documentTemplate->studio_key ?? '');
    $initialDesc  = (string) old('description', $documentTemplate->description ?? '');

    $categoryMeta = $categories->map(fn ($cat) => [
        'id'    => (string) $cat->category_id,
        'label' => $locale === 'en' && !empty($cat->name_en) ? $cat->name_en : $cat->category_name,
        'color' => $cat->color ?: '#027658',
    ])->values();

    $studioMeta = collect($studioBuilders)->map(function ($builder, $key) use ($locale) {
        $label = $locale === 'en' ? ($builder['label_en'] ?? $builder['label_km'] ?? $key) : ($builder['label_km'] ?? $key);
        $cleanTitle = trim((string) preg_replace('/\s*\(Studio\)\s*$/i', '', $label));
        return [
            'key'        => (string) $key,
            'label'      => $label . ' (Studio)',
            'cleanTitle' => $cleanTitle,
        ];
    })->values();
@endphp

<div x-data="{
        title: @js($initialTitle),
        categoryId: @js($initialCatId),
        studioKey: @js($initialStudio),
        description: @js($initialDesc),
        categories: @js($categoryMeta),
        studios: @js($studioMeta),
        get selectedCategory() {
            return this.categories.find(c => c.id === String(this.categoryId)) || null;
        },
        get selectedStudio() {
            return this.studios.find(s => s.key === String(this.studioKey)) || null;
        },
        onStudioChange() {
            if (this.title.trim() === '' && this.selectedStudio) {
                this.title = this.selectedStudio.cleanTitle;
            }
        }
     }"
     class="flex flex-col gap-6">

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

        {{-- ── Left Column: Form Fields (2/3 width) ── --}}
        <div class="lg:col-span-2 flex flex-col gap-5">

            {{-- Template Title --}}
            <div>
                <label class="block text-sm font-bold text-[#172554] dark:text-slate-100 mb-2 font-khmer">
                    {{ __('ចំណងជើងគំរូ *') }}
                </label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                        <i data-lucide="file-text" class="w-4 h-4"></i>
                    </span>
                    <input type="text"
                           name="title"
                           x-model="title"
                           required
                           placeholder="{{ __('ឧ. លិខិតបញ្ជាបេសកកម្ម ឬ ជ្រើសរើសពី Studio ខាងក្រោម') }}"
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 text-sm font-khmer focus:outline-none focus:ring-2 focus:ring-[#027658]/20 focus:border-[#027658] transition @error('title') border-red-500 @enderror">
                </div>
                @error('title')
                    <p class="text-red-500 text-xs mt-1.5 font-khmer">{{ $message }}</p>
                @enderror
            </div>

            {{-- Group & Studio Binding --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-bold text-[#172554] dark:text-slate-100 mb-2 font-khmer">
                        {{ __('ប្រភេទ / ក្រុមលិខិត') }}
                    </label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                            <i data-lucide="folder" class="w-4 h-4"></i>
                        </span>
                        <select name="category_id"
                                x-model="categoryId"
                                class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 text-sm font-khmer focus:outline-none focus:ring-2 focus:ring-[#027658]/20 focus:border-[#027658] transition @error('category_id') border-red-500 @enderror">
                            <option value="">{{ __('-- ផ្សេងៗ (Uncategorized) --') }}</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->category_id }}">
                                    {{ $locale === 'en' && !empty($cat->name_en) ? $cat->name_en : $cat->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('category_id')
                        <p class="text-red-500 text-xs mt-1.5 font-khmer">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-[#172554] dark:text-slate-100 mb-2 font-khmer">
                        {{ __('ភ្ជាប់ជាមួយ Document Studio') }}
                    </label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                            <i data-lucide="sparkles" class="w-4 h-4"></i>
                        </span>
                        <select name="studio_key"
                                x-model="studioKey"
                                @change="onStudioChange()"
                                class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 text-sm font-khmer focus:outline-none focus:ring-2 focus:ring-[#027658]/20 focus:border-[#027658] transition @error('studio_key') border-red-500 @enderror">
                            <option value="">{{ __('គ្មាន — ប្រើសម្រាប់រក្សាទុកធម្មតា') }}</option>
                            @foreach($studioBuilders as $key => $builder)
                                <option value="{{ $key }}">
                                    {{ ($locale === 'en' ? ($builder['label_en'] ?? $builder['label_km']) : ($builder['label_km'] ?? $key)) }} (Studio)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5 font-khmer">
                        {{ __('ជ្រើសរើស Studio ដើម្បីបំពេញចំណងជើងស្វ័យប្រវត្តិ (ប្រសិនបើទទេ)។') }}
                    </p>
                    @error('studio_key')
                        <p class="text-red-500 text-xs mt-1 font-khmer">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-sm font-bold text-[#172554] dark:text-slate-100 mb-2 font-khmer">
                    {{ __('ការពិពណ៌នា') }}
                </label>
                <div class="relative">
                    <span class="pointer-events-none absolute top-3 left-3.5 text-slate-400">
                        <i data-lucide="align-left" class="w-4 h-4"></i>
                    </span>
                    <textarea name="description"
                              x-model="description"
                              rows="3"
                              placeholder="{{ __('ពិពណ៌នាអំពីរបៀបប្រើប្រាស់គំរូឯកសារនេះ...') }}"
                              class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 text-sm font-khmer leading-relaxed focus:outline-none focus:ring-2 focus:ring-[#027658]/20 focus:border-[#027658] transition @error('description') border-red-500 @enderror"></textarea>
                </div>
                @error('description')
                    <p class="text-red-500 text-xs mt-1 font-khmer">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- ── Right Column: Live Template Card Preview (1/3 width) ── --}}
        <div class="lg:col-span-1 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/50 p-4 flex flex-col gap-3">
            <div class="flex items-center justify-between gap-2 pb-2 border-b border-slate-200/80 dark:border-slate-700">
                <span class="text-xs font-bold uppercase tracking-wider text-[#172554] dark:text-slate-200 font-khmer flex items-center gap-1.5">
                    <i data-lucide="eye" class="w-3.5 h-3.5 text-[#027658]"></i>
                    {{ __('ទិដ្ឋភាពសាកល្បង (Live Preview)') }}
                </span>
            </div>

            {{-- Binding Type Indicator Pill --}}
            <div>
                <span x-show="selectedStudio !== null"
                      x-cloak
                      class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-[#027658] border border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-300 dark:border-emerald-800">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#027658] dark:bg-emerald-400"></span>
                    <span>Studio <code>.docx</code> Auto-Generator</span>
                </span>
                <span x-show="selectedStudio === null"
                      class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600 border border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700">
                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                    <span>Standard Reference Template</span>
                </span>
            </div>

            {{-- Simulated Catalog Card --}}
            <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-4 shadow-xs flex flex-col gap-3">
                <div class="flex items-start justify-between gap-2">
                    <div :class="selectedStudio ? 'bg-emerald-50 text-[#027658] border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-300 dark:border-emerald-800' : 'bg-slate-100 text-slate-500 border-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:border-slate-600'"
                         class="w-10 h-10 rounded-xl border flex items-center justify-center shrink-0 transition-colors">
                        <i data-lucide="file-text" class="w-5 h-5"></i>
                    </div>

                    <template x-if="selectedCategory">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold font-khmer border"
                              :style="'background-color:' + selectedCategory.color + '14; border-color:' + selectedCategory.color + '44; color:' + selectedCategory.color">
                            <span class="w-1.5 h-1.5 rounded-full" :style="'background-color:' + selectedCategory.color"></span>
                            <span x-text="selectedCategory.label"></span>
                        </span>
                    </template>
                    <template x-if="!selectedCategory">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold font-khmer bg-slate-100 text-slate-600 border border-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:border-slate-600">
                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                            <span>{{ __('ឯកសារផ្សេងៗ') }}</span>
                        </span>
                    </template>
                </div>

                <div>
                    <h4 class="font-khmer-title text-base text-[#172554] dark:text-slate-100 leading-snug mb-1 break-words"
                        x-text="title.trim() !== '' ? title : '{{ __('ចំណងជើងគំរូឯកសារ') }}'"></h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400 font-khmer leading-relaxed m-0 line-clamp-3"
                       x-text="description.trim() !== '' ? description : '{{ __('មិនមានការពិពណ៌នាទេ') }}'"></p>
                </div>

                <div class="pt-3 border-t border-slate-100 dark:border-slate-700">
                    <div x-show="selectedStudio !== null"
                         x-cloak
                         class="w-full py-2 px-3 rounded-lg bg-[#027658] text-white text-xs font-semibold font-khmer text-center flex items-center justify-center gap-1.5">
                        <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                        <span>{{ __('បង្កើតឯកសារ (Studio)') }}</span>
                    </div>
                    <div x-show="selectedStudio === null"
                         class="w-full py-2 px-3 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-300 text-xs font-semibold font-khmer text-center">
                        {{ __('កំពុងរៀបចំ Studio...') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Executive Footer Action Bar ── --}}
    <div class="flex flex-wrap items-center justify-between gap-3 pt-5 border-t border-slate-200/80 dark:border-slate-700">
        <a href="{{ route('document-templates.index') }}"
           class="btn-outline font-khmer px-5 py-2.5 inline-flex items-center gap-2">
            <i data-lucide="x" class="w-4 h-4"></i>
            {{ __('បោះបង់') }}
        </a>
        <button type="submit"
                class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[#027658] hover:bg-[#015e46] text-white text-sm font-semibold font-khmer shadow-sm hover:shadow-md transition-all cursor-pointer">
            <i data-lucide="save" class="w-4 h-4"></i>
            {{ $isEdit ? __('រក្សាទុកការកែប្រែ') : __('រក្សាទុកគំរូឯកសារ') }}
        </button>
    </div>

</div>
