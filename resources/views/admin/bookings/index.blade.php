@extends('layouts.admin')

@section('pagetitle', 'Pemesanan')

@section('content')
    <div>
        <p class="micro-label">Operasional</p>
        <h2 class="display-md mt-1 text-xl">Manajemen pemesanan</h2>
    </div>

    <form method="GET" action="{{ route('admin.bookings.index') }}" class="mt-5 flex flex-wrap gap-2">
        <input type="search" name="q" value="{{ $search }}" placeholder="Referensi atau pelanggan" class="input max-w-xs" aria-label="Cari pemesanan">
        <select name="status" class="input max-w-[12rem]" aria-label="Filter status">
            <option value="">Semua status</option>
            @foreach ($statuses as $statusOption)
                <option value="{{ $statusOption }}" @selected($status === $statusOption)>{{ status_label($statusOption) }}</option>
            @endforeach
        </select>
        <input type="date" name="from" value="{{ $from }}" class="input !w-auto tabular" aria-label="Pengambilan dari">
        <input type="date" name="to" value="{{ $to }}" class="input !w-auto tabular" aria-label="Pengambilan hingga">
        <button type="submit" class="btn btn-outline">Filter</button>
    </form>

    <div class="mt-5 overflow-hidden rounded-2xl border border-vapor-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-vapor-200 bg-mist-50 text-left">
                        <th class="px-5 py-3 font-bold text-moss-500">Referensi</th>
                        <th class="px-5 py-3 font-bold text-moss-500">Pelanggan</th>
                        <th class="px-5 py-3 font-bold text-moss-500">Pengambilan</th>
                        <th class="px-5 py-3 font-bold text-moss-500">Pengembalian</th>
                        <th class="px-5 py-3 font-bold text-moss-500">Status</th>
                        <th class="px-5 py-3 font-bold text-moss-500">Pembayaran</th>
                        <th class="px-5 py-3 text-right font-bold text-moss-500">Total</th>
                        <th class="px-5 py-3 text-right font-bold text-moss-500"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-vapor-200">
                    @forelse ($bookings as $booking)
                        <tr class="hover:bg-mist-50">
                            <td class="px-5 py-3.5 font-bold tabular text-forest-700">{{ $booking->reference }}</td>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-charcoal-900">{{ $booking->customer_name }}</p>
                                <p class="text-xs text-moss-500">{{ $booking->customer_email }}</p>
                            </td>
                            <td class="px-5 py-3.5 tabular">{{ $booking->pickup_date->translatedFormat('j M Y') }}</td>
                            <td class="px-5 py-3.5 tabular">{{ $booking->return_date->translatedFormat('j M Y') }}</td>
                            <td class="px-5 py-3.5">
                                <x-ui.status-badge :label="$booking->status" :type="match(true) {
                                    $booking->status === 'Cancelled' => 'danger',
                                    in_array($booking->status, ['Completed', 'Returned', 'Confirmed']) => 'success',
                                    $booking->status === 'Currently Rented' => 'info',
                                    default => 'warning',
                                }"/>
                            </td>
                            <td class="px-5 py-3.5">
                                <x-ui.status-badge :label="$booking->payment_status" :type="match(true) {
                                    $booking->payment_status === 'Paid' => 'success',
                                    $booking->payment_status === 'Rejected' => 'danger',
                                    $booking->payment_status === 'Unpaid' => 'muted',
                                    default => 'warning',
                                }"/>
                            </td>
                            <td class="px-5 py-3.5 text-right font-bold tabular">Rp{{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-ghost btn-sm">Buka</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-8 text-center text-moss-500">Pemesanan tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">{{ $bookings->links() }}</div>
@endsection
