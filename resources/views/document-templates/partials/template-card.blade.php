@php
    $studioUrl = $template->studioUrl();
    $cat       = $template->category;
    $catName   = $cat
        ? (app()->getLocale() === 'en' && !empty($cat->name_en) ? $cat->name_en : $cat->category_name)
        : __('ផ្សេងៗ');
    $catColor  = $cat?->color ?: '#64748B';
@endphp

<div class="stat-card bg-white dark:bg-slate-800 rounded-xl p-5 border border-slate-200 dark:border-slate-700 shadow-sm hover:shadow-md transition-all flex flex-col justify-between h-full relative group">
    <div class="flex flex-col flex-grow">
        {{-- Header with icon & category pill --}}
        <div class="flex items-start justify-between gap-3 mb-3">
            <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-teal-50 dark:bg-teal-900/30 text-teal-600 dark:text-teal-400 shrink-0">
                <i data-lucide="file-text" class="w-5 h-5"></i>
            </div>
            <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-2.5 py-1 rounded-full font-khmer max-w-[180px] truncate border"
                  style="background-color: {{ $catColor }}18; color: {{ $catColor }}; border-color: {{ $catColor }}38;"
                  title="{{ $catName }}">
                <span class="w-1.5 h-1.5 rounded-full shrink-0" style="background-color: {{ $catColor }};"></span>
                <span class="truncate">{{ $catName }}</span>
            </span>
        </div>

        {{-- Title --}}
        <h3 class="font-khmer-title font-normal text-base md:text-lg text-slate-900 dark:text-slate-100 line-clamp-2 leading-relaxed mb-2" title="{{ $template->title }}">
            {{ $template->title }}
        </h3>

        {{-- Description --}}
        <p class="text-slate-600 dark:text-slate-400 font-khmer text-sm line-clamp-3 leading-relaxed mb-4 flex-grow">
            {{ $template->description ?: __('No description provided') }}
        </p>
    </div>

    {{-- Card Footer Actions --}}
    <div class="mt-auto pt-4 border-t border-slate-100 dark:border-slate-700 flex flex-col gap-2.5">
        @if($studioUrl)
            <a href="{{ $studioUrl }}"
               class="inline-flex items-center justify-center gap-2 w-full py-2.5 px-4 rounded-lg bg-teal-600 hover:bg-teal-700 active:bg-teal-800 text-white font-khmer font-semibold text-sm shadow-sm hover:shadow transition-all">
                <i data-lucide="sparkles" class="w-4 h-4"></i>
                {{ __('បង្កើតឯកសារ (Studio)') }}
            </a>
        @else
            <button type="button" disabled
                    class="inline-flex items-center justify-center gap-2 w-full py-2.5 px-4 rounded-lg bg-slate-100 dark:bg-slate-700/50 text-slate-400 dark:text-slate-500 border border-slate-200 dark:border-slate-700 font-khmer font-semibold text-sm cursor-not-allowed">
                <i data-lucide="sparkles" class="w-4 h-4"></i>
                {{ __('កំពុងរៀបចំ Studio...') }}
            </button>
        @endif

        {{-- Edit & Delete Buttons --}}
        <div class="grid grid-cols-2 gap-2">
            <a href="{{ route('document-templates.edit', $template) }}"
               class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-lg text-xs font-semibold font-khmer text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-700/60 hover:bg-slate-200 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-600 transition-colors">
                <i data-lucide="edit" class="w-3.5 h-3.5 text-slate-500 dark:text-slate-400"></i>
                {{ __('Edit') }}
            </a>

            <form action="{{ route('document-templates.destroy', $template) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to delete this template?') }}');" class="w-full">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="inline-flex items-center justify-center gap-1.5 w-full py-1.5 px-3 rounded-lg text-xs font-semibold font-khmer text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-950/30 hover:bg-red-100 dark:hover:bg-red-900/50 border border-red-200 dark:border-red-900/50 transition-colors cursor-pointer">
                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                    {{ __('Delete') }}
                </button>
            </form>
        </div>
    </div>
</div>
