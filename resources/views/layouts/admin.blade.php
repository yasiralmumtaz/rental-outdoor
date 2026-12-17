<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('pagetitle', 'Admin') | Rental Outdoor Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-mist-100" data-layout="admin">
    <a href="#main-content" class="skip-link">Lewati ke konten</a>

    <x-admin.sidebar/>

    <div class="flex min-h-screen flex-col lg:pl-64">
        @php($pageTitle = trim(\Illuminate\Support\Facades\View::yieldContent('pagetitle', 'Dasbor')))
        <x-admin.topbar :title="$pageTitle"/>

        <main id="main-content" class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
            @yield('content')
        </main>
    </div>

    <x-ui.toast/>
    <x-ui.flash/>

    @stack('scripts')
</body>
</html>
