@extends('layouts.admin')

@section('pagetitle', 'Periksa pengembalian')

@section('content')
    <a href="{{ route('admin.returns.index') }}" class="text-xs font-bold uppercase tracking-wide text-moss-500 hover:text-forest-700">Pengembalian</a>
    <h2 class="display-md mt-1 text-xl tabular">Periksa {{ $booking->reference }}</h2>
    <p class="mt-1 text-sm text-moss-500">
        {{ $booking->customer_name }} · jatuh tempo pengembalian {{ $booking->return_date->translatedFormat('D, j M Y') }}
    </p>

    <form method="POST" action="{{ route('admin.returns.store', $booking) }}" class="mt-6 grid gap-6 xl:grid-cols-[1fr_320px]">
        @csrf

        <div class="space-y-6">
            <section class="rounded-2xl border border-vapor-200 bg-white p-5 sm:p-6">
                <h3 class="font-display text-lg font-semibold">Waktu pengembalian</h3>
                <div class="mt-4 max-w-xs">
                    <label for="returned_at" class="label">Dikembalikan pada</label>
                    <input
                        type="datetime-local"
                        id="returned_at"
                        name="returned_at"
                        class="input tabular"
                        value="{{ old('returned_at', now()->format('Y-m-d\TH:i')) }}"
                        required
                    >
                    @error('returned_at')<p class="field-error">{{ $message }}</p>@enderror
                </div>
            </section>

            <section class="rounded-2xl border border-vapor-200 bg-white p-5 sm:p-6">
                <h3 class="font-display text-lg font-semibold">Pemeriksaan item</h3>
                <p class="mt-1 text-sm text-moss-500">
                    Unit baik dan rusak ringan kembali ke stok tersedia. Unit rusak dan hilang dipindah ke stok rusak.
                </p>

                <div class="mt-5 space-y-4">
                    @foreach ($booking->items as $index => $item)
                        <div class="rounded-xl border border-vapor-200 p-4">
                            <input type="hidden" name="items[{{ $index }}][booking_item_id]" value="{{ $item->id }}">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <p class="font-bold text-charcoal-900">{{ $item->product_name }}</p>
                                    <p class="text-xs text-moss-500 tabular">
                                        Jml {{ $item->quantity }} · Rp{{ number_format($item->daily_price, 0, ',', '.') }}/hari
                                    </p>
                                </div>
                                <select
                                    name="items[{{ $index }}][condition]"
                                    class="input !w-auto min-w-40"
                                    aria-label="Kondisi untuk {{ $item->product_name }}"
                                    required
                                >
                                    @foreach (['Good', 'Minor Wear', 'Damaged', 'Missing'] as $condition)
                                        <option value="{{ $condition }}">{{ ['Good' => 'Baik', 'Minor Wear' => 'Rusak ringan', 'Damaged' => 'Rusak', 'Missing' => 'Hilang'][$condition] ?? $condition }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mt-3">
                                <input
                                    type="text"
                                    name="items[{{ $index }}][notes]"
                                    class="input"
                                    placeholder="Catatan (opsional)"
                                    aria-label="Catatan untuk {{ $item->product_name }}"
                                >
                            </div>
                        </div>
                    @endforeach
                </div>
                @error('items')<p class="field-error">{{ $message }}</p>@enderror
            </section>
        </div>

        <aside class="space-y-4 xl:sticky xl:top-24 xl:self-start">
            <section class="rounded-2xl border border-vapor-200 bg-white p-6">
                <p class="micro-label">Biaya tambahan</p>
                <div class="mt-4 space-y-3">
                    <div>
                        <label for="late_charge" class="label">Denda keterlambatan (Rp)</label>
                        <input type="number" id="late_charge" name="late_charge" class="input tabular" value="{{ old('late_charge', 0) }}" min="0">
                        @error('late_charge')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="damage_charge" class="label">Biaya kerusakan (Rp)</label>
                        <input type="number" id="damage_charge" name="damage_charge" class="input tabular" value="{{ old('damage_charge', 0) }}" min="0">
                        @error('damage_charge')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="notes" class="label">Catatan pemeriksaan</label>
                        <textarea id="notes" name="notes" rows="3" class="input" placeholder="Catatan umum">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </section>

            <button type="submit" class="btn btn-primary btn-lg w-full">
                <x-ui.icon name="check" size="sm"/> Catat pengembalian & perbarui stok
            </button>

            <p class="rounded-xl border border-vapor-200 bg-mist-100 p-4 text-xs leading-relaxed text-moss-500">
                Pengiriman menandai pemesanan sebagai Dikembalikan dan menyesuaikan stok perawatan/rusak otomatis.
            </p>
        </aside>
    </form>
@endsection
