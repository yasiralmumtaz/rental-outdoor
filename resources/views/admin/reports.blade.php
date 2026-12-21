@extends('layouts.admin')

@section('pagetitle', 'Laporan')

@section('content')
    <div>
        <p class="micro-label">Analitik</p>
        <h2 class="display-md mt-1 text-xl">Laporan bisnis</h2>
    </div>

    <form method="GET" action="{{ route('admin.reports') }}" class="mt-5 flex flex-wrap items-end gap-3">
        <div>
            <label for="range" class="label">Periode</label>
            <select id="range" name="range" class="input !w-auto min-w-44" onchange="this.form.submit()">
                <option value="week" @selected($range === 'week')>Minggu ini</option>
                <option value="month" @selected($range === 'month')>Bulan ini</option>
                <option value="custom" @selected($range === 'custom')>Rentang tanggal kustom</option>
            </select>
        </div>
        @if ($range === 'custom')
            <div>
                <label for="from" class="label">Dari</label>
                <input type="date" id="from" name="from" value="{{ $from }}" class="input !w-auto tabular">
            </div>
            <div>
                <label for="to" class="label">Hingga</label>
                <input type="date" id="to" name="to" value="{{ $to }}" class="input !w-auto tabular">
            </div>
            <button type="submit" class="btn btn-secondary">Terapkan</button>
        @endif
    </form>

    <p class="mt-3 text-sm font-semibold text-moss-500 tabular">
        {{ \Illuminate\Support\Carbon::parse($from)->translatedFormat('j M Y') }} hingga {{ \Illuminate\Support\Carbon::parse($to)->translatedFormat('j M Y') }}
    </p>

    <div class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-admin.stat-card label="Pemesanan" :value="number_format($bookingCount)" icon="calendar" accent="forest"/>
        <x-admin.stat-card label="Pendapatan tercatat" :value="'Rp' . number_format($revenue, 0, ',', '.')" icon="wallet" accent="slate"/>
        <x-admin.stat-card label="Dari pembayaran DP" :value="'Rp' . number_format($dpRevenue, 0, ',', '.')" icon="chart" accent="pine"/>
        <x-admin.stat-card label="Dari pembayaran penuh" :value="'Rp' . number_format($fullRevenue, 0, ',', '.')" icon="chart" accent="sky"/>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <section class="overflow-hidden rounded-2xl border border-vapor-200 bg-white">
            <div class="border-b border-vapor-200 px-5 py-4">
                <h3 class="font-display text-lg font-semibold">Peralatan paling sering disewa</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-vapor-200 bg-mist-50 text-left">
                            <th class="px-5 py-3 font-bold text-moss-500">#</th>
                            <th class="px-5 py-3 font-bold text-moss-500">Peralatan</th>
                            <th class="px-5 py-3 font-bold text-moss-500">Kategori</th>
                            <th class="px-5 py-3 text-right font-bold text-moss-500">Kali disewa</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-vapor-200">
                        @forelse ($topProducts as $index => $product)
                            <tr>
                                <td class="px-5 py-3 tabular text-moss-500">{{ $index + 1 }}</td>
                                <td class="px-5 py-3 font-semibold text-charcoal-900">{{ $product->name }}</td>
                                <td class="px-5 py-3 text-moss-500">{{ $product->category?->name }}</td>
                                <td class="px-5 py-3 text-right font-bold tabular">{{ $product->times_rented }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-moss-500">Tidak ada aktivitas sewa pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="space-y-6">
            <section class="rounded-2xl border border-vapor-200 bg-white p-5">
                <h3 class="font-display text-lg font-semibold">Distribusi status pemesanan</h3>
                @php
                    $distTotal = max(1, $statusDistribution->sum());
                @endphp
                <div class="mt-4 space-y-3">
                    @forelse ($statusDistribution as $status => $total)
                        <div>
                            <div class="flex items-center justify-between text-xs font-semibold">
                                <span class="text-charcoal-800">{{ status_label($status) }}</span>
                                <span class="tabular text-moss-500">{{ $total }}</span>
                            </div>
                            <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-vapor-200">
                                <div class="h-full rounded-full bg-forest-800" style="width: {{ round($total / $distTotal * 100) }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-moss-500">Tidak ada pemesanan pada periode ini.</p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-2xl border border-vapor-200 bg-white p-5">
                <h3 class="font-display text-lg font-semibold">Pemesanan harian</h3>
                @php
                    $dailyMax = max(1, $dailyBookings->max('total'));
                @endphp
                <div class="mt-4 flex h-36 items-end gap-1.5">
                    @forelse ($dailyBookings as $day)
                        <div class="flex min-w-0 flex-1 flex-col items-center gap-1" title="{{ $day->day }}: {{ $day->total }}">
                            <span class="text-[0.5625rem] font-bold tabular text-moss-500">{{ $day->total }}</span>
                            <div
                                class="w-full rounded-t bg-pine-600"
                                style="height: {{ max(8, round($day->total / $dailyMax * 100)) }}%"
                            ></div>
                            <span class="text-[0.5rem] font-semibold tabular text-moss-400">
                                {{ \Illuminate\Support\Carbon::parse($day->day)->format('j') }}
                            </span>
                        </div>
                    @empty
                        <p class="text-sm text-moss-500">Tidak ada data harian pada periode ini.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection
