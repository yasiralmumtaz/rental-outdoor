@extends('layouts.customer')

@section('pagetitle', $product->name)

@section('content')
    <div class="container-page py-6 sm:py-8">
        <nav class="flex items-center gap-2 text-xs font-semibold text-moss-500" aria-label="Jejak navigasi">
            <a href="{{ route('home') }}" class="hover:text-forest-700">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('catalog') }}" class="hover:text-forest-700">Katalog</a>
            <span aria-hidden="true">/</span>
            <span class="text-charcoal-900">{{ $product->name }}</span>
        </nav>

        <div class="mt-6 grid gap-8 lg:grid-cols-2 lg:gap-12">
            <div>
                <div class="relative aspect-[4/3] overflow-hidden rounded-2xl border border-vapor-200 bg-mist-100">
                    @if ($product->images->isNotEmpty())
                        <img
                            src="{{ $product->images->first()->url() }}"
                            alt="{{ $product->name }}"
                            class="h-full w-full object-contain"
                            data-gallery-main
                        >
                    @else
                        <div class="flex h-full w-full items-center justify-center">
                            <x-ui.icon name="{{ $product->category->icon ?? 'tent' }}" size="xl" class="text-forest-800/40"/>
                        </div>
                    @endif

                    @if ($product->is_featured)
                        <span class="absolute left-4 top-4 rounded-full bg-pine-600 px-3 py-1 text-[0.6875rem] font-bold uppercase tracking-wider text-white">
                            Unggulan
                        </span>
                    @endif
                </div>

                @if ($product->images->count() > 1)
                    <div class="mt-3 flex gap-2 overflow-x-auto no-scrollbar" role="list">
                        @foreach ($product->images as $index => $image)
                            <button
                                type="button"
                                class="h-16 w-16 shrink-0 overflow-hidden rounded-lg border-2 {{ $index === 0 ? 'border-forest-800' : 'border-vapor-200' }}"
                                data-gallery-thumb="{{ $image->url() }}"
                                aria-label="Lihat gambar {{ $index + 1 }}"
                            >
                                <img src="{{ $image->url() }}" alt="" class="h-full w-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-forest-800/10 px-3 py-1 text-xs font-bold text-forest-800">
                        {{ $product->category?->name }}
                    </span>
                    @foreach ($product->activities as $activity)
                        <a href="{{ route('catalog') }}?activity={{ urlencode($activity->name) }}" class="pill text-xs">
                            {{ $activity->name }}
                        </a>
                    @endforeach
                </div>

                <h1 class="display-lg mt-4">{{ $product->name }}</h1>

                <div class="mt-4 flex flex-wrap items-center gap-4">
                    <div class="flex items-center gap-1.5 text-sm font-semibold text-charcoal-800">
                        <x-ui.icon name="star" size="sm" class="text-pine-600"/>
                        {{ $product->condition_status }}
                    </div>

                    @if ($availableQty !== null)
                        <x-ui.status-badge
                            :label="$availableQty > 0 ? "{$availableQty} unit tersedia" : 'Penuh pada tanggal ini'"
                            :type="$availableQty > 0 ? 'success' : 'danger'"
                        />
                    @else
                        <x-ui.status-badge label="Cek tanggal untuk stok" type="info"/>
                    @endif
                </div>

                <p class="mt-5 text-base leading-relaxed text-moss-500">{{ $product->description }}</p>

                <div class="mt-6 rounded-2xl border border-vapor-200 bg-white p-5">
                    <p class="micro-label">Spesifikasi teknis</p>
                    <dl class="mt-3 divide-y divide-vapor-200">
                        @foreach (($product->specs ?? []) as $spec)
                            <div class="flex items-center justify-between gap-4 py-2.5">
                                <dt class="text-sm font-medium text-moss-500">{{ $spec['label'] }}</dt>
                                <dd class="text-sm font-bold text-charcoal-900 tabular text-right">{{ $spec['value'] }}</dd>
                            </div>
                        @endforeach
                        <div class="flex items-center justify-between gap-4 py-2.5">
                            <dt class="text-sm font-medium text-moss-500">Tarif harian</dt>
                            <dd class="text-lg font-bold text-forest-800 tabular">
                                Rp{{ number_format($product->daily_price, 0, ',', '.') }}
                            </dd>
                        </div>
                    </dl>
                </div>

                <form action="{{ route('cart.store') }}" method="POST" class="mt-6 rounded-2xl border border-vapor-200 bg-white p-5" data-booking-form>
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <p class="micro-label">Rencanakan sewa Anda</p>
                    <div class="mt-3">
                        <x-customer.date-selector
                            id="product-dates"
                            :pickup-value="$pickupDate"
                            :return-value="$returnDate"
                        />
                    </div>

                    <div class="mt-4 flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <p class="label mb-2">Jumlah</p>
                            <x-ui.quantity-selector
                                name="quantity"
                                :max="max(1, $availableQty ?? $product->total_stock)"
                                :value="1"
                                label="unit"
                            />
                            @if ($availableQty !== null)
                                <p class="mt-2 text-xs font-medium {{ $availableQty > 0 ? 'text-moss-500' : 'text-[#b42318]' }}">
                                    {{ $availableQty > 0 ? "Maks {$availableQty} unit pada tanggal ini" : 'Stok habis pada tanggal ini, coba tanggal lain' }}
                                </p>
                            @endif
                        </div>

                        <div class="text-right">
                            <p class="text-3xl font-bold text-alpine-950 tabular">
                                Rp{{ number_format($product->daily_price, 0, ',', '.') }}
                            </p>
                            <p class="text-xs font-semibold text-moss-500">per unit / hari</p>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary btn-lg mt-5 w-full"
                        @if ($availableQty !== null && $availableQty < 1) disabled @endif
                    >
                        <x-ui.icon name="cart" size="sm"/>
                        Tambah ke Keranjang
                    </button>
                </form>

                <div class="mt-6 divide-y divide-vapor-200 rounded-2xl border border-vapor-200 bg-white">
                    <details class="group p-5">
                        <summary class="flex cursor-pointer items-center justify-between text-sm font-bold text-charcoal-900">
                            Syarat sewa & panduan perawatan
                            <x-ui.icon name="chevron-down" size="sm" class="text-moss-500 transition-transform group-open:rotate-180"/>
                        </summary>
                        <ul class="mt-3 list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-moss-500">
                            <li>Kembalikan peralatan dalam kondisi bersih dan kering untuk menghindari biaya pembersihan.</li>
                            <li>Kerusakan atau bagian yang hilang dinilai saat pemeriksaan pengembalian.</li>
                            <li>Pengembalian terlambat dikenakan tarif hari tambahan per item.</li>
                            <li>Identitas yang valid diperlukan saat pengambilan.</li>
                        </ul>
                    </details>
                    <details class="group p-5">
                        <summary class="flex cursor-pointer items-center justify-between text-sm font-bold text-charcoal-900">
                            Logistik pengambilan & pengembalian
                            <x-ui.icon name="chevron-down" size="sm" class="text-moss-500 transition-transform group-open:rotate-180"/>
                        </summary>
                        <p class="mt-3 text-sm leading-relaxed text-moss-500">
                            Pengambilan dan pengembalian di basecamp Highland Trail No. 7, buka pukul 07.00 hingga 20.00.
                            Bawa referensi booking dan identitas yang sesuai.
                        </p>
                    </details>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script type="module">
            document.querySelectorAll('[data-gallery-thumb]').forEach((thumb) => {
                thumb.addEventListener('click', () => {
                    const main = document.querySelector('[data-gallery-main]');
                    if (main) main.src = thumb.getAttribute('data-gallery-thumb');
                    document.querySelectorAll('[data-gallery-thumb]').forEach((t) => {
                        t.classList.remove('border-forest-800');
                        t.classList.add('border-vapor-200');
                    });
                    thumb.classList.add('border-forest-800');
                    thumb.classList.remove('border-vapor-200');
                });
            });
        </script>
    @endpush
@endsection
