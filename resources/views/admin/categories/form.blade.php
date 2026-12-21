@extends('layouts.admin')

@section('pagetitle', $title)

@section('content')
    <div class="max-w-2xl">
        <p class="micro-label">Kategori</p>
        <h2 class="display-md mt-1 text-xl">{{ $title }}</h2>

        <form
            method="POST"
            action="{{ $category ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
            class="mt-6 space-y-4 rounded-2xl border border-vapor-200 bg-white p-6"
        >
            @csrf
            @if ($category) @method('PUT') @endif

            <div>
                <label for="name" class="label">Nama</label>
                <input type="text" id="name" name="name" class="input" value="{{ old('name', $category?->name) }}" required>
                @error('name')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="description" class="label">Deskripsi</label>
                <textarea id="description" name="description" rows="3" class="input">{{ old('description', $category?->description) }}</textarea>
                @error('description')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="icon" class="label">Ikon</label>
                    <select id="icon" name="icon" class="input">
                        @foreach (['tent','package','star','settings','info','grid','compass','shield','wallet','external'] as $icon)
                            <option value="{{ $icon }}" @selected(old('icon', $category?->icon) === $icon)>{{ $icon }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="sort_order" class="label">Urutan</label>
                    <input type="number" id="sort_order" name="sort_order" class="input tabular" value="{{ old('sort_order', $category?->sort_order ?? 0) }}" min="0">
                </div>
            </div>

            <label class="flex cursor-pointer items-center gap-2.5 text-sm font-semibold text-charcoal-900">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded accent-forest-800" @checked(old('is_active', $category?->is_active ?? true))>
                Aktif (tampil di toko)
            </label>

            <div class="flex gap-3 border-t border-vapor-200 pt-5">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline">Batalkan</a>
                <button type="submit" class="btn btn-primary">{{ $category ? 'Simpan perubahan' : 'Buat kategori' }}</button>
            </div>
        </form>
    </div>
@endsection
