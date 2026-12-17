@props([
    'id' => 'modal',
    'title' => '',
    'size' => 'md',
    'hideClose' => false,
])

@php
    $sizes = [
        'sm' => 'max-w-sm',
        'md' => 'max-w-lg',
        'lg' => 'max-w-2xl',
        'xl' => 'max-w-4xl',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
@endphp

<div
    id="{{ $id }}"
    class="fixed inset-0 z-50 hidden"
    data-modal
    role="dialog"
    aria-modal="true"
    aria-labelledby="{{ $id }}-title"
>
    <div class="absolute inset-0 bg-alpine-950/60" data-modal-backdrop></div>
    <div class="relative flex min-h-full items-end justify-center p-0 sm:items-center sm:p-4">
        <div
            class="relative w-full {{ $sizeClass }} rounded-t-2xl border border-vapor-200 bg-white shadow-overlay sm:rounded-2xl"
            data-modal-panel
        >
            <div class="flex items-start justify-between gap-4 border-b border-vapor-200 px-5 py-4 sm:px-6">
                <h2 id="{{ $id }}-title" class="display-md text-lg sm:text-xl">
                    {{ $title }}
                </h2>
                @unless ($hideClose)
                    <button
                        type="button"
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-moss-500 transition-colors hover:bg-mist-100 hover:text-charcoal-900"
                        data-modal-close
                        aria-label="Tutup dialog"
                    >
                        <x-ui.icon name="close"/>
                    </button>
                @endunless
            </div>
            <div class="px-5 py-5 sm:px-6">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
