@extends('layouts.customer')

@section('pagetitle', 'Pembayaran')

@section('content')
    <div class="container-page py-8 sm:py-12">
        <p class="micro-label">Langkah 3 dari 3 // {{ $booking->reference }}</p>
        <h1 class="display-lg mt-2">Selesaikan pembayaran Anda</h1>

        <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_360px]">
            <div class="space-y-6">
                <section class="rounded-2xl border border-vapor-200 bg-white p-5 sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="font-display text-xl font-semibold">Jenis pembayaran</h2>
                        <x-ui.status-badge :label="$booking->payment_status" :type="$booking->payment_status === 'Paid' ? 'success' : ($booking->payment_status === 'Rejected' ? 'danger' : 'warning')"/>
                    </div>

                    <div class="mt-4 grid gap-3 sm:grid-cols-2" role="radiogroup" aria-label="Jenis pembayaran">
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_type" value="dp" class="peer sr-only" checked data-payment-type>
                            <div class="rounded-xl border-2 border-vapor-300 p-4 transition-colors peer-checked:border-pine-600 peer-checked:bg-pine-600/8">
                                <p class="text-sm font-bold text-charcoal-900">DP (50%)</p>
                                <p class="mt-1 text-xl font-bold text-pine-700 tabular">Rp{{ number_format($dpAmount, 0, ',', '.') }}</p>
                                <p class="mt-1 text-xs text-moss-500">Sisa tagihan dibayar saat pengambilan</p>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_type" value="full" class="peer sr-only" data-payment-type>
                            <div class="rounded-xl border-2 border-vapor-300 p-4 transition-colors peer-checked:border-forest-800 peer-checked:bg-forest-800/8">
                                <p class="text-sm font-bold text-charcoal-900">Pelunasan (100%)</p>
                                <p class="mt-1 text-xl font-bold text-forest-800 tabular">Rp{{ number_format($booking->total_amount, 0, ',', '.') }}</p>
                                <p class="mt-1 text-xs text-moss-500">Lunasi seluruhnya di muka</p>
                            </div>
                        </label>
                    </div>
                </section>

                <section class="rounded-2xl border border-vapor-200 bg-white p-5 sm:p-6">
                    <h2 class="font-display text-xl font-semibold">Instruksi transfer</h2>

                    <div class="mt-4 space-y-3">
                        @foreach ($methods as $key => $method)
                            <label class="block cursor-pointer">
                                <input type="radio" name="method" value="{{ $key }}" class="peer sr-only" @checked($key === 'bank_bca') data-payment-method>
                                <div class="rounded-xl border-2 border-vapor-300 p-4 transition-colors peer-checked:border-forest-800">
                                    <div class="flex flex-wrap items-center justify-between gap-3">
                                        <div>
                                            <p class="text-sm font-bold text-charcoal-900">{{ $method['label'] }}</p>
                                            <p class="mt-1 text-sm tabular text-moss-500">{{ $method['account'] }}</p>
                                            <p class="text-xs text-moss-400">a.n. {{ $method['holder'] }}</p>
                                        </div>
                                        <button
                                            type="button"
                                            class="btn btn-outline btn-sm"
                                            data-copy="{{ $method['account'] }}"
                                            data-copy-label
                                        >
                                            Salin
                                        </button>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    <ol class="mt-5 list-decimal space-y-2 pl-5 text-sm leading-relaxed text-moss-500">
                        <li>Pilih jenis pembayaran di atas dan transfer jumlah yang tepat.</li>
                        <li>Ambil tangkapan layar atau foto bukti transfer.</li>
                        <li>Unggah bukti di bawah. Status menjadi Menunggu Verifikasi.</li>
                        <li>Tim kami memverifikasi transfer dan mengonfirmasi pemesanan Anda.</li>
                    </ol>
                </section>

                <form action="{{ route('payment.store', $booking) }}" method="POST" enctype="multipart/form-data" class="rounded-2xl border border-vapor-200 bg-white p-5 sm:p-6">
                    @csrf
                    <input type="hidden" name="payment_type" value="dp" data-payment-type-input>
                    <input type="hidden" name="method" value="bank_bca" data-payment-method-input>

                    <h2 class="font-display text-xl font-semibold">Bukti pembayaran</h2>
                    <p class="mt-1 text-sm text-moss-500">JPG, PNG, atau WebP hingga 5 MB.</p>

                    <label for="proof" class="mt-4 flex cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed border-vapor-300 bg-mist-50 px-4 py-8 text-center transition-colors hover:border-forest-600" data-proof-drop>
                        <x-ui.icon name="upload" size="md" class="text-moss-400"/>
                        <span class="text-sm font-semibold text-charcoal-900">Klik untuk mengunggah bukti</span>
                        <span class="text-xs text-moss-500" data-proof-name>atau seret dan lepas</span>
                        <input type="file" id="proof" name="proof" accept="image/jpeg,image/png,image/webp" class="sr-only" required data-proof-input>
                    </label>

                    <div class="mt-3 hidden overflow-hidden rounded-xl border border-vapor-200" data-proof-preview-wrap>
                        <img src="" alt="Pratinjau bukti pembayaran" class="max-h-56 w-full object-contain bg-mist-100" data-proof-preview>
                    </div>

                    @error('proof')<p class="field-error">{{ $message }}</p>@enderror

                    <button type="submit" class="btn btn-primary btn-lg mt-5 w-full">
                        Kirim Bukti Pembayaran
                    </button>
                </form>
            </div>

            <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
                <div class="rounded-2xl border border-vapor-200 bg-white p-6">
                    <p class="micro-label">Pemesanan {{ $booking->reference }}</p>
                    <dl class="mt-4 space-y-2.5 text-sm">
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
                        <div class="flex justify-between border-t border-vapor-200 pt-3">
                            <dt class="font-bold">Total</dt>
                            <dd class="font-bold text-forest-800 tabular">Rp{{ number_format($booking->total_amount, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-moss-500">Sudah dibayar</dt>
                            <dd class="font-bold tabular">Rp{{ number_format($booking->paid_amount, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-moss-500">Sisa</dt>
                            <dd class="font-bold text-pine-700 tabular">Rp{{ number_format($remaining, 0, ',', '.') }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-2xl border border-vapor-200 bg-mist-100 p-5 text-sm text-moss-500">
                    <p class="font-bold text-charcoal-900">Item</p>
                    <ul class="mt-2 space-y-1.5">
                        @foreach ($booking->items as $item)
                            <li class="flex justify-between gap-2">
                                <span>{{ $item->product_name }} <span class="tabular">x{{ $item->quantity }}</span></span>
                                <span class="tabular">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </aside>
        </div>
    </div>

    @push('scripts')
        <script type="module">
            const typeInput = document.querySelector('[data-payment-type-input]');
            const methodInput = document.querySelector('[data-payment-method-input]');

            document.querySelectorAll('[data-payment-type]').forEach((radio) => {
                radio.addEventListener('change', () => {
                    if (radio.checked && typeInput) typeInput.value = radio.value;
                });
            });

            document.querySelectorAll('[data-payment-method]').forEach((radio) => {
                radio.addEventListener('change', () => {
                    if (radio.checked && methodInput) methodInput.value = radio.value;
                });
            });

            const proofInput = document.querySelector('[data-proof-input]');
            const proofName = document.querySelector('[data-proof-name]');
            const previewWrap = document.querySelector('[data-proof-preview-wrap]');
            const preview = document.querySelector('[data-proof-preview]');

            proofInput?.addEventListener('change', () => {
                const file = proofInput.files?.[0];
                if (!file) return;

                if (file.size > 5 * 1024 * 1024) {
                    proofInput.value = '';
                    window.toast?.show('Ukuran file maksimal 5 MB', 'error');
                    return;
                }

                proofName.textContent = file.name;
                const reader = new FileReader();
                reader.onload = () => {
                    preview.src = reader.result;
                    previewWrap.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            });
        </script>
    @endpush
@endsection
