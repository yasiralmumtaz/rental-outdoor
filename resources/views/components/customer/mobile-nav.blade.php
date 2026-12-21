@php
    $user = Auth::user();
@endphp

<div
    id="mobile-nav"
    class="fixed inset-0 z-50 hidden"
    data-mobile-nav
    role="dialog"
    aria-modal="true"
    aria-label="Menu situs"
>
    <div class="absolute inset-0 bg-alpine-950/60" data-mobile-nav-backdrop></div>
    <div class="absolute inset-y-0 right-0 flex w-full max-w-sm flex-col border-l border-vapor-200 bg-mist-50 shadow-overlay">
        <div class="flex h-16 items-center justify-between border-b border-vapor-200 px-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-forest-800" data-mobile-nav-link>
                <x-brand-mark size="sm" class="text-forest-800"/>
                <span class="font-display text-base font-semibold text-alpine-950">Rental Outdoor</span>
            </a>
            <button
                type="button"
                class="flex h-10 w-10 items-center justify-center rounded-lg text-charcoal-800 hover:bg-vapor-200"
                data-mobile-nav-close
                aria-label="Tutup menu"
            >
                <x-ui.icon name="close" size="lg"/>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-4 py-5" aria-label="Seluler">
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('catalog') }}" class="flex items-center justify-between rounded-xl px-4 py-3.5 text-base font-semibold text-charcoal-900 hover:bg-vapor-200" data-mobile-nav-link>
                        Peralatan <x-ui.icon name="chevron-right" size="sm" class="text-moss-400"/>
                    </a>
                </li>
                <li>
                    <a href="{{ route('home') }}#packages" class="flex items-center justify-between rounded-xl px-4 py-3.5 text-base font-semibold text-charcoal-900 hover:bg-vapor-200" data-mobile-nav-link>
                        Paket <x-ui.icon name="chevron-right" size="sm" class="text-moss-400"/>
                    </a>
                </li>
                <li>
                    <a href="{{ route('home') }}#how-it-works" class="flex items-center justify-between rounded-xl px-4 py-3.5 text-base font-semibold text-charcoal-900 hover:bg-vapor-200" data-mobile-nav-link>
                        Cara Kerja <x-ui.icon name="chevron-right" size="sm" class="text-moss-400"/>
                    </a>
                </li>
                <li>
                    <a href="{{ route('cart.index') }}" class="flex items-center justify-between rounded-xl px-4 py-3.5 text-base font-semibold text-charcoal-900 hover:bg-vapor-200" data-mobile-nav-link>
                        Keranjang pemesanan <x-ui.icon name="chevron-right" size="sm" class="text-moss-400"/>
                    </a>
                </li>
                @auth
                    <li>
                        <a href="{{ route('history.index') }}" class="flex items-center justify-between rounded-xl px-4 py-3.5 text-base font-semibold text-charcoal-900 hover:bg-vapor-200" data-mobile-nav-link>
                            Riwayat sewa <x-ui.icon name="chevron-right" size="sm" class="text-moss-400"/>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('profile.show') }}" class="flex items-center justify-between rounded-xl px-4 py-3.5 text-base font-semibold text-charcoal-900 hover:bg-vapor-200" data-mobile-nav-link>
                            Profil <x-ui.icon name="chevron-right" size="sm" class="text-moss-400"/>
                        </a>
                    </li>
                    @if ($user->role === 'admin')
                        <li>
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between rounded-xl px-4 py-3.5 text-base font-semibold text-charcoal-900 hover:bg-vapor-200" data-mobile-nav-link>
                                Dashboard Admin <x-ui.icon name="chevron-right" size="sm" class="text-moss-400"/>
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>

            <div class="mt-6 space-y-2.5">
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline w-full">
                            <x-ui.icon name="logout" size="sm"/> Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline w-full">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary w-full">Buat akun</a>
                @endauth
            </div>
        </nav>
    </div>
</div>
