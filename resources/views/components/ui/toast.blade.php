@props([
    'placement' => 'top',
])

<div
    id="app-toasts"
    class="pointer-events-none fixed inset-x-0 z-[60] flex flex-col items-center gap-2 px-4 sm:items-end sm:px-6"
    data-toast-region
    data-placement="{{ $placement }}"
    aria-live="polite"
    aria-atomic="true"
></div>

<template data-toast-template>
    <div
        class="pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-xl border border-vapor-200 bg-white px-4 py-3 shadow-raised"
        data-toast-item
        role="status"
    >
        <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-forest-800 text-white" data-toast-icon>
            <x-ui.icon name="check" size="xs"/>
        </span>
        <p class="flex-1 text-sm font-medium text-charcoal-900" data-toast-message></p>
        <button
            type="button"
            class="flex h-6 w-6 shrink-0 items-center justify-center rounded text-moss-400 hover:text-charcoal-900"
            data-toast-dismiss
            aria-label="Tutup notifikasi"
        >
            <x-ui.icon name="close" size="xs"/>
        </button>
    </div>
</template>
