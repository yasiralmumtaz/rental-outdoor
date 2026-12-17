@props([
    'label' => '',
    'type' => 'neutral',
])

@php
    $styles = [
        'neutral' => 'bg-vapor-200 text-charcoal-800 border-vapor-300',
        'info' => 'bg-sky-300/35 text-sky-500 border-sky-300',
        'success' => 'bg-forest-800/10 text-forest-800 border-forest-600/30',
        'warning' => 'bg-[#b45309]/10 text-[#b45309] border-[#b45309]/30',
        'danger' => 'bg-[#b42318]/10 text-[#b42318] border-[#b42318]/30',
        'muted' => 'bg-mist-100 text-moss-500 border-vapor-200',
    ];
    $style = $styles[$type] ?? $styles['neutral'];
    $label = status_label((string) $label);
@endphp

<span
    {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-xs font-semibold whitespace-nowrap $style"]) }}
>
    <span class="h-1.5 w-1.5 rounded-full bg-current opacity-70" aria-hidden="true"></span>
    {{ $label }}
</span>
