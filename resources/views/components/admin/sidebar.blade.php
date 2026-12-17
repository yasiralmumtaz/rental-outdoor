@php
    $links = [
        ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'grid'],
        ['route' => 'admin.categories.index', 'label' => 'Kategori', 'icon' => 'package'],
        ['route' => 'admin.products.index', 'label' => 'Peralatan', 'icon' => 'tent'],
        ['route' => 'admin.bookings.index', 'label' => 'Pemesanan', 'icon' => 'calendar'],
        ['route' => 'admin.payments.index', 'label' => 'Pembayaran', 'icon' => 'wallet'],
        ['route' => 'admin.returns.index', 'label' => 'Pengembalian', 'icon' => 'refresh'],
        ['route' => 'admin.reports', 'label' => 'Laporan', 'icon' => 'chart'],
    ];
@endphp

<aside
    class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col border-r border-vapor-200 bg-alpine-950 lg:flex"
    data-admin-sidebar
>
    <div class="flex h-16 items-center gap-2.5 border-b border-forest-700/50 px-5">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <x-brand-mark size="sm" class="text-pine-600"/>
            <span class="flex flex-col leading-none">
                <span class="font-display text-base font-semibold text-white">Rental Outdoor</span>
                <span class="micro-label text-[0.5625rem] text-vapor-400">Konsol Admin</span>
            </span>
        </a>
    </div>

    <nav class="flex-1 overflow-y-auto px-3 py-4" aria-label="Admin">
        <ul class="space-y-1">
            @foreach ($links as $link)
                @php
                    $active = request()->routeIs(str_replace('.index', '', $link['route']) . '*')
                        || request()->routeIs($link['route']);
                @endphp
                <li>
                    <a
                        href="{{ route($link['route']) }}"
                        class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold transition-colors {{ $active ? 'bg-forest-800 text-white' : 'text-vapor-300 hover:bg-forest-800/50 hover:text-white' }}"
                        @if ($active) aria-current="page" @endif
                    >
                        <x-ui.icon name="{{ $link['icon'] }}" size="sm" class="{{ $active ? 'text-pine-600' : 'text-moss-400' }}"/>
                        {{ $link['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    <div class="border-t border-forest-700/50 p-3">
        <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold text-vapor-300 transition-colors hover:bg-forest-800/50 hover:text-white">
            <x-ui.icon name="external" size="sm" class="text-moss-400"/> Lihat toko
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold text-vapor-300 transition-colors hover:bg-forest-800/50 hover:text-white">
                <x-ui.icon name="logout" size="sm" class="text-moss-400"/> Keluar
            </button>
        </form>
    </div>
</aside>

<div
    id="admin-mobile-nav"
    class="fixed inset-0 z-50 hidden lg:hidden"
    data-mobile-nav
    role="dialog"
    aria-modal="true"
    aria-label="Menu admin"
>
    <div class="absolute inset-0 bg-alpine-950/60" data-mobile-nav-backdrop></div>
    <div class="absolute inset-y-0 left-0 flex w-64 flex-col bg-alpine-950 shadow-overlay">
        <div class="flex h-16 items-center justify-between border-b border-forest-700/50 px-4">
            <span class="font-display text-base font-semibold text-white">Admin</span>
            <button
                type="button"
                class="flex h-9 w-9 items-center justify-center rounded-lg text-vapor-300 hover:bg-forest-800/50"
                data-mobile-nav-close
                aria-label="Tutup menu"
            >
                <x-ui.icon name="close" size="md"/>
            </button>
        </div>
        <nav class="flex-1 overflow-y-auto px-3 py-4" aria-label="Admin seluler">
            <ul class="space-y-1">
                @foreach ($links as $link)
                    @php
                        $active = request()->routeIs(str_replace('.index', '', $link['route']) . '*')
                            || request()->routeIs($link['route']);
                    @endphp
                    <li>
                        <a
                            href="{{ route($link['route']) }}"
                            class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold transition-colors {{ $active ? 'bg-forest-800 text-white' : 'text-vapor-300 hover:bg-forest-800/50 hover:text-white' }}"
                            data-mobile-nav-link
                        >
                            <x-ui.icon name="{{ $link['icon'] }}" size="sm" class="{{ $active ? 'text-pine-600' : 'text-moss-400' }}"/>
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
        <div class="border-t border-forest-700/50 p-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold text-vapor-300 hover:bg-forest-800/50 hover:text-white" data-mobile-nav-link>
                <x-ui.icon name="external" size="sm" class="text-moss-400"/> Lihat toko
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold text-vapor-300 hover:bg-forest-800/50 hover:text-white">
                    <x-ui.icon name="logout" size="sm" class="text-moss-400"/> Keluar
                </button>
            </form>
        </div>
    </div>
</div>
