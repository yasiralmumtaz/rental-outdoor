@extends('layouts.customer')

@section('pagetitle', 'Riwayat Sewa')

@section('content')
    <div class="container-page py-8 sm:py-12">
        <p class="micro-label">Sewa Anda</p>
        <h1 class="display-lg mt-2">Riwayat sewa</h1>

        @php
            $tabs = [
                'all' => 'Semua',
                'awaiting_payment' => 'Menunggu Pembayaran',
                'confirmed' => 'Dikonfirmasi',
                'rented' => 'Sedang Disewa',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
            ];
        @endphp

        <div class="mt-6 flex gap-2 overflow-x-auto no-scrollbar pb-1" role="tablist" aria-label="Filter status">
            @foreach ($tabs as $key => $label)
                <a
                    href="{{ route('history.index', array_filter(['status' => $key === 'all' ? null : $key])) }}"
                    class="pill shrink-0"
                    @class(['pill-active' => $activeFilter === $key])
                    role="tab"
                    @if ($activeFilter === $key) aria-current="page" @endif
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @if ($bookings->isEmpty())
            <div class="mt-8 rounded-2xl border border-vapor-200 bg-white p-10 text-center">
                <x-ui.icon name="history" size="lg" class="mx-auto text-moss-400"/>
                <h2 class="display-md mt-4 text-xl">Belum ada pemesanan di sini</h2>
                <p class="mt-2 text-sm text-moss-500">Saat Anda menyewa peralatan, pemesanan akan muncul di linimasa ini.</p>
                <a href="{{ route('catalog') }}" class="btn btn-primary mt-5">Jelajahi peralatan</a>
            </div>
        @else
            <div class="mt-6 space-y-4">
                @foreach ($bookings as $booking)
                    <a
                        href="{{ route('history.show', $booking) }}"
                        class="card block p-5 transition-shadow hover:shadow-raised"
                    >
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-bold tracking-wide text-alpine-950 tabular">{{ $booking->reference }}</p>
                                <p class="mt-1 text-sm text-moss-500 tabular">
                                    {{ $booking->pickup_date->translatedFormat('j M Y') }} hingga {{ $booking->return_date->translatedFormat('j M Y') }}
                                    · {{ $booking->items_count }} item
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                @php
                                    $statusType = match (true) {
                                        in_array($booking->status, ['Cancelled']) => 'danger',
                                        in_array($booking->status, ['Completed', 'Returned', 'Confirmed', 'Ready for Pickup']) => 'success',
                                        in_array($booking->status, ['Currently Rented']) => 'info',
                                        default => 'warning',
                                    };
                                    $payType = match (true) {
                                        $booking->payment_status === 'Paid' => 'success',
                                        $booking->payment_status === 'Rejected' => 'danger',
                                        $booking->payment_status === 'Unpaid' => 'muted',
                                        default => 'warning',
                                    };
                                @endphp
                                <x-ui.status-badge :label="$booking->status" :type="$statusType"/>
                                <x-ui.status-badge :label="$booking->payment_status" :type="$payType"/>
                            </div>
                        </div>

                        <div class="mt-4 flex items-end justify-between gap-3 border-t border-vapor-200 pt-3">
                            <span class="text-xs font-semibold uppercase tracking-wide text-moss-500">Total</span>
                            <span class="text-lg font-bold text-alpine-950 tabular">Rp{{ number_format($booking->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
@endsection
