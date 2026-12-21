@extends('layouts.admin')

@section('pagetitle', 'Dashboard')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-admin.stat-card label="Total unit peralatan" :value="number_format($totalUnits)" icon="package" accent="forest"/>
        <x-admin.stat-card label="Sewa aktif" :value="number_format($activeRentals)" icon="tent" accent="pine"/>
        <x-admin.stat-card label="Verifikasi tertunda" :value="number_format($pendingVerifications)" icon="wallet" accent="sky"/>
        <x-admin.stat-card label="Pendapatan terverifikasi" :value="'Rp' . number_format($verifiedRevenue, 0, ',', '.')" icon="chart" accent="slate"/>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1fr_360px]">
        <section class="overflow-hidden rounded-2xl border border-vapor-200 bg-white">
            <div class="flex items-center justify-between border-b border-vapor-200 px-5 py-4">
                <h2 class="font-display text-lg font-semibold">Pemesanan terbaru</h2>
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-ghost btn-sm">Lihat semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-vapor-200 bg-mist-50 text-left">
                            <th class="px-5 py-3 font-bold text-moss-500">Referensi</th>
                            <th class="px-5 py-3 font-bold text-moss-500">Pelanggan</th>
                            <th class="px-5 py-3 font-bold text-moss-500">Tanggal</th>
                            <th class="px-5 py-3 font-bold text-moss-500">Status</th>
                            <th class="px-5 py-3 text-right font-bold text-moss-500">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-vapor-200">
                        @forelse ($recentBookings as $booking)
                            <tr class="hover:bg-mist-50">
                                <td class="px-5 py-3">
                                    <a href="{{ route('admin.bookings.show', $booking) }}" class="font-bold text-forest-700 hover:underline tabular">
                                        {{ $booking->reference }}
                                    </a>
                                </td>
                                <td class="px-5 py-3 text-charcoal-900">{{ $booking->customer_name }}</td>
                                <td class="px-5 py-3 tabular text-moss-500">
                                    {{ $booking->pickup_date->translatedFormat('j M') }} - {{ $booking->return_date->translatedFormat('j M') }}
                                </td>
                                <td class="px-5 py-3">
                                    <x-ui.status-badge :label="$booking->status" :type="match(true) {
                                        $booking->status === 'Cancelled' => 'danger',
                                        in_array($booking->status, ['Completed', 'Returned', 'Confirmed']) => 'success',
                                        $booking->status === 'Currently Rented' => 'info',
                                        default => 'warning',
                                    }"/>
                                </td>
                                <td class="px-5 py-3 text-right font-bold tabular">Rp{{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-moss-500">Belum ada pemesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="space-y-6">
            <section class="rounded-2xl border border-vapor-200 bg-white p-5">
                <h2 class="font-display text-lg font-semibold">Kondisi inventaris</h2>
                @php
                    $totalUnitsAll = max(1, array_sum($inventory));
                @endphp
                <div class="mt-4 space-y-3">
                    @foreach ([
                        ['label' => 'Tersedia', 'value' => $inventory['available'], 'class' => 'bg-forest-800'],
                        ['label' => 'Dipesan', 'value' => $inventory['reserved'], 'class' => 'bg-pine-600'],
                        ['label' => 'Sedang disewa', 'value' => $inventory['rented'], 'class' => 'bg-sky-400'],
                        ['label' => 'Perawatan', 'value' => $inventory['maintenance'], 'class' => 'bg-moss-400'],
                        ['label' => 'Rusak', 'value' => $inventory['damaged'], 'class' => 'bg-[#b42318]'],
                    ] as $row)
                        <div>
                            <div class="flex items-center justify-between text-xs font-semibold">
                                <span class="text-charcoal-800">{{ $row['label'] }}</span>
                                <span class="tabular text-moss-500">{{ $row['value'] }}</span>
                            </div>
                            <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-vapor-200">
                                <div class="h-full rounded-full {{ $row['class'] }}" style="width: {{ min(100, round($row['value'] / $totalUnitsAll * 100)) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="rounded-2xl border border-vapor-200 bg-white p-5">
                <h2 class="font-display text-lg font-semibold">Bulan ini</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-moss-500">Pemesanan dibuat</dt>
                        <dd class="font-bold tabular">{{ $monthlyBookings }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-moss-500">Pendapatan tercatat</dt>
                        <dd class="font-bold text-forest-700 tabular">Rp{{ number_format($monthlyRevenue, 0, ',', '.') }}</dd>
                    </div>
                </dl>

                <div class="mt-5">
                    <p class="micro-label">Distribusi status pemesanan</p>
                    <ul class="mt-2 space-y-1.5">
                        @forelse ($statusDistribution as $status => $total)
                            <li class="flex items-center justify-between text-xs">
                                <span class="font-semibold text-charcoal-800">{{ status_label($status) }}</span>
                                <span class="tabular text-moss-500">{{ $total }}</span>
                            </li>
                        @empty
                            <li class="text-xs text-moss-500">Belum ada data.</li>
                        @endforelse
                    </ul>
                </div>
            </section>
        </div>
    </div>
@endsection
