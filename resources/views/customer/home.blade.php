@extends('layouts.customer')

@section('pagetitle', 'Highland Gear Rental')

@section('content')
    <section
        class="relative isolate -mt-16 flex min-h-[100svh] flex-col overflow-x-clip bg-alpine-950 pt-16 md:-mt-18 md:pt-18"
        data-highland-hero
    >
        <div class="pointer-events-none absolute inset-0 touch-pan-y" data-highland-canvas aria-hidden="true"></div>
        <div class="pointer-events-none absolute inset-0 bg-alpine-950/20" aria-hidden="true"></div>

        <div class="relative z-10 flex flex-1 flex-col">
            <div class="container-page flex flex-1 items-center pb-6 pt-6 sm:pb-8 sm:pt-10">
                <div class="w-full max-w-[48rem]" data-hero-copy>
                    <h1 class="font-display text-[clamp(2.15rem,10.2vw,4.35rem)] font-semibold leading-[0.98] tracking-[-0.035em] text-white [text-shadow:0_2px_30px_rgba(7,17,14,0.65)] sm:leading-[0.95]">
                        Turun dari<br>
                        garis awan.<br>
                        <span class="italic text-pine-500">Sewa perlengkapannya.</span>
                    </h1>
                    <p class="mt-4 max-w-xl text-sm leading-relaxed text-vapor-200 sm:mt-5 sm:text-[1.0625rem]">
                        <span class="sm:hidden">Tarif harian transparan, bayar DP atau lunas.</span>
                        <span class="hidden sm:inline">Tenda, ransel, dan perlengkapan jalur terinspeksi. Tarif harian transparan, bayar uang muka atau lunas.</span>
                    </p>
                    <div class="mt-6 flex flex-col gap-3 sm:mt-7 sm:flex-row sm:items-center">
                        <a href="#hero-search" class="btn btn-primary btn-lg min-h-12 w-full sm:w-auto">
                            Cek ketersediaan tanggal
                            <x-ui.icon name="chevron-down" size="sm"/>
                        </a>
                        <a href="{{ route('catalog') }}" class="btn btn-lg min-h-12 w-full border border-white/25 bg-white/5 text-white backdrop-blur-md hover:border-white/50 hover:bg-white/10 sm:w-auto">
                            <x-ui.icon name="compass" size="sm"/>
                            Jelajahi peralatan
                        </a>
                    </div>
                </div>
            </div>

            <div id="hero-search" class="container-page scroll-mt-24 pb-6 sm:pb-8">
                <form
                    action="{{ route('catalog') }}"
                    method="GET"
                    class="rounded-2xl border border-white/10 bg-white/[0.06] p-4 shadow-[0_24px_64px_rgba(7,17,14,0.55)] backdrop-blur-md sm:p-5"
                    data-date-range
                >
                    <div class="grid gap-3 md:grid-cols-[1fr_1fr_1fr_auto] md:items-end">
                        <div>
                            <label for="hero-pickup" class="mb-1.5 block text-[0.6875rem] font-bold uppercase tracking-[0.16em] text-vapor-200">
                                Tanggal Pengambilan
                            </label>
                            <input
                                type="date"
                                id="hero-pickup"
                                name="pickup_date"
                                class="hero-input"
                                value="{{ old('pickup_date', request('pickup_date')) }}"
                                min="{{ now()->toDateString() }}"
                                data-pickup-date
                                required
                            >
                        </div>
                        <div>
                            <label for="hero-return" class="mb-1.5 block text-[0.6875rem] font-bold uppercase tracking-[0.16em] text-vapor-200">
                                Tanggal Pengembalian
                            </label>
                            <input
                                type="date"
                                id="hero-return"
                                name="return_date"
                                class="hero-input"
                                value="{{ old('return_date', request('return_date')) }}"
                                min="{{ now()->addDay()->toDateString() }}"
                                data-return-date
                                required
                            >
                        </div>
                        <div>
                            <label for="hero-activity" class="mb-1.5 block text-[0.6875rem] font-bold uppercase tracking-[0.16em] text-vapor-200">
                                Aktivitas
                            </label>
                            <select id="hero-activity" name="activity" class="hero-input">
                                <option value="">Semua aktivitas</option>
                                @foreach ($activities as $activity)
                                    <option value="{{ $activity }}" @selected(request('activity') === $activity)>{{ $activity }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg min-h-12 w-full md:w-auto">
                            <x-ui.icon name="search" size="sm"/>
                            Cari peralatan
                        </button>
                    </div>
                    <p class="mt-2 hidden text-xs font-medium text-amber-200" data-date-error role="alert"></p>
                </form>
            </div>
        </div>
    </section>

    <section id="about" class="section-pad bg-mist-50">
        <div class="container-page grid gap-10 lg:grid-cols-12 lg:gap-14">
            <div class="lg:col-span-5" data-reveal>
                <p class="micro-label">Mengapa menyewa di kami</p>
                <h2 class="display-lg mt-3">Standar basecamp, inventaris siap jalur.</h2>
                <p class="mt-4 text-base leading-relaxed text-moss-500">
                    Setiap peralatan diperiksa sebelum dan sesudah setiap penyewaan.
                    Anda melihat tarif harian yang jelas, stok langsung untuk tanggal Anda, dan pembayaran fleksibel sebelum berkomitmen.
                </p>
                <a href="{{ route('catalog') }}" class="btn btn-secondary mt-7">
                    Jelajahi katalog
                    <x-ui.icon name="arrow-right" size="sm"/>
                </a>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:col-span-7" data-stagger>
                <div class="card p-5">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-forest-800 text-white">
                        <x-ui.icon name="shield" size="md"/>
                    </span>
                    <h3 class="mt-4 font-display text-xl font-semibold">Peralatan diperiksa</h3>
                    <p class="mt-2 text-sm leading-relaxed text-moss-500">
                        Pemeriksaan kondisi pada setiap pengembalian. Unit yang rusak masuk perawatan, bukan kembali ke rak.
                    </p>
                </div>
                <div class="card p-5">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-pine-600 text-white">
                        <x-ui.icon name="wallet" size="md"/>
                    </span>
                    <h3 class="mt-4 font-display text-xl font-semibold">Tarif harian jelas</h3>
                    <p class="mt-2 text-sm leading-relaxed text-moss-500">
                        Tanpa biaya tersembunyi. Bayar uang muka 50% sekarang atau lunasi penuh di muka.
                    </p>
                </div>
                <div class="card p-5">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-sky-400 text-white">
                        <x-ui.icon name="calendar" size="md"/>
                    </span>
                    <h3 class="mt-4 font-display text-xl font-semibold">Stok tanggal langsung</h3>
                    <p class="mt-2 text-sm leading-relaxed text-moss-500">
                        Ketersediaan dihitung dari booking yang tumpang tindih pada tanggal pengambilan dan pengembalian Anda.
                    </p>
                </div>
                <div class="card p-5">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-charcoal-900 text-white">
                        <x-ui.icon name="compass" size="md"/>
                    </span>
                    <h3 class="mt-4 font-display text-xl font-semibold">Satu basecamp, banyak jalur</h3>
                    <p class="mt-2 text-sm leading-relaxed text-moss-500">
                        Berkemah, hiking, trekking, piknik, dan paket perjalanan dari satu penyedia terpercaya.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-pad border-t border-vapor-200 bg-white">
        <div class="container-page">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between" data-reveal>
                <div>
                    <p class="micro-label">Kategori peralatan</p>
                    <h2 class="display-lg mt-2">Peralatan tersusun berdasarkan jenis</h2>
                </div>
                <a href="{{ route('catalog') }}" class="btn btn-outline btn-sm self-start sm:self-auto">
                    Lihat semua
                    <x-ui.icon name="arrow-right" size="xs"/>
                </a>
            </div>

            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3" data-stagger>
                @foreach ($categories as $category)
                    <x-customer.category-card :category="$category"/>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-y border-vapor-200 bg-mist-100 py-10">
        <div class="container-page">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between" data-reveal>
                <div>
                    <p class="micro-label">Jelajahi berdasarkan aktivitas</p>
                    <h2 class="display-md mt-2">Apa rencana Anda?</h2>
                </div>
                <div class="flex flex-wrap gap-2">
                    @foreach ($activities as $activity)
                        <a
                            href="{{ route('catalog') }}?activity={{ urlencode($activity) }}"
                            class="pill"
                        >
                            {{ $activity }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="section-pad bg-mist-50">
        <div class="container-page">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between" data-reveal>
                <div>
                    <p class="micro-label">Peralatan unggulan</p>
                    <h2 class="display-lg mt-2">Rekomendasi untuk musim ini</h2>
                </div>
                <a href="{{ route('catalog') }}?sort=popular" class="btn btn-outline btn-sm self-start sm:self-auto">
                    Lihat peralatan populer
                    <x-ui.icon name="arrow-right" size="xs"/>
                </a>
            </div>

            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4" data-stagger>
                @foreach ($featured->take(8) as $product)
                    <x-customer.product-card :product="$product"/>
                @endforeach
            </div>
        </div>
    </section>

    @if ($packages->isNotEmpty())
        <section id="packages" class="section-pad border-t border-vapor-200 bg-alpine-950 text-white">
            <div class="container-page">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between" data-reveal>
                    <div>
                        <p class="micro-label text-sky-300">Paket terkurasi</p>
                        <h2 class="display-lg mt-2 text-white">Terbungkus untuk seluruh perjalanan</h2>
                    </div>
                    <p class="max-w-sm text-sm leading-relaxed text-vapor-300">
                        Paket multi-item disewa sebagai satu kesatuan, terpisah dari kategori individual.
                    </p>
                </div>

                <div class="mt-8 grid gap-5 md:grid-cols-3" data-stagger>
                    @foreach ($packages as $package)
                        <article class="flex flex-col rounded-2xl border border-forest-700/70 bg-forest-800/40 p-6">
                            <p class="micro-label text-pine-500">Paket</p>
                            <h3 class="mt-2 font-display text-2xl font-semibold text-white">{{ $package->name }}</h3>
                            <p class="mt-3 flex-1 text-sm leading-relaxed text-vapor-300">{{ $package->description }}</p>

                            <ul class="mt-4 space-y-2 border-t border-forest-700/70 pt-4">
                                @foreach ($package->items as $item)
                                    <li class="flex items-center gap-2 text-sm text-vapor-200">
                                        <x-ui.icon name="check" size="xs" class="text-pine-600"/>
                                        {{ $item->product?->name }}
                                        @if ($item->quantity > 1)
                                            <span class="text-vapor-400 tabular">x{{ $item->quantity }}</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>

                            <div class="mt-5 flex items-end justify-between gap-3">
                                <div>
                                    <p class="text-2xl font-bold text-white tabular">
                                        Rp{{ number_format($package->daily_price, 0, ',', '.') }}
                                    </p>
                                    <p class="text-xs font-medium text-vapor-400">per hari, seluruh paket</p>
                                </div>
                                <a href="{{ route('packages.checkout', ['package' => $package->slug]) }}" class="btn btn-primary btn-sm">
                                    Sewa paket
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section id="how-it-works" class="section-pad bg-white">
        <div class="container-page">
            <div class="max-w-2xl" data-reveal>
                <p class="micro-label">Cara menyewa</p>
                <h2 class="display-lg mt-2">Empat langkah dari basecamp ke jalur</h2>
            </div>

            <ol class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4" data-stagger>
                @php
                    $steps = [
                        ['Pilih Peralatan', 'Filter berdasarkan kategori, aktivitas, dan tanggal. Tambahkan yang Anda butuhkan ke keranjang booking.', 'tent'],
                        ['Atur Tanggal', 'Pilih periode pengambilan dan pengembalian. Stok divalidasi terhadap booking langsung.', 'calendar'],
                        ['Bayar DP atau Penuh', 'Transfer uang muka 50% atau bayar penuh, lalu unggah bukti pembayaran.', 'wallet'],
                        ['Ambil dan Berangkat', 'Ambil peralatan yang telah diperiksa di basecamp dan mulai petualangan.', 'compass'],
                    ];
                @endphp
                @foreach ($steps as $index => [$title, $text, $icon])
                    <li class="relative rounded-2xl border border-vapor-200 bg-mist-50 p-6">
                        <span class="absolute right-5 top-5 font-display text-4xl font-semibold text-vapor-300 tabular">
                            0{{ $index + 1 }}
                        </span>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-forest-800 text-white">
                            <x-ui.icon name="{{ $icon }}" size="md"/>
                        </span>
                        <h3 class="mt-4 font-display text-xl font-semibold">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-moss-500">{{ $text }}</p>
                    </li>
                @endforeach
            </ol>

            <div class="mt-10 flex flex-col gap-3 sm:flex-row" data-reveal>
                <a href="{{ route('catalog') }}" class="btn btn-primary btn-lg">
                    Mulai dari katalog
                    <x-ui.icon name="arrow-right" size="sm"/>
                </a>
                @guest
                    <a href="{{ route('register') }}" class="btn btn-outline btn-lg">
                        Daftar
                    </a>
                @endguest
            </div>
        </div>
    </section>

    @push('scripts')
        @vite('resources/js/pages/home.js')
    @endpush
@endsection
