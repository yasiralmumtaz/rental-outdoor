@extends('layouts.admin')

@section('pagetitle', 'Tinjauan pembayaran')

@section('content')
    <a href="{{ route('admin.payments.index') }}" class="text-xs font-bold uppercase tracking-wide text-moss-500 hover:text-forest-700">Pembayaran</a>
    <div class="mt-1 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h2 class="display-md text-xl">Pembayaran #{{ $payment->id }}</h2>
            <p class="mt-1 text-sm text-moss-500 tabular">
                {{ $payment->booking?->reference }} · {{ $payment->created_at->translatedFormat('j M Y, H:i') }}
            </p>
        </div>
        <x-ui.status-badge :label="$payment->status" :type="match(true) {
            $payment->status === 'Paid' => 'success',
            $payment->status === 'Partially Paid' => 'info',
            $payment->status === 'Rejected' => 'danger',
            default => 'warning',
        }"/>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="rounded-2xl border border-vapor-200 bg-white p-5 sm:p-6">
            <h3 class="font-display text-lg font-semibold">Bukti transfer</h3>
            <div class="mt-4 overflow-hidden rounded-xl border border-vapor-200 bg-mist-100">
                <img src="{{ $payment->proofUrl() }}" alt="Bukti pembayaran untuk {{ $payment->booking?->reference }}" class="max-h-[28rem] w-full object-contain">
            </div>
            @if ($payment->reject_reason)
                <p class="mt-3 rounded-lg bg-[#b42318]/8 px-3 py-2 text-sm text-[#b42318]">
                    Ditolak: {{ $payment->reject_reason }}
                </p>
            @endif
        </section>

        <div class="space-y-6">
            <section class="rounded-2xl border border-vapor-200 bg-white p-5 sm:p-6">
                <h3 class="font-display text-lg font-semibold">Detail</h3>
                <dl class="mt-4 space-y-2.5 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-moss-500">Jumlah</dt>
                        <dd class="font-bold tabular">Rp{{ number_format($payment->amount, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-moss-500">Jenis</dt>
                        <dd class="font-bold uppercase">{{ payment_type_label($payment->payment_type) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-moss-500">Metode</dt>
                        <dd class="font-bold">{{ payment_method_label($payment->method) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-moss-500">Pelanggan</dt>
                        <dd class="font-bold">{{ $payment->booking?->customer_name }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-moss-500">Total pemesanan</dt>
                        <dd class="font-bold tabular">Rp{{ number_format($payment->booking?->total_amount ?? 0, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-moss-500">Sudah dibayar</dt>
                        <dd class="font-bold tabular">Rp{{ number_format($payment->booking?->paid_amount ?? 0, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between border-t border-vapor-200 pt-2">
                        <dt class="font-bold">Sisa tagihan</dt>
                        <dd class="font-bold text-pine-700 tabular">
                            Rp{{ number_format(max(0, ($payment->booking?->total_amount ?? 0) - ($payment->booking?->paid_amount ?? 0)), 0, ',', '.') }}
                        </dd>
                    </div>
                </dl>
            </section>

            @if ($payment->status === 'Pending Verification')
                <section class="rounded-2xl border border-vapor-200 bg-white p-5 sm:p-6">
                    <h3 class="font-display text-lg font-semibold">Aksi verifikasi</h3>

                    <form method="POST" action="{{ route('admin.payments.verify', $payment) }}" class="mt-4 space-y-3">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="action" value="approve">
                        <button type="submit" class="btn btn-primary w-full">
                            <x-ui.icon name="check" size="sm"/> Setujui pembayaran
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.payments.verify', $payment) }}" class="mt-3 space-y-3 border-t border-vapor-200 pt-4">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="action" value="reject">
                        <label for="reason" class="label">Alasan penolakan</label>
                        <textarea id="reason" name="reason" rows="2" class="input" placeholder="mis. jumlah bukti transfer tidak cocok" required></textarea>
                        <button type="submit" class="btn btn-outline w-full text-[#b42318] border-[#b42318]/40 hover:border-[#b42318]">
                            Tolak pembayaran
                        </button>
                    </form>
                </section>
            @endif

            <a href="{{ route('admin.bookings.show', $payment->booking_id) }}" class="btn btn-outline w-full">
                Buka detail pemesanan
            </a>
        </div>
    </div>
@endsection
