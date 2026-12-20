@extends('layouts.admin')

@section('pagetitle', 'Pembayaran')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="micro-label">Keuangan</p>
            <h2 class="display-md mt-1 text-xl">Verifikasi pembayaran</h2>
        </div>
        <x-ui.status-badge :label="$pendingCount . ' menunggu'" :type="$pendingCount > 0 ? 'warning' : 'success'"/>
    </div>

    <form method="GET" action="{{ route('admin.payments.index') }}" class="mt-5 flex flex-wrap gap-2">
        <input type="search" name="q" value="{{ $search }}" placeholder="Referensi pemesanan" class="input max-w-xs" aria-label="Cari berdasarkan referensi">
        <select name="status" class="input max-w-[13rem]" aria-label="Filter status">
            <option value="">Semua status</option>
            @foreach (['Pending Verification', 'Paid', 'Partially Paid', 'Rejected'] as $statusOption)
                <option value="{{ $statusOption }}" @selected($status === $statusOption)>{{ status_label($statusOption) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline">Filter</button>
    </form>

    <div class="mt-5 overflow-hidden rounded-2xl border border-vapor-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-vapor-200 bg-mist-50 text-left">
                        <th class="px-5 py-3 font-bold text-moss-500">Pemesanan</th>
                        <th class="px-5 py-3 font-bold text-moss-500">Pelanggan</th>
                        <th class="px-5 py-3 font-bold text-moss-500">Metode</th>
                        <th class="px-5 py-3 text-right font-bold text-moss-500">Jumlah</th>
                        <th class="px-5 py-3 font-bold text-moss-500">Status</th>
                        <th class="px-5 py-3 font-bold text-moss-500">Dikirim</th>
                        <th class="px-5 py-3 text-right font-bold text-moss-500"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-vapor-200">
                    @forelse ($payments as $payment)
                        <tr class="hover:bg-mist-50">
                            <td class="px-5 py-3.5">
                                <a href="{{ route('admin.bookings.show', $payment->booking) }}" class="font-bold tabular text-forest-700 hover:underline">
                                    {{ $payment->booking?->reference }}
                                </a>
                                <p class="text-xs uppercase text-moss-500">{{ payment_type_label($payment->payment_type) }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-charcoal-900">{{ $payment->booking?->customer_name }}</td>
                            <td class="px-5 py-3.5 text-moss-500">{{ payment_method_label($payment->method) }}</td>
                            <td class="px-5 py-3.5 text-right font-bold tabular">Rp{{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5">
                                <x-ui.status-badge :label="$payment->status" :type="match(true) {
                                    $payment->status === 'Paid' => 'success',
                                    $payment->status === 'Partially Paid' => 'info',
                                    $payment->status === 'Rejected' => 'danger',
                                    default => 'warning',
                                }"/>
                            </td>
                            <td class="px-5 py-3.5 tabular text-moss-500">{{ $payment->created_at->translatedFormat('j M, H:i') }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('admin.payments.show', $payment) }}" class="btn btn-ghost btn-sm">
                                    {{ $payment->status === 'Pending Verification' ? 'Tinjau' : 'Buka' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-moss-500">Pembayaran tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">{{ $payments->links() }}</div>
@endsection
