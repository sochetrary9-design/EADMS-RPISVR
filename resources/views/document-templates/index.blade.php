@extends('layouts.admin')

@section('title', __('Document Templates'))
@section('page-title', __('Document Templates'))
@section('breadcrumb', 'EADMS / ' . __('Document Templates'))

@section('content')
@php
    $templateItemsMeta = $templates->map(function ($t) {
        return [
            'id'           => $t->id,
            'category_key' => $t->category_id ? 'cat-' . $t->category_id : 'uncategorized',
            'title'        => mb_strtolower((string) $t->title),
            'description'  => mb_strtolower((string) ($t->description ?? '')),
        ];
    })->values();
@endphp

<style>
    .templates-index-page .font-khmer-title {
        font-weight: 400 !important;
    }
</style>

<div class="templates-index-page flex flex-col gap-6"
     x-data="templatesCatalog(@js($templateItemsMeta))">

    {{-- ── Page Header with Studio Quick-Launch Dropdown ─────────────── --}}
    <x-page-header :title="__('Document Templates')">
        <x-slot:subtitle>
            {{ __('សរុប') }}
            <span class="font-semibold text-slate-700 dark:text-slate-300">{{ $templates->count() }}</span>
            {{ __('គំរូឯកសារត្រូវបានរកឃើញ') }}
        </x-slot:subtitle>

        <x-slot:actions>
            <div class="flex flex-wrap items-center gap-2.5">
                @if(count($studioRegistry) > 0)
                <div class="relative" x-data="{ studioOpen: false }">
                    <button type="button"
                            x-on:click="studioOpen = !studioOpen"
                            x-on:click.away="studioOpen = false"
                            class="btn-outline font-khmer inline-flex items-center gap-2 shadow-sm hover:shadow transition-all border-teal-500/50 text-teal-700 dark:text-teal-300 bg-teal-50/70 dark:bg-teal-950/40 hover:bg-teal-100 dark:hover:bg-teal-900/50 cursor-pointer">
                        <i data-lucide="sparkles" class="w-4 h-4"></i>
                        <span>{{ __('បង្កើតឯកសារ (Studio)') }}</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform" :class="studioOpen ? 'rotate-180' : ''"></i>
                    </button>

                    <div x-show="studioOpen"
                         x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="absolute right-0 mt-2 w-72 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl py-2 z-30">
                        <div class="px-3.5 py-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 font-khmer">
                            {{ __('ជ្រើសរើសគំរូ Studio') }}
                        </div>
                        @foreach($studioRegistry as $key => $entry)
                            <a href="{{ route($entry['route']) }}"
                               class="flex items-center gap-2.5 px-3.5 py-2.5 text-sm font-khmer text-slate-700 dark:text-slate-200 hover:bg-teal-50 dark:hover:bg-teal-950/40 hover:text-teal-700 dark:hover:text-teal-300 transition-colors">
                                <i data-lucide="file-plus-2" class="w-4 h-4 text-teal-600 dark:text-teal-400 shrink-0"></i>
                                <span class="truncate">{{ app()->getLocale() === 'en' ? ($entry['label_en'] ?? $entry['label_km']) : ($entry['label_km'] ?? $key) }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
                @endif

                <a href="{{ route('document-templates.create') }}" class="btn-primary font-khmer inline-flex items-center gap-2 shadow-sm hover:shadow transition-all">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    {{ __('បញ្ចូលគំរូថ្មី') }}
                </a>
            </div>
        </x-slot:actions>
    </x-page-header>

    @if($templates->count() > 0)
        {{-- ── Toolbar: Instant Search & Category Filter Tabs ─────────── --}}
        <div class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl p-4 shadow-sm flex flex-col gap-4">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                <div class="relative flex-1 max-w-md">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="text"
                           x-model="search"
                           placeholder="{{ __('ស្វែងរកគំរូឯកសារ...') }}"
                           class="eadms-input w-full pl-10 pr-9 py-2 text-sm font-khmer dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600">
                    <button type="button"
                            x-show="search.length > 0"
                            x-cloak
                            x-on:click="search = ''"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>

                <div class="text-xs font-khmer text-slate-500 dark:text-slate-400">
                    {{ __('កំពុងបង្ហាញ') }}
                    <span class="font-bold text-slate-800 dark:text-slate-200" x-text="visibleCount()"></span>
                    / {{ $templates->count() }} {{ __('គំរូ') }}
                </div>
            </div>

            {{-- Category Filter Pills --}}
            <div class="flex flex-wrap items-center gap-2">
                <button type="button"
                        x-on:click="activeCategory = 'all'"
                        :class="activeCategory === 'all'
                            ? 'bg-teal-600 text-white border-teal-600 shadow-xs'
                            : 'bg-slate-100 dark:bg-slate-700/60 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-600 hover:bg-slate-200 dark:hover:bg-slate-700'"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold font-khmer border transition-colors cursor-pointer">
                    <span>{{ __('ទាំងអស់') }}</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[11px]"
                          :class="activeCategory === 'all' ? 'bg-white/20 text-white' : 'bg-slate-200 dark:bg-slate-600 text-slate-700 dark:text-slate-200'">
                        {{ $templates->count() }}
                    </span>
                </button>

                @foreach($categoriesById as $catTab)
                    <button type="button"
                            x-on:click="activeCategory = '{{ $catTab['key'] }}'"
                            :class="activeCategory === '{{ $catTab['key'] }}'
                                ? 'bg-teal-600 text-white border-teal-600 shadow-xs'
                                : 'bg-slate-100 dark:bg-slate-700/60 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-600 hover:bg-slate-200 dark:hover:bg-slate-700'"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold font-khmer border transition-colors cursor-pointer">
                        <span class="w-2 h-2 rounded-full shrink-0" style="background-color: {{ $catTab['color'] }};"></span>
                        <span>{{ app()->getLocale() === 'en' ? $catTab['name_en'] : $catTab['name_km'] }}</span>
                        <span class="px-1.5 py-0.5 rounded-full text-[11px]"
                              :class="activeCategory === '{{ $catTab['key'] }}' ? 'bg-white/20 text-white' : 'bg-slate-200 dark:bg-slate-600 text-slate-700 dark:text-slate-200'">
                            {{ $catTab['count'] }}
                        </span>
                    </button>
                @endforeach

                @if($uncategorizedCount > 0)
                    <button type="button"
                            x-on:click="activeCategory = 'uncategorized'"
                            :class="activeCategory === 'uncategorized'
                                ? 'bg-teal-600 text-white border-teal-600 shadow-xs'
                                : 'bg-slate-100 dark:bg-slate-700/60 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-600 hover:bg-slate-200 dark:hover:bg-slate-700'"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold font-khmer border transition-colors cursor-pointer">
                        <span>{{ __('ផ្សេងៗ') }}</span>
                        <span class="px-1.5 py-0.5 rounded-full text-[11px]"
                              :class="activeCategory === 'uncategorized' ? 'bg-white/20 text-white' : 'bg-slate-200 dark:bg-slate-600 text-slate-700 dark:text-slate-200'">
                            {{ $uncategorizedCount }}
                        </span>
                    </button>
                @endif
            </div>
        </div>

        {{-- ── Mode A: Grouped Category Sections (when All + no search) ── --}}
        <div x-show="isGroupedMode()" class="flex flex-col gap-8">
            @foreach($categoriesById as $catGroup)
                @php
                    $groupTemplates = $templates->where('category_id', $catGroup['id']);
                @endphp
                <section class="flex flex-col gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0"
                             style="background-color: {{ $catGroup['color'] }}18; color: {{ $catGroup['color'] }};">
                            <i data-lucide="folder" class="w-4 h-4"></i>
                        </div>
                        <h2 class="font-khmer-title font-normal text-lg text-slate-800 dark:text-slate-100 m-0">
                            {{ app()->getLocale() === 'en' ? $catGroup['name_en'] : $catGroup['name_km'] }}
                        </h2>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-200/80 dark:bg-slate-700 text-slate-700 dark:text-slate-300 font-mono">
                            {{ $catGroup['count'] }}
                        </span>
                        <div class="flex-1 h-px bg-slate-200 dark:bg-slate-700/80"></div>
                    </div>

                    <div class="w-full grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                        @foreach($groupTemplates as $template)
                            @include('document-templates.partials.template-card', ['template' => $template])
                        @endforeach
                    </div>
                </section>
            @endforeach

            @if($uncategorizedCount > 0)
                @php
                    $uncatTemplates = $templates->filter(fn ($t) => $t->category_id === null);
                @endphp
                <section class="flex flex-col gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 shrink-0">
                            <i data-lucide="folder-open" class="w-4 h-4"></i>
                        </div>
                        <h2 class="font-khmer-title font-normal text-lg text-slate-800 dark:text-slate-100 m-0">
                            {{ __('ផ្សេងៗ') }}
                        </h2>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-200/80 dark:bg-slate-700 text-slate-700 dark:text-slate-300 font-mono">
                            {{ $uncategorizedCount }}
                        </span>
                        <div class="flex-1 h-px bg-slate-200 dark:bg-slate-700/80"></div>
                    </div>

                    <div class="w-full grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                        @foreach($uncatTemplates as $template)
                            @include('document-templates.partials.template-card', ['template' => $template])
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        {{-- ── Mode B: Filtered / Search Flat Responsive Grid ───────────── --}}
        <div x-show="!isGroupedMode()" x-cloak>
            <div class="w-full grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5" x-show="visibleCount() > 0">
                @foreach($templates as $template)
                    <div x-show="matchesCard({{ $template->id }})" class="h-full">
                        @include('document-templates.partials.template-card', ['template' => $template])
                    </div>
                @endforeach
            </div>

            <div x-show="visibleCount() === 0"
                 class="stat-card p-10 text-center bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700">
                <i data-lucide="search-x" class="w-10 h-10 text-slate-400 mx-auto mb-3"></i>
                <p class="font-khmer text-sm text-slate-600 dark:text-slate-300 m-0">
                    {{ __('រកមិនឃើញគំរូឯកសារដែលត្រូវនឹងការស្វែងរកទេ។') }}
                </p>
            </div>
        </div>
    @else
        <div class="stat-card p-12 text-center bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700">
            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-slate-100 dark:bg-slate-700/50 flex items-center justify-center text-slate-400 dark:text-slate-500">
                <i data-lucide="folder-open" class="w-8 h-8"></i>
            </div>
            <h3 class="font-khmer-title text-lg font-normal text-slate-900 dark:text-slate-100">{{ __('No document templates yet') }}</h3>
            <p class="text-slate-600 dark:text-slate-400 font-khmer text-sm mt-1 max-w-md mx-auto">{{ __('Please click "Add New Template" to get started.') }}</p>
            <a href="{{ route('document-templates.create') }}" class="inline-block mt-4 text-teal-600 dark:text-teal-400 font-semibold hover:underline font-khmer text-base">
                {{ __('+ បញ្ចូលគំរូថ្មី') }}
            </a>
        </div>
    @endif
</div>

<script>
function templatesCatalog(items) {
    return {
        items,
        activeCategory: 'all',
        search: '',

        isGroupedMode() {
            return this.activeCategory === 'all' && this.search.trim() === '';
        },

        matchesItem(item) {
            const q = this.search.trim().toLowerCase();
            const catMatch = this.activeCategory === 'all' || item.category_key === this.activeCategory;
            const textMatch = !q || item.title.includes(q) || item.description.includes(q);
            return catMatch && textMatch;
        },

        matchesCard(id) {
            const found = this.items.find(i => Number(i.id) === Number(id));
            return found ? this.matchesItem(found) : false;
        },

        visibleCount() {
            return this.items.filter(i => this.matchesItem(i)).length;
        },
    };
}
</script>
@endsection
