@props([
    'max' => 99,
    'min' => 1,
    'value' => 1,
    'name' => 'quantity',
    'label' => 'Jumlah',
    'disabled' => false,
])

<div
    {{ $attributes->merge(['class' => 'inline-flex items-center rounded-lg border border-vapor-300 bg-white']) }}
    data-quantity-selector
    data-min="{{ $min }}"
    data-max="{{ $max }}"
>
    <input type="hidden" name="{{ $name }}" value="{{ $value }}" data-quantity-input>
    <button
        type="button"
        class="flex h-10 w-10 items-center justify-center text-charcoal-800 transition-colors hover:bg-mist-100 disabled:opacity-40"
        data-quantity-dec
        aria-label="Kurangi {{ $label }}"
        @disabled($disabled || $value <= $min)
    >
        <x-ui.icon name="minus" size="sm"/>
    </button>
    <span
        class="min-w-10 text-center text-sm font-semibold tabular"
        data-quantity-display
        aria-live="polite"
    >{{ $value }}</span>
    <button
        type="button"
        class="flex h-10 w-10 items-center justify-center text-charcoal-800 transition-colors hover:bg-mist-100 disabled:opacity-40"
        data-quantity-inc
        aria-label="Tambah {{ $label }}"
        @disabled($disabled || $value >= $max)
    >
        <x-ui.icon name="plus" size="sm"/>
    </button>
</div>
