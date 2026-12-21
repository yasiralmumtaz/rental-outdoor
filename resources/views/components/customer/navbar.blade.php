@php
    $user = Auth::user();
    $cartCount = (int) session('cart_count', 0);
    $isHome = request()->routeIs('home');
@endphp

<header
    class="sticky top-0 z-40 border-b border-vapor-200/80 bg-mist-50/95 backdrop-blur-sm"
    data-site-header
>
    <div class="container-page flex h-16 items-center justify-between gap-4 md:h-18">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-forest-800" aria-label="Beranda Rental Outdoor">
            <x-brand-mark size="md" class="text-forest-800"/>
            <span class="flex flex-col leading-none">
                <span class="font-display text-lg font-semibold tracking-tight text-alpine-950">Rental Outdoor</span>
                <span class="micro-label text-[0.5625rem] leading-tight">Highland Gear Rental</span>
            </span>
        </a>

        <nav class="hidden items-center gap-1 md:flex" aria-label="Navigasi utama">
            <a
                href="{{ route('catalog') }}"
                class="rounded-lg px-3.5 py-2 text-sm font-semibold transition-colors {{ request()->routeIs('catalog*') ? 'bg-forest-800 text-white' : 'text-charcoal-800 hover:bg-vapor-200' }}"
            >Peralatan</a>
            <a
                href="{{ route('home') }}#packages"
                class="rounded-lg px-3.5 py-2 text-sm font-semibold text-charcoal-800 transition-colors hover:bg-vapor-200"
            >Paket</a>
            <a
                href="{{ route('home') }}#how-it-works"
                class="rounded-lg px-3.5 py-2 text-sm font-semibold text-charcoal-800 transition-colors hover:bg-vapor-200"
            >Cara Kerja</a>
            @auth
                <a
                    href="{{ route('history.index') }}"
                    class="rounded-lg px-3.5 py-2 text-sm font-semibold transition-colors {{ request()->routeIs('history*') ? 'bg-forest-800 text-white' : 'text-charcoal-800 hover:bg-vapor-200' }}"
                >Riwayat</a>
            @endauth
        </nav>

        <div class="flex items-center gap-1.5 sm:gap-2">
            <a
                href="{{ route('cart.index') }}"
                class="relative flex h-10 w-10 items-center justify-center rounded-lg text-charcoal-800 transition-colors hover:bg-vapor-200"
                aria-label="Keranjang pemesanan{{ $cartCount > 0 ? ", $cartCount item" : '' }}"
            >
                <x-ui.icon name="cart" size="md"/>
                @if ($cartCount > 0)
                    <span class="absolute -right-0.5 -top-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-pine-600 px-1 text-[0.625rem] font-bold text-white tabular">
                        {{ $cartCount > 99 ? '99+' : $cartCount }}
                    </span>
                @endif
            </a>

            @auth
                <div class="relative hidden md:block" data-dropdown>
                    <button
                        type="button"
                        class="flex h-10 items-center gap-2 rounded-lg border border-vapor-300 bg-white px-3 text-sm font-semibold text-charcoal-800 transition-colors hover:border-forest-600"
                        data-dropdown-toggle
                        aria-expanded="false"
                        aria-haspopup="true"
                    >
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-forest-800 text-[0.625rem] font-bold text-white">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </span>
                        <span class="max-w-24 truncate">{{ explode(' ', $user->name)[0] }}</span>
                        <x-ui.icon name="chevron-down" size="xs" class="text-moss-500"/>
                    </button>
                    <div class="absolute right-0 mt-2 hidden w-52 overflow-hidden rounded-xl border border-vapor-200 bg-white py-1.5 shadow-raised" data-dropdown-panel>
                        <a href="{{ route('profile.show') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm font-medium text-charcoal-800 hover:bg-mist-100">
                            <x-ui.icon name="user" size="sm" class="text-moss-500"/> Profil
                        </a>
                        <a href="{{ route('history.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm font-medium text-charcoal-800 hover:bg-mist-100">
                            <x-ui.icon name="history" size="sm" class="text-moss-500"/> Riwayat sewa
                        </a>
                        @if ($user->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm font-medium text-charcoal-800 hover:bg-mist-100">
                                <x-ui.icon name="grid" size="sm" class="text-moss-500"/> Dashboard Admin
                            </a>
                        @endif
                        <div class="my-1 border-t border-vapor-200"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2.5 px-4 py-2.5 text-sm font-medium text-[#b42318] hover:bg-[#b42318]/8">
                                <x-ui.icon name="logout" size="sm"/> Keluar
                            </button>
                        </form>
                    </div>
                </div>
                <a
                    href="{{ route('profile.show') }}"
                    class="flex h-10 w-10 items-center justify-center rounded-lg text-charcoal-800 transition-colors hover:bg-vapor-200 md:hidden"
                    aria-label="Profil"
                >
                    <x-ui.icon name="user" size="md"/>
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost hidden btn-sm sm:inline-flex">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary hidden btn-sm sm:inline-flex">Daftar</a>
                <a
                    href="{{ route('login') }}"
                    class="flex h-10 w-10 items-center justify-center rounded-lg text-charcoal-800 transition-colors hover:bg-vapor-200 sm:hidden"
                    aria-label="Masuk"
                >
                    <x-ui.icon name="user" size="md"/>
                </a>
            @endauth

            <button
                type="button"
                class="flex h-10 w-10 items-center justify-center rounded-lg text-charcoal-800 transition-colors hover:bg-vapor-200 md:hidden"
                data-mobile-nav-open
                aria-label="Buka menu"
                aria-controls="mobile-nav"
                aria-expanded="false"
            >
                <x-ui.icon name="menu" size="lg"/>
            </button>
        </div>
    </div>
</header>

<x-customer.mobile-nav/>
