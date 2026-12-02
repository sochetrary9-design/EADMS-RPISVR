@props([
    'title' => null,
    'subtitle' => null,
    'backUrl' => null,
])

<div {{ $attributes->merge(['class' => 'page-header flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 mb-6 border-b border-slate-200 dark:border-slate-700']) }}>
    <div class="flex items-center gap-3">
        @if($backUrl)
            <a href="{{ $backUrl }}" class="flex items-center justify-center w-10 h-10 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-slate-100 transition-colors shrink-0" title="{{ __('ត្រឡប់ក្រោយ') }}">
                <i data-lucide="chevron-left" class="w-5 h-5"></i>
            </a>
        @endif
        <div>
            @if(isset($title) && !empty((string) $title))
                <h1 class="page-header-title font-khmer-title text-2xl font-bold text-teal-600 dark:text-teal-400 leading-relaxed pt-1">
                    {{ $title }}
                </h1>
            @endif

            @if(isset($subtitle) && !empty((string) $subtitle))
                <div class="page-header-subtitle font-khmer text-sm text-slate-600 dark:text-slate-300 font-medium mt-0.5 leading-normal">
                    {!! $subtitle !!}
                </div>
            @endif
        </div>
    </div>

    @if(isset($actions) || isset($action) || (isset($slot) && $slot->isNotEmpty()))
        <div class="flex items-center shrink-0 gap-3">
            {{ $actions ?? $action ?? $slot }}
        </div>
    @endif
</div>
