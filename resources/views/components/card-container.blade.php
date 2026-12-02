@props([
    'title' => null,
    'subtitle' => null,
    'icon' => null,
    'accent' => null, // e.g., 'gold', 'blue', 'teal', 'green', 'purple', 'red'
])

@php
    $accentStyles = [
        'gold' => 'background-color: #C9A227;',
        'blue' => 'background-color: #3B82F6;',
        'teal' => 'background-color: #0d9488;',
        'green' => 'background-color: #10B981;',
        'purple' => 'background-color: #8B5CF6;',
        'red' => 'background-color: #EF4444;',
    ];
    $indicatorStyle = $accent && isset($accentStyles[$accent]) 
        ? $accentStyles[$accent] 
        : ($accent ? "background-color: {$accent};" : '');
@endphp

<div {{ $attributes->merge(['class' => 'stat-card bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6 md:p-7 shadow-sm transition-all duration-200']) }}>
    @if($title || isset($header))
        <div class="flex items-center justify-between gap-3 mb-6 pb-3 border-b border-slate-100 dark:border-slate-700/60">
            @if(isset($header))
                {{ $header }}
            @else
                <div class="flex items-center gap-3">
                    @if($indicatorStyle)
                        <div class="w-1.5 h-6 rounded-full shrink-0" style="{{ $indicatorStyle }}"></div>
                    @elseif($icon)
                        <div class="w-9 h-9 rounded-lg flex items-center justify-center bg-teal-50 dark:bg-teal-900/30 text-teal-600 dark:text-teal-400 shrink-0">
                            <i data-lucide="{{ $icon }}" class="w-5 h-5"></i>
                        </div>
                    @endif
                    <div>
                        <h2 class="font-khmer-title text-lg font-bold text-slate-900 dark:text-slate-100 leading-snug">
                            {{ $title }}
                        </h2>
                        @if($subtitle)
                            <p class="font-khmer text-xs md:text-sm text-slate-600 dark:text-slate-400 font-medium mt-0.5">
                                {{ $subtitle }}
                            </p>
                        @endif
                    </div>
                </div>
            @endif

            @if(isset($badge))
                <div>{{ $badge }}</div>
            @endif
        </div>
    @endif

    {{ $slot }}
</div>
