<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('pagetitle', 'Highland Gear Rental') | Rental Outdoor</title>
    <meta name="description" content="@yield('meta_description', 'Sewa peralatan outdoor Highland untuk berkemah, mendaki, dan trekking. Peralatan terinspeksi, tarif harian transparan, pembayaran fleksibel.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-mist-50" data-layout="customer">
    <a href="#main-content" class="skip-link">Lewati ke konten</a>

    <x-customer.navbar/>

    <main id="main-content">
        @yield('content')
    </main>

    <x-customer.footer/>

    <x-ui.toast/>
    <x-ui.flash/>

    @stack('scripts')
</body>
</html>
