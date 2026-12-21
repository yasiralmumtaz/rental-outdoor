@extends('layouts.auth')

@section('pagetitle', 'Masuk')

@section('content')
    <div class="rounded-2xl border border-vapor-200 bg-white p-6 shadow-raised sm:p-8">
        <p class="micro-label">Selamat datang kembali</p>
        <h1 class="display-md mt-2">Masuk ke basecamp</h1>
        <p class="mt-2 text-sm text-moss-500">Akses pemesanan, keranjang, dan profil Anda.</p>

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="label">Alamat email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="input @error('email') is-invalid @enderror"
                    required
                    autofocus
                    autocomplete="email"
                >
                @error('email')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password" class="label">Kata Sandi</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="input @error('password') is-invalid @enderror"
                    required
                    autocomplete="current-password"
                >
                @error('password')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <label class="flex cursor-pointer items-center gap-2.5 text-sm font-medium text-charcoal-800">
                <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-vapor-300 accent-forest-800">
                Ingat saya
            </label>

            <button type="submit" class="btn btn-primary btn-lg w-full">Masuk</button>
        </form>

        <p class="mt-6 text-center text-sm text-moss-500">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-forest-700 hover:text-forest-800">Buat sekarang</a>
        </p>

        <div class="mt-6 rounded-xl border border-vapor-200 bg-mist-100 p-4">
            <p class="micro-label">Akun demo</p>
            <ul class="mt-2 space-y-1.5 text-xs text-moss-500">
                <li><span class="font-bold text-charcoal-900">Admin</span> admin@rentaloutdoor.test / password</li>
                <li><span class="font-bold text-charcoal-900">Pelanggan</span> customer@rentaloutdoor.test / password</li>
            </ul>
        </div>
    </div>
@endsection
