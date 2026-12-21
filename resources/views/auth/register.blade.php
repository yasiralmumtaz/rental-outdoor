@extends('layouts.auth')

@section('pagetitle', 'Daftar')

@section('content')
    <div class="rounded-2xl border border-vapor-200 bg-white p-6 shadow-raised sm:p-8">
        <p class="micro-label">Bergabung dengan basecamp</p>
        <h1 class="display-md mt-2">Buat akun Anda</h1>
        <p class="mt-2 text-sm text-moss-500">Sewa peralatan, lacak pemesanan, dan kelola pengembalian dalam satu tempat.</p>

        <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="name" class="label">Nama lengkap</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    class="input @error('name') is-invalid @enderror"
                    required
                    autofocus
                    autocomplete="name"
                >
                @error('name')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="email" class="label">Alamat email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="input @error('email') is-invalid @enderror"
                    required
                    autocomplete="email"
                >
                @error('email')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="phone" class="label">Nomor telepon</label>
                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    value="{{ old('phone') }}"
                    class="input @error('phone') is-invalid @enderror"
                    required
                    autocomplete="tel"
                >
                @error('phone')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password" class="label">Kata Sandi</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="input @error('password') is-invalid @enderror"
                    required
                    autocomplete="new-password"
                >
                @error('password')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password_confirmation" class="label">Konfirmasi kata sandi</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="input"
                    required
                    autocomplete="new-password"
                >
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-full">Daftar</button>
        </form>

        <p class="mt-6 text-center text-sm text-moss-500">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-forest-700 hover:text-forest-800">Masuk</a>
        </p>
    </div>
@endsection
