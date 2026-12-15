@php
    $isEdit       = isset($category);
    $initialKh    = (string) old('category_name', $category->category_name ?? '');
    $initialEn    = (string) old('name_en', $category->name_en ?? '');
    $initialCode  = (string) old('code', $category->code ?? '');
    $initialColor = (string) old('color', $category->color ?? '#027658');
    $initialState = (string) old('is_active', isset($category) ? (int) $category->is_active : '1');
    $presets      = [
        ['hex' => '#027658', 'name' => 'Teal'],
        ['hex' => '#2563EB', 'name' => 'Royal Blue'],
        ['hex' => '#4F46E5', 'name' => 'Indigo'],
        ['hex' => '#D97706', 'name' => 'Amber'],
        ['hex' => '#E11D48', 'name' => 'Rose'],
        ['hex' => '#059669', 'name' => 'Emerald'],
        ['hex' => '#475569', 'name' => 'Slate'],
    ];
@endphp

<div x-data="{
        nameKh: @js($initialKh),
        nameEn: @js($initialEn),
        code: @js($initialCode),
        color: @js($initialColor),
        isActive: @js($initialState),
        presets: @js($presets),
     }"
     class="flex flex-col gap-6">

    {{-- ── Row 1: Khmer Name & English Name ── --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label class="block text-sm font-bold text-[#172554] dark:text-slate-100 mb-2 font-khmer">
                {{ __('ឈ្មោះប្រភេទឯកសារ (Khmer) *') }}
            </label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                    <i data-lucide="tag" class="w-4 h-4"></i>
                </span>
                <input type="text"
                       name="category_name"
                       x-model="nameKh"
                       required
                       placeholder="{{ __('ឧទាហរណ៍៖ លិខិតរដ្ឋបាល') }}"
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 text-sm font-khmer focus:outline-none focus:ring-2 focus:ring-[#027658]/20 focus:border-[#027658] transition @error('category_name') border-red-500 @enderror">
            </div>
            @error('category_name')
                <p class="text-red-500 text-xs mt-1.5 font-khmer">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-bold text-[#172554] dark:text-slate-100 mb-2 font-khmer">
                {{ __('Category Name (English)') }}
            </label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                    <i data-lucide="globe" class="w-4 h-4"></i>
                </span>
                <input type="text"
                       name="name_en"
                       x-model="nameEn"
                       placeholder="e.g. Administrative Document"
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 text-sm font-sans focus:outline-none focus:ring-2 focus:ring-[#027658]/20 focus:border-[#027658] transition @error('name_en') border-red-500 @enderror">
            </div>
            @error('name_en')
                <p class="text-red-500 text-xs mt-1.5 font-khmer">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- ── Row 2: Code & Curated Color Swatches ── --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-start">
        <div>
            <label class="block text-sm font-bold text-[#172554] dark:text-slate-100 mb-2 font-khmer">
                {{ __('លេខកូដ (Code)') }}
            </label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                    <i data-lucide="hash" class="w-4 h-4"></i>
                </span>
                <input type="text"
                       name="code"
                       x-model="code"
                       @input="code = code.toUpperCase()"
                       maxlength="20"
                       placeholder="{{ __('ឧទាហរណ៍៖ DOC') }}"
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 text-sm font-mono uppercase tracking-wider focus:outline-none focus:ring-2 focus:ring-[#027658]/20 focus:border-[#027658] transition @error('code') border-red-500 @enderror">
            </div>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5 font-khmer">
                {{ __('ឧទាហរណ៍៖ DOC, NOT, DEC (បម្លែងជាអក្សរធំដោយស្វ័យប្រវត្តិ)') }}
            </p>
            @error('code')
                <p class="text-red-500 text-xs mt-1 font-khmer">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-bold text-[#172554] dark:text-slate-100 mb-2 font-khmer">
                {{ __('ពណ៌សម្គាល់ (Color)') }}
            </label>
            <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/50 p-3 flex flex-wrap items-center justify-between gap-3">
                {{-- Swatch button + Hex Readout --}}
                <div class="flex items-center gap-2.5">
                    <label class="relative inline-flex items-center justify-center w-9 h-9 rounded-lg border border-slate-300 dark:border-slate-600 shadow-xs cursor-pointer overflow-hidden shrink-0"
                           :style="'background-color:' + color"
                           title="{{ __('ជ្រើសរើសពណ៌ផ្ទាល់ខ្លួន') }}">
                        <input type="color"
                               name="color"
                               x-model="color"
                               class="opacity-0 absolute inset-0 w-full h-full cursor-pointer">
                        <i data-lucide="pipette" class="w-4 h-4 text-white drop-shadow"></i>
                    </label>
                    <span class="px-2.5 py-1 rounded-md bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs font-mono font-bold text-slate-700 dark:text-slate-200 uppercase"
                          x-text="color.toUpperCase()"></span>
                </div>

                {{-- 7 Curated Preset Circles --}}
                <div class="flex items-center gap-2">
                    <template x-for="preset in presets" :key="preset.hex">
                        <button type="button"
                                @click="color = preset.hex"
                                :title="preset.name + ' (' + preset.hex + ')'"
                                :style="'background-color:' + preset.hex"
                                :class="color.toUpperCase() === preset.hex ? 'ring-2 ring-offset-2 ring-slate-700 dark:ring-white dark:ring-offset-slate-900 scale-110' : 'opacity-85 hover:opacity-100 hover:scale-105'"
                                class="w-6 h-6 rounded-full border border-white/80 dark:border-slate-800 shadow-xs transition cursor-pointer"></button>
                    </template>
                </div>
            </div>
            @error('color')
                <p class="text-red-500 text-xs mt-1 font-khmer">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- ── Row 3: Description + Segmented Status & Live Badge Preview ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
        <div class="lg:col-span-2 flex flex-col gap-5">
            <div>
                <label class="block text-sm font-bold text-[#172554] dark:text-slate-100 mb-2 font-khmer">
                    {{ __('ការពិពណ៌នា') }}
                </label>
                <textarea name="description"
                          rows="3"
                          placeholder="{{ __('ពិពណ៌នាអំពីប្រភេទឯកសារនេះ...') }}"
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 text-sm font-khmer focus:outline-none focus:ring-2 focus:ring-[#027658]/20 focus:border-[#027658] transition @error('description') border-red-500 @enderror">{{ old('description', $category->description ?? '') }}</textarea>
                @error('description')
                    <p class="text-red-500 text-xs mt-1 font-khmer">{{ $message }}</p>
                @enderror
            </div>

            {{-- Modern Segmented Status Toggle --}}
            <div>
                <label class="block text-sm font-bold text-[#172554] dark:text-slate-100 mb-2 font-khmer">
                    {{ __('ស្ថានភាព') }}
                </label>
                <div class="grid grid-cols-2 gap-2.5 max-w-md p-1.5 rounded-xl bg-slate-100 dark:bg-slate-900/70 border border-slate-200 dark:border-slate-700">
                    <label :class="isActive === '1'
                                ? 'bg-white dark:bg-slate-800 text-emerald-700 dark:text-emerald-300 shadow-xs border-emerald-200 dark:border-emerald-700'
                                : 'text-slate-600 dark:text-slate-400 border-transparent hover:text-slate-800'"
                           class="flex items-center justify-center gap-2 py-2.5 px-4 rounded-lg border text-sm font-semibold font-khmer cursor-pointer transition">
                        <input type="radio" name="is_active" value="1" x-model="isActive" class="sr-only">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                        <span>{{ __('សកម្ម (Active)') }}</span>
                    </label>

                    <label :class="isActive === '0'
                                ? 'bg-white dark:bg-slate-800 text-rose-700 dark:text-rose-300 shadow-xs border-rose-200 dark:border-rose-700'
                                : 'text-slate-600 dark:text-slate-400 border-transparent hover:text-slate-800'"
                           class="flex items-center justify-center gap-2 py-2.5 px-4 rounded-lg border text-sm font-semibold font-khmer cursor-pointer transition">
                        <input type="radio" name="is_active" value="0" x-model="isActive" class="sr-only">
                        <span class="w-2.5 h-2.5 rounded-full bg-slate-400 dark:bg-slate-500 shrink-0"></span>
                        <span>{{ __('អសកម្ម (Inactive)') }}</span>
                    </label>
                </div>
                @error('is_active')
                    <p class="text-red-500 text-xs mt-1 font-khmer">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Live Badge Preview Card --}}
        <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/50 p-4 flex flex-col gap-3">
            <div class="flex items-center justify-between gap-2 pb-2.5 border-b border-slate-200/80 dark:border-slate-700">
                <span class="text-xs font-bold uppercase tracking-wider text-[#172554] dark:text-slate-200 font-khmer flex items-center gap-1.5">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5 text-[#027658]"></i>
                    {{ __('ទិដ្ឋភាពសាកល្បង (Live Preview)') }}
                </span>
            </div>

            <p class="text-xs text-slate-500 dark:text-slate-400 font-khmer leading-relaxed m-0">
                {{ __('រូបរាងស្លាកប្រភេទឯកសារក្នុងតារាងឯកសារ៖') }}
            </p>

            <div class="rounded-lg bg-white dark:bg-slate-800 border border-slate-200/90 dark:border-slate-700 p-4 flex flex-col items-start gap-2.5 shadow-2xs">
                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold font-khmer border transition-colors"
                      :style="'background-color:' + color + '1A; border-color:' + color + '55; color:' + color">
                    <span class="w-2 h-2 rounded-full shrink-0" :style="'background-color:' + color"></span>
                    <span class="font-mono font-bold tracking-wide uppercase" x-text="(code || 'DOC')"></span>
                    <span>•</span>
                    <span x-text="nameKh.trim() !== '' ? nameKh : '{{ __('លិខិតរដ្ឋបាល') }}'"></span>
                </span>

                <p x-show="nameEn.trim() !== ''"
                   x-cloak
                   class="text-xs text-slate-500 dark:text-slate-400 font-sans m-0"
                   x-text="nameEn"></p>

                <div class="pt-1">
                    <span x-show="isActive === '1'"
                          class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[11px] font-semibold font-khmer bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-300 dark:border-emerald-800">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        {{ __('សកម្ម (Active)') }}
                    </span>
                    <span x-show="isActive === '0'"
                          x-cloak
                          class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[11px] font-semibold font-khmer bg-slate-100 text-slate-600 border border-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:border-slate-600">
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                        {{ __('អសកម្ម (Inactive)') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Polished Footer Action Bar ── --}}
    <div class="flex flex-wrap items-center justify-between gap-3 pt-5 mt-1 border-t border-slate-200/80 dark:border-slate-700">
        <a href="{{ route('categories.index') }}"
           class="btn-outline px-5 py-2.5 font-khmer inline-flex items-center gap-2">
            <i data-lucide="x" class="w-4 h-4"></i>
            {{ __('បោះបង់') }}
        </a>
        <button type="submit"
                class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[#027658] hover:bg-[#015e46] text-white text-sm font-semibold font-khmer shadow-sm hover:shadow-md transition-all cursor-pointer">
            <i data-lucide="save" class="w-4 h-4"></i>
            {{ $isEdit ? __('រក្សាទុកការកែប្រែ') : __('រក្សាទុកប្រភេទឯកសារ') }}
        </button>
    </div>

</div>
