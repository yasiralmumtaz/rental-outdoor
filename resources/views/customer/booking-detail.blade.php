@extends('layouts.customer')

@section('pagetitle', 'Pemesanan ' . $booking->reference)

@section('content')
    <div class="container-page py-8 sm:py-12">
        <nav class="flex items-center gap-2 text-xs font-semibold text-moss-500" aria-label="Jejak navigasi">
            <a href="{{ route('history.index') }}" class="hover:text-forest-700">Riwayat sewa</a>
            <span aria-hidden="true">/</span>
            <span class="text-charcoal-900 tabular">{{ $booking->reference }}</span>
        </nav>

        <div class="mt-5 flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="micro-label">Detail pemesanan</p>
                <h1 class="display-lg mt-2 tabular">{{ $booking->reference }}</h1>
            </div>
            <div class="flex flex-wrap gap-2">
                <x-ui.status-badge :label="$booking->status" :type="match(true) {
                    $booking->status === 'Cancelled' => 'danger',
                    in_array($booking->status, ['Completed', 'Returned', 'Confirmed', 'Ready for Pickup']) => 'success',
                    $booking->status === 'Currently Rented' => 'info',
                    default => 'warning',
                }"/>
                <x-ui.status-badge :label="$booking->payment_status" :type="match(true) {
                    $booking->payment_status === 'Paid' => 'success',
                    $booking->payment_status === 'Rejected' => 'danger',
                    $booking->payment_status === 'Unpaid' => 'muted',
                    default => 'warning',
                }"/>
            </div>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_340px]">
            <div class="space-y-6">
                <section class="rounded-2xl border border-vapor-200 bg-white p-5 sm:p-6">
                    <h2 class="font-display text-xl font-semibold">Linimasa status</h2>
                    @php
                        $timeline = [
                            ['label' => 'Menunggu Konfirmasi', 'reached' => true],
                            ['label' => 'Pembayaran dikirim', 'reached' => in_array($booking->status, ['Payment Verification', 'Confirmed', 'Ready for Pickup', 'Currently Rented', 'Returned', 'Completed'], true) || $booking->payments->isNotEmpty()],
                            ['label' => 'Dikonfirmasi', 'reached' => in_array($booking->status, ['Confirmed', 'Ready for Pickup', 'Currently Rented', 'Returned', 'Completed'], true)],
                            ['label' => 'Siap Diambil', 'reached' => in_array($booking->status, ['Ready for Pickup', 'Currently Rented', 'Returned', 'Completed'], true)],
                            ['label' => 'Sedang Disewa', 'reached' => in_array($booking->status, ['Currently Rented', 'Returned', 'Completed'], true)],
                            ['label' => 'Dikembalikan & Selesai', 'reached' => in_array($booking->status, ['Returned', 'Completed'], true)],
                        ];
                    @endphp

                    <ol class="mt-5 space-y-0">
                        @foreach ($timeline as $index => $step)
                            <li class="relative flex gap-4 pb-6 last:pb-0">
                                @if ($index < count($timeline) - 1)
                                    <span class="absolute left-[11px] top-6 h-full w-0.5 {{ $step['reached'] && $timeline[$index + 1]['reached'] ? 'bg-forest-800' : 'bg-vapor-200' }}" aria-hidden="true"></span>
                                @endif
                                <span class="relative z-10 flex h-6 w-6 shrink-0 items-center justify-center rounded-full border-2 {{ $step['reached'] ? 'border-forest-800 bg-forest-800 text-white' : 'border-vapor-300 bg-white text-moss-300' }}">
                                    @if ($step['reached'])
                                        <x-ui.icon name="check" size="xs"/>
                                    @endif
                                </span>
                                <div class="pt-0.5">
                                    <p class="text-sm font-bold {{ $step['reached'] ? 'text-charcoal-900' : 'text-moss-400' }}">{{ $step['label'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </section>

                <section class="rounded-2xl border border-vapor-200 bg-white p-5 sm:p-6">
                    <h2 class="font-display text-xl font-semibold">Peralatan yang disewa</h2>
                    <div class="mt-4 overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-vapor-200 text-left">
                                    <th class="pb-2 font-bold text-moss-500">Item</th>
                                    <th class="pb-2 text-right font-bold text-moss-500">Jumlah</th>
                                    <th class="pb-2 text-right font-bold text-moss-500">Tarif</th>
                                    <th class="pb-2 text-right font-bold text-moss-500">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-vapor-200">
                                @foreach ($booking->items as $item)
                                    <tr>
                                        <td class="py-3 font-medium text-charcoal-900">{{ $item->product_name }}</td>
                                        <td class="py-3 text-right tabular">{{ $item->quantity }}</td>
                                        <td class="py-3 text-right tabular">Rp{{ number_format($item->daily_price, 0, ',', '.') }}</td>
                                        <td class="py-3 text-right font-bold tabular">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

                <section class="rounded-2xl border border-vapor-200 bg-white p-5 sm:p-6">
                    <h2 class="font-display text-xl font-semibold">Detail pelanggan</h2>
                    <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="micro-label">Nama</dt>
                            <dd class="mt-1 font-semibold text-charcoal-900">{{ $booking->customer_name }}</dd>
                        </div>
                        <div>
                            <dt class="micro-label">Telepon</dt>
                            <dd class="mt-1 font-semibold text-charcoal-900 tabular">{{ $booking->customer_phone }}</dd>
                        </div>
                        <div>
                            <dt class="micro-label">Email</dt>
                            <dd class="mt-1 font-semibold text-charcoal-900">{{ $booking->customer_email }}</dd>
                        </div>
                        <div>
                            <dt class="micro-label">Catatan pengambilan</dt>
                            <dd class="mt-1 font-semibold text-charcoal-900">{{ $booking->pickup_notes ?: 'Tidak ada' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="micro-label">Alamat</dt>
                            <dd class="mt-1 font-semibold text-charcoal-900">{{ $booking->customer_address }}</dd>
                        </div>
                    </dl>
                </section>
            </div>

            <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
                <div class="rounded-2xl border border-vapor-200 bg-white p-6">
                    <p class="micro-label">Rincian pembayaran</p>
                    <dl class="mt-4 space-y-2.5 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-moss-500">Subtotal</dt>
                            <dd class="font-bold tabular">Rp{{ number_format($booking->subtotal, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-moss-500">Total biaya</dt>
                            <dd class="font-bold tabular">Rp{{ number_format($booking->total_amount, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-moss-500">DP (50%)</dt>
                            <dd class="font-bold tabular">Rp{{ number_format($booking->dp_amount, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-moss-500">Lunas</dt>
                            <dd class="font-bold text-forest-700 tabular">Rp{{ number_format($booking->paid_amount, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between border-t border-vapor-200 pt-3">
                            <dt class="font-bold">Sisa</dt>
                            <dd class="font-bold text-pine-700 tabular">Rp{{ number_format($booking->remainingBalance(), 0, ',', '.') }}</dd>
                        </div>
                    </dl>

                    @if ($booking->payments->isNotEmpty())
                        @php $latest = $booking->payments()->latest('id')->first(); @endphp
                        <div class="mt-4 border-t border-vapor-200 pt-4">
                            <p class="micro-label">Pratinjau bukti</p>
                            <img src="{{ $latest->proofUrl() }}" alt="Bukti pembayaran" class="mt-2 h-24 w-full rounded-lg border border-vapor-200 object-cover">
                            <p class="mt-2 text-xs text-moss-500">{{ status_label($latest->status) }} · {{ $latest->created_at->translatedFormat('j M, H:i') }}</p>
                        </div>
                    @endif
                </div>

                <div class="rounded-2xl border border-vapor-200 bg-mist-100 p-5 text-sm">
                    <p class="micro-label">Pengambilan & pengembalian</p>
                    <p class="mt-2 font-semibold text-charcoal-900">Highland Trail No. 7 basecamp</p>
                    <p class="mt-1 text-moss-500">Buka 07:00 hingga 20:00. Bawa referensi ini dan identitas yang sesuai.</p>
                    <p class="mt-3 tabular text-moss-500">
                        Pengambilan {{ $booking->pickup_date->translatedFormat('D, j M Y') }}<br>
                        Pengembalian {{ $booking->return_date->translatedFormat('D, j M Y') }}
                    </p>
                </div>

                @if ($canCancel)
                    <form method="POST" action="{{ route('history.cancel', $booking) }}" onsubmit="return confirm('Batalkan pemesanan ini? Stok yang dipesan akan dilepas.');">
                        @csrf
                        <button type="submit" class="btn btn-outline w-full border-[#b42318]/40 text-[#b42318] hover:border-[#b42318] hover:bg-[#b42318]/8">
                            Batalkan Pemesanan
                        </button>
                    </form>
                @elseif (! in_array($booking->status, ['Cancelled', 'Completed']))
                    <p class="rounded-xl border border-vapor-200 bg-white p-4 text-xs text-moss-500">
                        Pembatalan hanya tersedia sebelum pengambilan. Hubungi basecamp untuk bantuan.
                    </p>
                @endif

                @if ($booking->payment_status !== 'Paid' && ! in_array($booking->status, ['Cancelled', 'Completed', 'Confirmed', 'Ready for Pickup', 'Currently Rented']))
                    <a href="{{ route('payment.show', $booking) }}" class="btn btn-primary w-full">
                        Lanjutkan Pembayaran
                    </a>
                @endif
            </aside>
        </div>
    </div>
@endsection
