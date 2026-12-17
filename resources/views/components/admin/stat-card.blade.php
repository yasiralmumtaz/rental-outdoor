@props([
    'label' => '',
    'value' => '0',
    'icon' => 'info',
    'trend' => null,
    'trendLabel' => '',
    'accent' => 'forest',
])

@php
    $accents = [
        'forest' => 'bg-forest-800 text-white',
        'pine' => 'bg-pine-600 text-white',
        'sky' => 'bg-sky-400 text-white',
        'slate' => 'bg-charcoal-900 text-white',
    ];
    $accentClass = $accents[$accent] ?? $accents['forest'];
@endphp

<div {{ $attributes->merge(['class' => 'card p-5']) }}>
    <div class="flex items-start justify-between gap-3">
        <div>
            <p class="micro-label">{{ $label }}</p>
            <p class="mt-2 text-3xl font-bold tracking-tight text-alpine-950 tabular">{{ $value }}</p>
        </div>
        <span class="flex h-11 w-11 items-center justify-center rounded-xl {{ $accentClass }}">
            <x-ui.icon name="{{ $icon }}" size="md"/>
        </span>
    </div>
    @if ($trend || $trendLabel)
        <p class="mt-3 text-xs font-medium {{ $trend === 'up' ? 'text-forest-600' : ($trend === 'down' ? 'text-[#b42318]' : 'text-moss-500') }}">
            @if ($trend === 'up') &uarr; @elseif ($trend === 'down') &darr; @endif
            {{ $trendLabel }}
        </p>
    @endif
</div>
