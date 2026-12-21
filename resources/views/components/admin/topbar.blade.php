@php
    $user = Auth::user();
@endphp

<header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-3 border-b border-vapor-200 bg-white/95 px-4 backdrop-blur-sm sm:px-6">
    <div class="flex items-center gap-3">
        <button
            type="button"
            class="flex h-10 w-10 items-center justify-center rounded-lg border border-vapor-300 text-charcoal-800 lg:hidden"
            data-mobile-nav-open
            aria-label="Buka menu admin"
            aria-controls="admin-mobile-nav"
            aria-expanded="false"
        >
            <x-ui.icon name="menu" size="md"/>
        </button>
        <div>
            <p class="micro-label leading-none">Konsol Admin</p>
            <h1 class="mt-1 font-sans text-sm font-bold text-charcoal-900 sm:text-base">{{ $title ?? 'Dashboard' }}</h1>
        </div>
    </div>

    <div class="flex items-center gap-2">
        <span class="hidden items-center gap-2 rounded-full border border-vapor-200 bg-mist-100 px-3 py-1.5 text-xs font-semibold text-moss-500 sm:inline-flex">
            <span class="h-1.5 w-1.5 rounded-full bg-forest-600"></span>
            Operasional daring
        </span>
        <div class="flex items-center gap-2.5 rounded-lg border border-vapor-300 bg-white px-3 py-1.5">
            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-forest-800 text-[0.625rem] font-bold text-white">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </span>
            <div class="hidden leading-tight sm:block">
                <p class="text-xs font-bold text-charcoal-900">{{ $user->name }}</p>
                <p class="text-[0.625rem] font-medium uppercase tracking-wide text-moss-500">Administrator</p>
            </div>
        </div>
    </div>
</header>
