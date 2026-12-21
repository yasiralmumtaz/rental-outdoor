@extends('layouts.customer')

@section('pagetitle', 'Keranjang')

@section('content')
    <div class="container-page py-8 sm:py-12">
        <p class="micro-label">Langkah 1 dari 3</p>
        <h1 class="display-lg mt-2">Keranjang</h1>

        @if ($cart->isEmpty())
            <div class="mt-10 rounded-2xl border border-vapor-200 bg-white p-10 text-center">
                <x-ui.icon name="cart" size="lg" class="mx-auto text-moss-400"/>
                <h2 class="display-md mt-4 text-xl">Keranjang Anda kosong</h2>
                <p class="mt-2 text-sm text-moss-500">Jelajahi katalog dan tambahkan peralatan untuk tanggal perjalanan Anda.</p>
                <a href="{{ route('catalog') }}" class="btn btn-primary mt-5">Jelajahi Peralatan</a>
            </div>
        @else
            <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_360px]">
                <div class="space-y-4">
                    <div class="rounded-2xl border border-vapor-200 bg-white p-5">
                        <div class="flex flex-wrap items-end justify-between gap-4">
                            <div class="min-w-0 flex-1">
                                <p class="micro-label">Periode sewa</p>
                                <p class="mt-1 text-sm font-semibold text-charcoal-900 tabular">
                                    @if ($cart->pickup_date && $cart->return_date)
                                        {{ \Illuminate\Support\Carbon::parse($cart->pickup_date)->translatedFormat('D, j M Y') }}
                                        sampai
                                        {{ \Illuminate\Support\Carbon::parse($cart->return_date)->translatedFormat('D, j M Y') }}
                                        ({{ $days }} hari)
                                    @else
                                        Atur tanggal Anda
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    @foreach ($cart->lines() as $line)
                        <article class="rounded-2xl border border-vapor-200 bg-white p-4 sm:p-5" data-cart-line="{{ $line['id'] }}">
                            <div class="flex gap-4">
                                <div class="h-20 w-20 shrink-0 overflow-hidden rounded-xl bg-vapor-200 sm:h-24 sm:w-24">
                                    @if ($line['product']->images->isNotEmpty())
                                        <img src="{{ $line['product']->images->first()->url() }}" alt="" class="h-full w-full object-cover">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center">
                                            <x-ui.icon name="{{ $line['product']->category->icon ?? 'tent' }}" size="md" class="text-forest-800/50"/>
                                        </div>
                                    @endif
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-start justify-between gap-2">
                                        <div>
                                            <p class="micro-label">{{ $line['product']->category?->name }}</p>
                                            <h2 class="mt-0.5 font-display text-lg font-semibold text-alpine-950">
                                                <a href="{{ route('equipment.show', $line['product']->slug) }}" class="hover:text-forest-700">
                                                    {{ $line['product']->name }}
                                                </a>
                                            </h2>
                                            <p class="mt-1 text-sm font-semibold text-moss-500 tabular">
                                                Rp{{ number_format($line['product']->daily_price, 0, ',', '.') }} / hari
                                            </p>
                                        </div>

                                        <form method="POST" action="{{ route('cart.destroy', $line['id']) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="flex h-9 w-9 items-center justify-center rounded-lg text-[#b42318] hover:bg-[#b42318]/8" aria-label="Hapus {{ $line['product']->name }}">
                                                <x-ui.icon name="trash" size="sm"/>
                                            </button>
                                        </form>
                                    </div>

                                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                                        <form method="POST" action="{{ route('cart.update', $line['id']) }}" class="flex items-center gap-3" data-qty-form>
                                            @csrf
                                            @method('POST')
                                            <x-ui.quantity-selector
                                                name="quantity"
                                                :value="$line['quantity']"
                                                :max="max(1, $line['quantity'])"
                                                label="unit"
                                            />
                                            <button type="submit" class="btn btn-ghost btn-sm">Perbarui</button>
                                        </form>

                                        <p class="text-lg font-bold text-alpine-950 tabular">
                                            Rp{{ number_format($line['subtotal'], 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <aside class="lg:sticky lg:top-24 lg:self-start">
                    <div class="rounded-2xl border border-vapor-200 bg-white p-6">
                        <p class="micro-label">Ringkasan biaya</p>

                        <dl class="mt-4 space-y-3 text-sm">
                            <div class="flex items-center justify-between">
                                <dt class="text-moss-500">Durasi sewa</dt>
                                <dd class="font-bold text-charcoal-900 tabular">{{ $days }} hari</dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="text-moss-500">Subtotal item</dt>
                                <dd class="font-bold text-charcoal-900 tabular">Rp{{ number_format($cart->subtotal() / max(1, $days), 0, ',', '.') }}</dd>
                            </div>
                            <div class="divider flex items-center justify-between pt-3">
                                <dt class="font-bold text-charcoal-900">Total biaya sewa</dt>
                                <dd class="text-xl font-bold text-forest-800 tabular">Rp{{ number_format($subtotal, 0, ',', '.') }}</dd>
                            </div>
                        </dl>

                        <a href="{{ route('checkout.show') }}" class="btn btn-primary btn-lg mt-6 w-full">
                            Lanjut ke Checkout
                            <x-ui.icon name="arrow-right" size="sm"/>
                        </a>
                        <a href="{{ route('catalog') }}" class="btn btn-ghost mt-2 w-full">Lanjutkan menjelajahi</a>
                    </div>
                </aside>
            </div>
        @endif
    </div>
@endsection
