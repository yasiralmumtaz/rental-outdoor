@extends('layouts.customer')

@section('pagetitle', 'Pemesanan Dikonfirmasi')

@section('content')
    <div class="container-page py-10 sm:py-14">
        <div class="mx-auto max-w-3xl">
            <div class="rounded-2xl border border-forest-600/30 bg-forest-800/8 p-6 text-center sm:p-8">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-forest-800 text-white">
                    <x-ui.icon name="check" size="lg"/>
                </span>
                <p class="micro-label mt-4 text-forest-700">Pemesanan diterima</p>
                <h1 class="display-lg mt-2">Peralatan Anda telah dipesan</h1>
                <p class="mt-3 text-sm leading-relaxed text-moss-500 sm:text-base">
                    @if (in_array($booking->status, ['Payment Verification', 'Awaiting Payment'], true))
                        Unggah atau tunggu verifikasi pembayaran Anda, lalu kami akan mengonfirmasi pemesanan.
                    @elseif ($booking->status === 'Confirmed')
                        Pembayaran terverifikasi. Pemesanan Anda telah dikonfirmasi dan siap untuk penjadwalan pengambilan.
                    @else
                        Simpan referensi ini untuk semua komunikasi dengan tim basecamp kami.
                    @endif
                </p>

                <div class="mt-5 inline-flex items-center gap-3 rounded-xl border border-vapor-200 bg-white px-4 py-3">
                    <span class="text-lg font-bold tracking-wide text-alpine-950 tabular">{{ $booking->reference }}</span>
                    <button
                        type="button"
                        class="btn btn-outline btn-sm"
                        data-copy="{{ $booking->reference }}"
                        data-copy-label
                    >
                        Salin
                    </button>
                </div>
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-vapor-200 bg-white p-5">
                    <p class="micro-label">Jadwal Sewa</p>
                    <dl class="mt-3 space-y-2 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-moss-500">Pengambilan</dt>
                            <dd class="font-bold tabular">{{ $booking->pickup_date->translatedFormat('D, j M Y') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-moss-500">Pengembalian</dt>
                            <dd class="font-bold tabular">{{ $booking->return_date->translatedFormat('D, j M Y') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-moss-500">Durasi</dt>
                            <dd class="font-bold tabular">{{ $booking->rental_days }} hari</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-2xl border border-vapor-200 bg-white p-5">
                    <p class="micro-label">Ringkasan pembayaran</p>
                    <dl class="mt-3 space-y-2 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-moss-500">Total</dt>
                            <dd class="font-bold tabular">Rp{{ number_format($booking->total_amount, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-moss-500">Lunas</dt>
                            <dd class="font-bold text-forest-700 tabular">Rp{{ number_format($booking->paid_amount, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-moss-500">Sisa</dt>
                            <dd class="font-bold text-pine-700 tabular">Rp{{ number_format($booking->remainingBalance(), 0, ',', '.') }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="mt-6 rounded-2xl border border-vapor-200 bg-white p-5">
                <p class="micro-label">Peralatan yang disewa</p>
                <ul class="mt-3 divide-y divide-vapor-200">
                    @foreach ($booking->items as $item)
                        <li class="flex items-center justify-between gap-3 py-2.5 text-sm">
                            <span class="font-medium text-charcoal-900">{{ $item->product_name }}</span>
                            <span class="tabular text-moss-500">x{{ $item->quantity }} · Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:justify-center">
                <a href="{{ route('history.show', $booking) }}" class="btn btn-primary btn-lg">
                    Lihat Detail Pemesanan
                </a>
                <a href="{{ route('history.index') }}" class="btn btn-outline btn-lg">
                    Riwayat Sewa
                </a>
            </div>
        </div>
    </div>
@endsection
