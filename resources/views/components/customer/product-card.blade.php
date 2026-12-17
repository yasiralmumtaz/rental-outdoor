@props([
    'product',
    'pickupDate' => null,
    'returnDate' => null,
])

@php
    $image = $product->images->first();
    $available = $product->available_qty ?? null;
@endphp

<article {{ $attributes->merge(['class' => 'card group flex flex-col overflow-hidden transition-shadow hover:shadow-raised']) }}>
    <a
        href="{{ route('equipment.show', $product->slug) }}"
        class="relative block aspect-[4/3] overflow-hidden bg-mist-100"
        tabindex="-1"
        aria-hidden="true"
    >
        @if ($image)
            <img
                src="{{ $image->url() }}"
                alt=""
                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                loading="lazy"
            >
        @else
            <div class="flex h-full w-full items-center justify-center bg-vapor-200">
                <x-ui.icon name="{{ $product->category->icon ?? 'tent' }}" size="lg" class="text-forest-800/50"/>
            </div>
        @endif

        @if ($product->is_featured)
            <span class="absolute left-3 top-3 rounded-full bg-pine-600 px-2.5 py-1 text-[0.625rem] font-bold uppercase tracking-wider text-white">
                Unggulan
            </span>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-4">
        <div class="flex items-start justify-between gap-2">
            <p class="micro-label">{{ $product->category?->name ?? 'Peralatan' }}</p>
            @if ($available !== null)
                <x-ui.status-badge
                    :label="$available > 0 ? "{$available} tersedia" : 'Penuh terpesan'"
                    :type="$available > 0 ? 'success' : 'danger'"
                />
            @endif
        </div>

        <h3 class="mt-1.5 font-display text-lg font-semibold leading-snug text-alpine-950">
            <a href="{{ route('equipment.show', $product->slug) }}" class="transition-colors hover:text-forest-700">
                {{ $product->name }}
            </a>
        </h3>

        <div class="mt-2 flex flex-wrap gap-1.5">
            @foreach ($product->activities->take(3) as $activity)
                <span class="rounded bg-mist-100 px-1.5 py-0.5 text-[0.6875rem] font-semibold text-moss-500">
                    {{ $activity->name }}
                </span>
            @endforeach
        </div>

        <div class="mt-4 flex items-end justify-between gap-3 border-t border-vapor-200 pt-3">
            <div>
                <p class="text-xl font-bold text-alpine-950 tabular">
                    Rp{{ number_format($product->daily_price, 0, ',', '.') }}
                </p>
                <p class="text-xs font-medium text-moss-500">per hari</p>
            </div>
            <a
                href="{{ route('equipment.show', $product->slug) }}"
                class="btn btn-outline btn-sm"
            >
                Lihat
            </a>
        </div>
    </div>
</article>
