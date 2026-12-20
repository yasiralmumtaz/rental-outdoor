@extends('layouts.customer')

@section('pagetitle', 'Sewa ' . $package->name)

@section('content')
    <div class="container-page py-8 sm:py-12">
        <nav class="flex items-center gap-2 text-xs font-semibold text-moss-500" aria-label="Jejak navigasi">
            <a href="{{ route('home') }}" class="hover:text-forest-700">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('home') }}#packages" class="hover:text-forest-700">Paket</a>
            <span aria-hidden="true">/</span>
            <span class="text-charcoal-900">{{ $package->name }}</span>
        </nav>

        <p class="micro-label mt-6">Checkout paket</p>
        <h1 class="display-lg mt-2">{{ $package->name }}</h1>
        <p class="mt-3 max-w-2xl text-base leading-relaxed text-moss-500">{{ $package->description }}</p>

        @if ($errors->has('package'))
            <div class="mt-6 rounded-xl border border-[#b42318]/30 bg-[#b42318]/5 px-4 py-3 text-sm font-medium text-[#b42318]" role="alert">
                {{ $errors->first('package') }}
            </div>
        @endif

        @if ($availability && ! $availability['available'])
            <div class="mt-6 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-900" role="alert">
                {{ $availability['message'] }}
            </div>
        @endif

        <form action="{{ route('packages.checkout.store', ['package' => $package->slug]) }}" method="POST" class="mt-8 grid gap-8 lg:grid-cols-[1fr_380px]">
            @csrf

            <div class="space-y-6">
                <section class="rounded-2xl border border-vapor-200 bg-white p-5 sm:p-6">
                    <h2 class="font-display text-xl font-semibold">Jadwal sewa</h2>
                    <p class="mt-1 text-sm text-moss-500">Pilih tanggal pengambilan dan pengembalian paket.</p>

                    <div class="mt-5">
                        <x-customer.date-selector
                            id="package-dates"
                            :pickup-value="$pickupDate"
                            :return-value="$returnDate"
                        />
                    </div>
                    @error('pickup_date')<p class="field-error">{{ $message }}</p>@enderror
                    @error('return_date')<p class="field-error">{{ $message }}</p>@enderror
                </section>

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
                            @error('pickup_notes')<p class="field-error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </section>

                <section class="rounded-2xl border border-vapor-200 bg-white p-5 sm:p-6">
                    <h2 class="font-display text-xl font-semibold">Perjanjian sewa</h2>
                    <label class="mt-4 flex cursor-pointer items-start gap-3">
                        <input type="checkbox" name="agree_terms" value="1" class="mt-1 h-4 w-4 rounded border-vapor-300 accent-forest-800" required @checked(old('agree_terms'))>
                        <span class="text-sm leading-relaxed text-moss-500">
                            Saya setuju dengan syarat sewa, tanggung jawab atas kerusakan atau kehilangan, dan memahami bahwa kondisi peralatan diverifikasi saat pemeriksaan pengembalian.
                        </span>
                    </label>
                    @error('agree_terms')<p class="field-error">{{ $message }}</p>@enderror
                </section>
            </div>

            <aside class="lg:sticky lg:top-24 lg:self-start">
                <div class="rounded-2xl border border-vapor-200 bg-white p-6">
                    <p class="micro-label">Isi paket</p>

                    <ul class="mt-4 space-y-3">
                        @foreach ($package->items as $item)
                            <li class="flex items-start justify-between gap-3 text-sm">
                                <span class="text-charcoal-900">
                                    {{ $item->product?->name }}
                                    @if ($item->quantity > 1)
                                        <span class="text-moss-500 tabular">x{{ $item->quantity }}</span>
                                    @endif
                                </span>
                                <x-ui.icon name="check" size="xs" class="mt-1 shrink-0 text-pine-600"/>
                            </li>
                        @endforeach
                    </ul>

                    <dl class="mt-4 space-y-2 border-t border-vapor-200 pt-4 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-moss-500">Tarif paket</dt>
                            <dd class="font-semibold tabular">Rp{{ number_format((float) $package->daily_price, 0, ',', '.') }} / hari</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-moss-500">Durasi</dt>
                            <dd class="font-semibold tabular"><span data-package-days>1</span> hari</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-moss-500">Subtotal</dt>
                            <dd class="font-semibold tabular" data-package-subtotal>Rp{{ number_format((float) $package->daily_price, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex items-center justify-between border-t border-vapor-200 pt-3">
                            <dt class="font-bold text-charcoal-900">Total</dt>
                            <dd class="text-xl font-bold text-forest-800 tabular" data-package-total>Rp{{ number_format((float) $package->daily_price, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between text-xs">
                            <dt class="text-moss-500">Uang muka 50% wajib dibayar</dt>
                            <dd class="font-bold text-pine-700 tabular" data-package-dp>Rp{{ number_format((int) ceil((float) $package->daily_price * 0.5), 0, ',', '.') }}</dd>
                        </div>
                    </dl>

                    <button type="submit" class="btn btn-primary btn-lg mt-6 w-full">
                        Konfirmasi & Lanjut ke Pembayaran
                        <x-ui.icon name="arrow-right" size="sm"/>
                    </button>
                    <a href="{{ route('home') }}#packages" class="btn btn-ghost mt-2 w-full">Kembali ke paket</a>
                    <p class="mt-4 text-center text-xs leading-relaxed text-moss-500">
                        Stok setiap item paket divalidasi terhadap booking yang tumpang tindih pada tanggal pilihan Anda.
                    </p>
                </div>
            </aside>
        </form>
    </div>

    @push('scripts')
        <script>
            (() => {
                const dailyPrice = Number(@json((float) $package->daily_price));
                const pickup = document.getElementById('package-dates-pickup');
                const returnInput = document.getElementById('package-dates-return');
                const daysEl = document.querySelector('[data-package-days]');
                const subtotalEl = document.querySelector('[data-package-subtotal]');
                const totalEl = document.querySelector('[data-package-total]');
                const dpEl = document.querySelector('[data-package-dp]');
                const money = new Intl.NumberFormat('id-ID');

                const update = () => {
                    if (!pickup || !returnInput || !pickup.value || !returnInput.value) return;
                    const start = new Date(pickup.value + 'T00:00:00');
                    const end = new Date(returnInput.value + 'T00:00:00');
                    const days = Math.max(0, Math.round((end - start) / 86400000));
                    if (days < 1) return;
                    const total = Math.round(dailyPrice * days);
                    if (daysEl) daysEl.textContent = String(days);
                    if (subtotalEl) subtotalEl.textContent = 'Rp' + money.format(total);
                    if (totalEl) totalEl.textContent = 'Rp' + money.format(total);
                    if (dpEl) dpEl.textContent = 'Rp' + money.format(Math.ceil(total * 0.5));
                };

                pickup?.addEventListener('change', () => {
                    if (returnInput && returnInput.value <= pickup.value) {
                        const next = new Date(pickup.value + 'T00:00:00');
                        next.setDate(next.getDate() + 1);
                        returnInput.value = next.toISOString().slice(0, 10);
                    }
                    update();
                });
                returnInput?.addEventListener('change', update);
                update();
            })();
        </script>
    @endpush
@endsection
