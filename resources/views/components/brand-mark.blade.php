@props([
    'size' => 'md',
    'class' => '',
])

@php
    $sizes = [
        'sm' => 'h-6 w-6',
        'md' => 'h-8 w-8',
        'lg' => 'h-10 w-10',
        'xl' => 'h-14 w-14',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
@endphp

<svg {{ $attributes->merge(['class' => "$sizeClass $class"]) }} viewBox="0 0 48 48" fill="none" aria-hidden="true">
    <path d="M4 38L18 14L26 26L31 19L44 38H4Z" fill="currentColor" opacity="0.9"/>
    <path d="M24 38L14 24L4 38H24Z" fill="currentColor" opacity="0.55"/>
    <path d="M24 8L30 18H18L24 8Z" fill="currentColor"/>
    <path d="M24 18V38" stroke="currentColor" stroke-width="1.5" opacity="0.35"/>
</svg>
