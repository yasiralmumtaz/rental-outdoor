@extends('layouts.admin')

@section('pagetitle', 'Pengembalian')

@section('content')
    <div>
        <p class="micro-label">Operasional</p>
        <h2 class="display-md mt-1 text-xl">Antrean pengembalian</h2>
        <p class="mt-2 max-w-2xl text-sm text-moss-500">
            Periksa peralatan yang dikembalikan, catat kondisi, dan kembalikan unit baik ke stok tersedia.
        </p>
    </div>

    @php
        $groups = [
            ['label' => 'Terlambat', 'bookings' => $overdue, 'type' => 'danger'],
            ['label' => 'Jatuh tempo hari ini', 'bookings' => $dueToday, 'type' => 'warning'],
            ['label' => 'Mendatang', 'bookings' => $upcoming, 'type' => 'info'],
        ];
    @endphp

    <div class="mt-6 space-y-8">
        @foreach ($groups as $group)
            <section>
                <div class="flex items-center gap-3">
                    <h3 class="font-display text-lg font-semibold">{{ $group['label'] }}</h3>
                    <x-ui.status-badge :label="$group['bookings']->count() . ' pemesanan'" :type="$group['type']"/>
                </div>

                @if ($group['bookings']->isEmpty())
                    <p class="mt-3 rounded-xl border border-vapor-200 bg-white px-4 py-3 text-sm text-moss-500">
                        Tidak ada di antrean ini.
                    </p>
                @else
                    <div class="mt-3 overflow-hidden rounded-2xl border border-vapor-200 bg-white">
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b border-vapor-200 bg-mist-50 text-left">
                                        <th class="px-5 py-3 font-bold text-moss-500">Referensi</th>
                                        <th class="px-5 py-3 font-bold text-moss-500">Pelanggan</th>
                                        <th class="px-5 py-3 font-bold text-moss-500">Tanggal pengembalian</th>
                                        <th class="px-5 py-3 font-bold text-moss-500">Status</th>
                                        <th class="px-5 py-3 text-right font-bold text-moss-500"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-vapor-200">
                                    @foreach ($group['bookings'] as $booking)
                                        <tr class="hover:bg-mist-50">
                                            <td class="px-5 py-3.5 font-bold tabular text-forest-700">{{ $booking->reference }}</td>
                                            <td class="px-5 py-3.5">{{ $booking->customer_name }}</td>
                                            <td class="px-5 py-3.5 tabular">{{ $booking->return_date->translatedFormat('D, j M Y') }}</td>
                                            <td class="px-5 py-3.5">
                                                <x-ui.status-badge :label="$booking->status" type="info"/>
                                            </td>
                                            <td class="px-5 py-3.5 text-right">
                                                <a href="{{ route('admin.returns.inspect', $booking) }}" class="btn btn-secondary btn-sm">
                                                    Periksa
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </section>
        @endforeach
    </div>
@endsection
