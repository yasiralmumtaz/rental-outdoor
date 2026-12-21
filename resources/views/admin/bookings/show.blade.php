@extends('layouts.admin')

@section('pagetitle', 'Pemesanan ' . $booking->reference)

@section('content')
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <a href="{{ route('admin.bookings.index') }}" class="text-xs font-bold uppercase tracking-wide text-moss-500 hover:text-forest-700">Pemesanan</a>
            <h2 class="display-md mt-1 text-xl tabular">{{ $booking->reference }}</h2>
            <p class="mt-1 text-sm text-moss-500">Dibuat {{ $booking->created_at->translatedFormat('j M Y, H:i') }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-ui.status-badge :label="$booking->status" :type="match(true) {
                $booking->status === 'Cancelled' => 'danger',
                in_array($booking->status, ['Completed', 'Returned', 'Confirmed']) => 'success',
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

    <div class="mt-6 grid gap-6 xl:grid-cols-[1fr_340px]">
        <div class="space-y-6">
            <section class="rounded-2xl border border-vapor-200 bg-white p-5 sm:p-6">
                <h3 class="font-display text-lg font-semibold">Progres status</h3>

                @if ($nextStatuses)
                    <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" class="mt-4 flex flex-wrap items-end gap-3">
                        @csrf
                        @method('PATCH')
                        <div class="min-w-56">
                            <label for="status" class="label">Lanjutkan ke</label>
                            <select id="status" name="status" class="input" required>
                                @foreach ($nextStatuses as $next)
                                    <option value="{{ $next }}">{{ $next }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-secondary">Perbarui status</button>
                    </form>
                @else
                    <p class="mt-3 text-sm text-moss-500">Tidak ada transisi status lanjutan dari {{ status_label($booking->status) }}.</p>
                @endif
            </section>

            <section class="rounded-2xl border border-vapor-200 bg-white p-5 sm:p-6">
                <h3 class="font-display text-lg font-semibold">Pelanggan</h3>
                <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="micro-label">Nama</dt>
                        <dd class="mt-1 font-semibold">{{ $booking->customer_name }}</dd>
                    </div>
                    <div>
                        <dt class="micro-label">Email</dt>
                        <dd class="mt-1 font-semibold">{{ $booking->customer_email }}</dd>
                    </div>
                    <div>
                        <dt class="micro-label">Telepon</dt>
                        <dd class="mt-1 font-semibold tabular">{{ $booking->customer_phone }}</dd>
                    </div>
                    <div>
                        <dt class="micro-label">Akun</dt>
                        <dd class="mt-1 font-semibold">{{ $booking->user?->email ?? '-' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="micro-label">Alamat</dt>
                        <dd class="mt-1 font-semibold">{{ $booking->customer_address }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="micro-label">Catatan pengambilan</dt>
                        <dd class="mt-1 font-semibold">{{ $booking->pickup_notes ?: 'Tidak ada' }}</dd>
                    </div>
                </dl>
            </section>

            <section class="overflow-hidden rounded-2xl border border-vapor-200 bg-white">
                <div class="border-b border-vapor-200 px-5 py-4">
                    <h3 class="font-display text-lg font-semibold">Peralatan yang disewa</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-vapor-200 bg-mist-50 text-left">
                                <th class="px-5 py-3 font-bold text-moss-500">Item</th>
                                <th class="px-5 py-3 text-right font-bold text-moss-500">Jumlah</th>
                                <th class="px-5 py-3 text-right font-bold text-moss-500">Tarif</th>
                                <th class="px-5 py-3 text-right font-bold text-moss-500">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-vapor-200">
                            @foreach ($booking->items as $item)
                                <tr>
                                    <td class="px-5 py-3 font-semibold">{{ $item->product_name }}</td>
                                    <td class="px-5 py-3 text-right tabular">{{ $item->quantity }}</td>
                                    <td class="px-5 py-3 text-right tabular">Rp{{ number_format($item->daily_price, 0, ',', '.') }}</td>
                                    <td class="px-5 py-3 text-right font-bold tabular">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="rounded-2xl border border-vapor-200 bg-white p-5 sm:p-6">
                <h3 class="font-display text-lg font-semibold">Catatan administrasi</h3>
                <form method="POST" action="{{ route('admin.bookings.notes', $booking) }}" class="mt-4">
                    @csrf
                    @method('PATCH')
                    <textarea name="admin_notes" rows="3" class="input" placeholder="Catatan internal yang hanya terlihat oleh staf">{{ old('admin_notes', $booking->admin_notes) }}</textarea>
                    @error('admin_notes')<p class="field-error">{{ $message }}</p>@enderror
                    <button type="submit" class="btn btn-secondary mt-3">Simpan catatan</button>
                </form>
            </section>
        </div>

        <aside class="space-y-4 xl:sticky xl:top-24 xl:self-start">
            <section class="rounded-2xl border border-vapor-200 bg-white p-6">
                <p class="micro-label">Jadwal</p>
                <dl class="mt-3 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-moss-500">Pengambilan</dt>
                        <dd class="font-bold tabular">{{ $booking->pickup_date->translatedFormat('j M Y') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-moss-500">Pengembalian</dt>
                        <dd class="font-bold tabular">{{ $booking->return_date->translatedFormat('j M Y') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-moss-500">Durasi</dt>
                        <dd class="font-bold tabular">{{ $booking->rental_days }} hari</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-moss-500">Diambil pada</dt>
                        <dd class="font-bold tabular">{{ $booking->picked_up_at?->translatedFormat('j M, H:i') ?: '-' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-moss-500">Dikembalikan pada</dt>
                        <dd class="font-bold tabular">{{ $booking->returned_at?->translatedFormat('j M, H:i') ?: '-' }}</dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-2xl border border-vapor-200 bg-white p-6">
                <p class="micro-label">Ringkasan pembayaran</p>
                <dl class="mt-3 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-moss-500">Total</dt>
                        <dd class="font-bold tabular">Rp{{ number_format($booking->total_amount, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-moss-500">DP jatuh tempo</dt>
                        <dd class="font-bold tabular">Rp{{ number_format($booking->dp_amount, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-moss-500">Terbayar</dt>
                        <dd class="font-bold text-forest-700 tabular">Rp{{ number_format($booking->paid_amount, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between border-t border-vapor-200 pt-2">
                        <dt class="font-bold">Sisa tagihan</dt>
                        <dd class="font-bold text-pine-700 tabular">Rp{{ number_format($booking->remainingBalance(), 0, ',', '.') }}</dd>
                    </div>
                </dl>

                @if ($booking->payments->isNotEmpty())
                    <a href="{{ route('admin.payments.show', $booking->payments()->latest('id')->first()) }}" class="btn btn-outline btn-sm mt-4 w-full">
                        Buka pembayaran terakhir
                    </a>
                @endif
            </section>
        </aside>
    </div>
@endsection
