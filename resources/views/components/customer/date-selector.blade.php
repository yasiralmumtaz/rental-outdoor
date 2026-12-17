@props([
    'id' => 'dates',
    'pickupName' => 'pickup_date',
    'returnName' => 'return_date',
    'pickupValue' => '',
    'returnValue' => '',
    'compact' => false,
])

<div {{ $attributes->merge(['class' => $compact ? 'grid grid-cols-2 gap-3' : 'grid gap-3 sm:grid-cols-2']) }} data-date-range>
    <div>
        <label for="{{ $id }}-pickup" class="label">Tanggal Pengambilan</label>
        <div class="relative">
            <x-ui.icon name="calendar" size="sm" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-moss-400"/>
            <input
                type="date"
                id="{{ $id }}-pickup"
                name="{{ $pickupName }}"
                class="input pl-10 tabular"
                value="{{ $pickupValue }}"
                min="{{ now()->toDateString() }}"
                data-pickup-date
                required
            >
        </div>
    </div>
    <div>
        <label for="{{ $id }}-return" class="label">Tanggal Pengembalian</label>
        <div class="relative">
            <x-ui.icon name="calendar" size="sm" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-moss-400"/>
            <input
                type="date"
                id="{{ $id }}-return"
                name="{{ $returnName }}"
                class="input pl-10 tabular"
                value="{{ $returnValue }}"
                min="{{ $pickupValue ?: now()->addDay()->toDateString() }}"
                data-return-date
                required
            >
        </div>
    </div>
    <p class="field-error hidden sm:col-span-2" data-date-error role="alert"></p>
    @if (! $compact)
        <p class="text-xs font-medium text-moss-500 sm:col-span-2" data-date-summary>
            Pilih tanggal untuk menghitung durasi sewa.
        </p>
    @endif
</div>
