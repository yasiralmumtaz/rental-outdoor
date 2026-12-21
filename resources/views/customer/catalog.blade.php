@extends('layouts.customer')

@section('pagetitle', 'Katalog Peralatan')

@section('content')
    <div class="border-b border-vapor-200 bg-white">
        <div class="container-page py-8 sm:py-10">
            <p class="micro-label">Katalog</p>
            <h1 class="display-lg mt-2">Temukan peralatan jalur Anda</h1>
            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-moss-500 sm:text-base">
                Cari berdasarkan nama, filter berdasarkan kategori dan aktivitas, dan cek stok langsung untuk tanggal sewa Anda.
            </p>

            <form action="{{ route('catalog') }}" method="GET" class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">
                <div class="relative flex-1">
                    <x-ui.icon name="search" size="sm" class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-moss-400"/>
                    <input
                        type="search"
                        name="q"
                        value="{{ $filters['q'] }}"
                        placeholder="Cari nama atau deskripsi peralatan"
                        class="input pl-11"
                        aria-label="Cari peralatan"
                    >
                </div>
                @foreach (array_filter(['category', 'activity', 'min_price', 'max_price', 'pickup_date', 'return_date', 'sort'] , fn ($k) => !empty($filters[$k])) as $key)
                    <input type="hidden" name="{{ $key }}" value="{{ $filters[$key] }}">
                @endforeach
                <button type="submit" class="btn btn-secondary">Cari</button>
            </form>
        </div>
    </div>

    <div class="container-page py-8 lg:py-10">
        <div class="grid gap-8 lg:grid-cols-[260px_1fr]">
            <aside class="hidden lg:block" aria-label="Filter">
                <form action="{{ route('catalog') }}" method="GET" class="sticky top-24 space-y-6 rounded-2xl border border-vapor-200 bg-white p-5">
                    @if ($filters['q'])
                        <input type="hidden" name="q" value="{{ $filters['q'] }}">
                    @endif

                    <div>
                        <p class="micro-label">Kategori</p>
                        <div class="mt-3 space-y-1.5">
                            <label class="flex cursor-pointer items-center gap-2.5 text-sm font-medium text-charcoal-800">
                                <input type="radio" name="category" value="" class="accent-forest-800" @checked(! $filters['category'])>
                                Semua kategori
                            </label>
                            @foreach ($categories as $category)
                                <label class="flex cursor-pointer items-center gap-2.5 text-sm font-medium text-charcoal-800">
                                    <input type="radio" name="category" value="{{ $category->id }}" class="accent-forest-800" @checked($filters['category'] == $category->id)>
                                    {{ $category->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="divider pt-4">
                        <p class="micro-label">Aktivitas</p>
                        <div class="mt-3 flex flex-wrap gap-1.5">
                            <label class="pill !cursor-pointer" @class(['pill-active' => ! $filters['activity']])>
                                <input type="radio" name="activity" value="" class="sr-only" @checked(! $filters['activity'])> Semua
                            </label>
                            @foreach ($activities as $activity)
                                <label class="pill !cursor-pointer" @class(['pill-active' => $filters['activity'] === $activity])>
                                    <input type="radio" name="activity" value="{{ $activity }}" class="sr-only" @checked($filters['activity'] === $activity)>
                                    {{ $activity }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="divider pt-4">
                        <p class="micro-label">Harga harian (Rp)</p>
                        <div class="mt-3 grid grid-cols-2 gap-2">
                            <input type="number" name="min_price" value="{{ $filters['min_price'] }}" placeholder="Min" class="input tabular" min="0">
                            <input type="number" name="max_price" value="{{ $filters['max_price'] }}" placeholder="Maks" class="input tabular" min="0">
                        </div>
                    </div>

                    <div class="divider pt-4">
                        <p class="micro-label">Ketersediaan tanggal</p>
                        <div class="mt-3">
                            <x-customer.date-selector id="filter-dates" :pickup-value="$filters['pickup_date']" :return-value="$filters['return_date']"/>
                        </div>
                    </div>

                    <div class="flex flex-col gap-2 pt-1">
                        <button type="submit" class="btn btn-secondary w-full">Terapkan filter</button>
                        <a href="{{ route('catalog') }}" class="btn btn-ghost w-full">Reset</a>
                    </div>
                </form>
            </aside>

            <div>
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <p class="text-sm font-semibold text-moss-500 tabular">
                        {{ $products->total() }} peralatan ditemukan
                        @if ($dateAvailability)
                            <span class="text-forest-700">untuk {{ \Illuminate\Support\Carbon::parse($dateAvailability['pickup_date'])->translatedFormat('j M') }} sampai {{ \Illuminate\Support\Carbon::parse($dateAvailability['return_date'])->translatedFormat('j M Y') }}</span>
                        @endif
                    </p>

                    <form action="{{ route('catalog') }}" method="GET" class="flex items-center gap-2">
                        @foreach (array_filter(['q', 'category', 'activity', 'min_price', 'max_price', 'pickup_date', 'return_date'], fn ($k) => !empty($filters[$k])) as $key)
                            <input type="hidden" name="{{ $key }}" value="{{ $filters[$key] }}">
                        @endforeach
                        <label for="sort" class="text-xs font-bold uppercase tracking-wide text-moss-500">Urutkan</label>
                        <select name="sort" id="sort" class="input !w-auto !py-2 text-sm" onchange="this.form.submit()">
                            <option value="newest" @selected($filters['sort'] === 'newest')>Terbaru</option>
                            <option value="price_asc" @selected($filters['sort'] === 'price_asc')>Harga terendah</option>
                            <option value="price_desc" @selected($filters['sort'] === 'price_desc')>Harga tertinggi</option>
                            <option value="popular" @selected($filters['sort'] === 'popular')>Paling populer</option>
                        </select>
                    </form>
                </div>

                <button
                    type="button"
                    class="btn btn-outline mb-5 w-full lg:hidden"
                    data-modal-open="catalog-filters"
                >
                    <x-ui.icon name="filter" size="sm"/>
                    Filter
                    @if (array_filter(['category', 'activity', 'min_price', 'max_price', 'pickup_date', 'return_date'], fn ($k) => !empty($filters[$k])))
                        <span class="rounded-full bg-forest-800 px-2 py-0.5 text-[0.625rem] text-white">Aktif</span>
                    @endif
                </button>

                @if ($products->isEmpty())
                    <div class="rounded-2xl border border-vapor-200 bg-white p-10 text-center">
                        <x-ui.icon name="search" size="lg" class="mx-auto text-moss-400"/>
                        <h2 class="display-md mt-4 text-xl">Tidak ada peralatan yang cocok</h2>
                        <p class="mt-2 text-sm text-moss-500">Coba hapus filter atau cari kata kunci lain.</p>
                        <a href="{{ route('catalog') }}" class="btn btn-primary mt-5">Hapus semua filter</a>
                    </div>
                @else
                    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($products as $product)
                            <x-customer.product-card
                                :product="$product"
                                :pickup-date="$filters['pickup_date']"
                                :return-date="$filters['return_date']"
                            />
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <x-ui.modal id="catalog-filters" title="Filter peralatan" size="md">
        <form action="{{ route('catalog') }}" method="GET" class="space-y-5">
            @if ($filters['q'])
                <input type="hidden" name="q" value="{{ $filters['q'] }}">
            @endif

            <div>
                <p class="micro-label">Kategori</p>
                <select name="category" class="input mt-2">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected($filters['category'] == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <p class="micro-label">Aktivitas</p>
                <select name="activity" class="input mt-2">
                    <option value="">Semua aktivitas</option>
                    @foreach ($activities as $activity)
                        <option value="{{ $activity }}" @selected($filters['activity'] === $activity)>{{ $activity }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <p class="micro-label">Harga harian (Rp)</p>
                <div class="mt-2 grid grid-cols-2 gap-2">
                    <input type="number" name="min_price" value="{{ $filters['min_price'] }}" placeholder="Min" class="input tabular" min="0">
                    <input type="number" name="max_price" value="{{ $filters['max_price'] }}" placeholder="Maks" class="input tabular" min="0">
                </div>
            </div>

            <div>
                <p class="micro-label">Ketersediaan tanggal</p>
                <div class="mt-2">
                    <x-customer.date-selector id="modal-dates" :pickup-value="$filters['pickup_date']" :return-value="$filters['return_date']"/>
                </div>
            </div>

            <div>
                <p class="micro-label">Urutkan berdasarkan</p>
                <select name="sort" class="input mt-2">
                    <option value="newest" @selected($filters['sort'] === 'newest')>Terbaru</option>
                    <option value="price_asc" @selected($filters['sort'] === 'price_asc')>Harga terendah</option>
                    <option value="price_desc" @selected($filters['sort'] === 'price_desc')>Harga tertinggi</option>
                    <option value="popular" @selected($filters['sort'] === 'popular')>Paling populer</option>
                </select>
            </div>

            <div class="flex gap-3">
                <button type="button" class="btn btn-outline flex-1" data-modal-close>Batalkan</button>
                <button type="submit" class="btn btn-secondary flex-1">Terapkan</button>
            </div>
        </form>
    </x-ui.modal>
@endsection
