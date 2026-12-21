@extends('layouts.customer')

@section('pagetitle', 'Checkout')

@section('content')
    <div class="container-page py-8 sm:py-12">
        <p class="micro-label">Langkah 2 dari 3</p>
        <h1 class="display-lg mt-2">Checkout</h1>

        <form action="{{ route('checkout.store') }}" method="POST" class="mt-8 grid gap-8 lg:grid-cols-[1fr_380px]">
            @csrf

            <div class="space-y-6">
                <section class="rounded-2xl border border-vapor-200 bg-white p-5 sm:p-6">
                    <h2 class="font-display text-xl font-semibold">Informasi Pelanggan</h2>
                    <p class="mt-1 text-sm text-moss-500">Digunakan untuk verifikasi pengambilan dan kontak.</p>

                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="full_name" class="label">Nama lengkap</label>
                            <input type="text" id="full_name" name="full_name" class="input" value="{{ old('full_name', $user->name) }}" required autofocus>
                            @error('full_name')<p class="field-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="label">Alamat email</label>
                            <input type="email" id="email" name="email" class="input" value="{{ old('email', $user->email) }}" required>
                            @error('email')<p class="field-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="phone" class="label">Nomor telepon</label>
                            <input type="tel" id="phone" name="phone" class="input" value="{{ old('phone', $user->phone) }}" required>
                            @error('phone')<p class="field-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="address" class="label">Alamat lengkap</label>
                            <textarea id="address" name="address" rows="3" class="input" required>{{ old('address', $user->address) }}</textarea>
                            @error('address')<p class="field-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="pickup_notes" class="label">Catatan pengambilan <span class="font-normal text-moss-400">(opsional)</span></label>
                            <textarea id="pickup_notes" name="pickup_notes" rows="2" class="input" placeholder="Jam tiba, catatan kendaraan, permintaan khusus">{{ old('pickup_notes') }}</textarea>
                        </div>
                    </div>
                </section>

                <section class="rounded-2xl border border-vapor-200 bg-white p-5 sm:p-6">
                    <h2 class="font-display text-xl font-semibold">Jadwal sewa</h2>
                    <div class="mt-4 rounded-xl border border-vapor-200 bg-mist-50 p-4">
                        <div class="flex flex-wrap gap-6 text-sm">
                            <div>
                                <p class="micro-label">Pengambilan</p>
                                <p class="mt-1 font-bold text-charcoal-900 tabular">
                                    {{ \Illuminate\Support\Carbon::parse($cart->pickup_date)->translatedFormat('D, j M Y') }}
                                </p>
                            </div>
                            <div>
                                <p class="micro-label">Pengembalian</p>
                                <p class="mt-1 font-bold text-charcoal-900 tabular">
                                    {{ \Illuminate\Support\Carbon::parse($cart->return_date)->translatedFormat('D, j M Y') }}
                                </p>
                            </div>
                            <div>
                                <p class="micro-label">Durasi</p>
                                <p class="mt-1 font-bold text-charcoal-900 tabular">{{ $days }} hari</p>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="rounded-2xl border border-vapor-200 bg-white p-5 sm:p-6">
                    <h2 class="font-display text-xl font-semibold">Perjanjian sewa</h2>
                    <label class="mt-4 flex cursor-pointer items-start gap-3">
                        <input type="checkbox" name="agree_terms" value="1" class="mt-1 h-4 w-4 rounded border-vapor-300 accent-forest-800" required>
                        <span class="text-sm leading-relaxed text-moss-500">
                            Saya setuju dengan syarat sewa, tanggung jawab atas kerusakan atau kehilangan, dan memahami bahwa kondisi peralatan diverifikasi saat pemeriksaan pengembalian.
                        </span>
                    </label>
                    @error('agree_terms')<p class="field-error">{{ $message }}</p>@enderror
                </section>
            </div>

            <aside class="lg:sticky lg:top-24 lg:self-start">
                <div class="rounded-2xl border border-vapor-200 bg-white p-6">
                    <p class="micro-label">Ringkasan pesanan</p>

                    <ul class="mt-4 space-y-3">
                        @foreach ($lines as $line)
                            <li class="flex items-start justify-between gap-3 text-sm">
                                <span class="text-charcoal-900">
                                    {{ $line['product']->name }}
                                    <span class="text-moss-500 tabular">x{{ $line['quantity'] }}</span>
                                </span>
                                <span class="shrink-0 font-bold tabular">Rp{{ number_format($line['subtotal'], 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <dl class="mt-4 space-y-2 border-t border-vapor-200 pt-4 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-moss-500">Durasi</dt>
                            <dd class="font-semibold tabular">{{ $days }} hari</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-moss-500">Subtotal</dt>
                            <dd class="font-semibold tabular">Rp{{ number_format($subtotal, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex items-center justify-between border-t border-vapor-200 pt-3">
                            <dt class="font-bold text-charcoal-900">Total</dt>
                            <dd class="text-xl font-bold text-forest-800 tabular">Rp{{ number_format($subtotal, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between text-xs">
                            <dt class="text-moss-500">Uang muka 50% wajib dibayar</dt>
                            <dd class="font-bold text-pine-700 tabular">Rp{{ number_format((int) ceil($subtotal * 0.5), 0, ',', '.') }}</dd>
                        </div>
                    </dl>

                    <button type="submit" class="btn btn-primary btn-lg mt-6 w-full">
                        Konfirmasi & Lanjut ke Pembayaran
                        <x-ui.icon name="arrow-right" size="sm"/>
                    </button>
                    <a href="{{ route('cart.index') }}" class="btn btn-ghost mt-2 w-full">Kembali ke keranjang</a>
                </div>
            </aside>
        </form>
    </div>
@endsection
