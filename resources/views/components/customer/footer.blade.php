<footer class="border-t border-vapor-200 bg-alpine-950 text-mist-50">
    <div class="container-page py-12 md:py-16">
        <div class="grid gap-10 md:grid-cols-12">
            <div class="md:col-span-5">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <x-brand-mark size="md" class="text-pine-600"/>
                    <span class="flex flex-col leading-none">
                        <span class="font-display text-xl font-semibold text-white">Rental Outdoor</span>
                        <span class="micro-label text-vapor-400">Highland Gear Rental</span>
                    </span>
                </a>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-vapor-300">
                    Peralatan outdoor yang telah diperiksa untuk berkemah, mendaki, trekking, dan setiap jalur di antaranya.
                    Tarif harian transparan, pembayaran fleksibel, siap untuk pendakian berikutnya.
                </p>
            </div>

            <nav class="md:col-span-3" aria-label="Footer peralatan">
                <p class="micro-label text-vapor-400">Peralatan</p>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('catalog') }}" class="text-vapor-200 transition-colors hover:text-white">Katalog lengkap</a></li>
                    <li><a href="{{ route('catalog') }}?activity=Camping" class="text-vapor-200 transition-colors hover:text-white">Peralatan berkemah</a></li>
                    <li><a href="{{ route('catalog') }}?activity=Hiking" class="text-vapor-200 transition-colors hover:text-white">Peralatan mendaki</a></li>
                    <li><a href="{{ route('home') }}#packages" class="text-vapor-200 transition-colors hover:text-white">Paket petualangan</a></li>
                </ul>
            </nav>

            <nav class="md:col-span-2" aria-label="Footer perusahaan">
                <p class="micro-label text-vapor-400">Perusahaan</p>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('home') }}#how-it-works" class="text-vapor-200 transition-colors hover:text-white">Cara kerja</a></li>
                    <li><a href="{{ route('home') }}#about" class="text-vapor-200 transition-colors hover:text-white">Tentang kami</a></li>
                    <li><a href="{{ route('cart.index') }}" class="text-vapor-200 transition-colors hover:text-white">Keranjang pemesanan</a></li>
                </ul>
            </nav>

            <div class="md:col-span-2">
                <p class="micro-label text-vapor-400">Basecamp</p>
                <ul class="mt-4 space-y-2.5 text-sm text-vapor-200">
                    <li class="flex items-start gap-2">
                        <x-ui.icon name="pin" size="sm" class="mt-0.5 shrink-0 text-sky-400"/>
                        <span>Highland Trail No. 7<br>Buka 07:00 - 20:00</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <x-ui.icon name="phone" size="sm" class="shrink-0 text-sky-400"/>
                        <span class="tabular">+62 812 0000 0000</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-10 flex flex-col gap-3 border-t border-forest-700/60 pt-6 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-xs text-vapor-400">&copy; {{ date('Y') }} Rental Outdoor. Semua hak dilindungi.</p>
            <p class="micro-label text-vapor-400">Taklukkan kabut, sewa peralatannya</p>
        </div>
    </div>
</footer>
