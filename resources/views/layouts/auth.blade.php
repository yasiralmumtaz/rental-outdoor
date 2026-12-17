<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('pagetitle', 'Selamat datang') | Rental Outdoor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,600&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-mist-50" data-layout="auth">
    <div class="relative flex min-h-screen flex-col">
        <div class="topo-surface absolute inset-0" aria-hidden="true"></div>
        <div class="absolute inset-x-0 top-0 h-56 bg-forest-800" aria-hidden="true"></div>

        <header class="relative z-10 px-4 pt-6 sm:px-8">
            <div class="mx-auto flex max-w-5xl items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-white">
                    <x-brand-mark size="md" class="text-pine-600"/>
                    <span class="flex flex-col leading-none">
                        <span class="font-display text-lg font-semibold">Rental Outdoor</span>
                        <span class="micro-label text-[0.5625rem] text-vapor-300">Highland Gear Rental</span>
                    </span>
                </a>
                <a href="{{ route('home') }}" class="text-sm font-semibold text-white/90 transition-colors hover:text-white">
                    Kembali ke toko
                </a>
            </div>
        </header>

        <main class="relative z-10 flex flex-1 items-start justify-center px-4 py-10 sm:px-8 sm:py-14">
            <div class="w-full max-w-md">
                @yield('content')
            </div>
        </main>

        <footer class="relative z-10 px-4 pb-6 text-center sm:px-8">
            <p class="micro-label text-moss-500">&copy; {{ date('Y') }} Rental Outdoor</p>
        </footer>
    </div>

    <x-ui.toast/>
    <x-ui.flash/>

    @stack('scripts')
</body>
</html>
