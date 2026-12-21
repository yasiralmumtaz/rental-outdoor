@extends('layouts.customer')

@section('pagetitle', 'Profil')

@section('content')
    @php($user = auth()->user())
    <div class="container-page py-8 sm:py-12">
        <p class="micro-label">Akun</p>
        <h1 class="display-lg mt-2">Profil Anda</h1>

        <div class="mt-8 grid gap-6 lg:grid-cols-2">
            <section class="rounded-2xl border border-vapor-200 bg-white p-5 sm:p-6">
                <h2 class="font-display text-xl font-semibold">Informasi pribadi</h2>

                <form method="POST" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="label">Nama lengkap</label>
                        <input type="text" id="name" name="name" class="input" value="{{ old('name', $user->name) }}" required>
                        @error('name')<p class="field-error">{{ $message }}</p>@enderror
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
                    <div>
                        <label for="address" class="label">Alamat lengkap</label>
                        <textarea id="address" name="address" rows="3" class="input" required>{{ old('address', $user->address) }}</textarea>
                        @error('address')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="btn btn-secondary">Simpan perubahan</button>
                </form>
            </section>

            <section class="rounded-2xl border border-vapor-200 bg-white p-5 sm:p-6">
                <h2 class="font-display text-xl font-semibold">Ganti kata sandi</h2>
                <p class="mt-1 text-sm text-moss-500">Menggunakan kata sandi saat ini untuk verifikasi.</p>

                <form method="POST" action="{{ route('profile.password') }}" class="mt-5 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="label">Kata sandi saat ini</label>
                        <input type="password" id="current_password" name="current_password" class="input" required autocomplete="current-password">
                        @error('current_password')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="password" class="label">Kata sandi baru</label>
                        <input type="password" id="password" name="password" class="input" required autocomplete="new-password">
                        @error('password')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="label">Konfirmasi kata sandi baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="input" required autocomplete="new-password">
                    </div>

                    <button type="submit" class="btn btn-secondary">Perbarui kata sandi</button>
                </form>
            </section>
        </div>
    </div>
@endsection
