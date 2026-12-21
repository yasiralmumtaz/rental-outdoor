@extends('layouts.admin')

@section('pagetitle', 'Kategori')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="micro-label">Inventaris</p>
            <h2 class="display-md mt-1 text-xl">Kategori peralatan</h2>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
            <x-ui.icon name="plus" size="sm"/> Kategori baru
        </a>
    </div>

    <form method="GET" action="{{ route('admin.categories.index') }}" class="mt-5 flex gap-2">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari kategori" class="input max-w-sm" aria-label="Cari kategori">
        <button type="submit" class="btn btn-outline">Cari</button>
    </form>

    <div class="mt-5 overflow-hidden rounded-2xl border border-vapor-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-vapor-200 bg-mist-50 text-left">
                        <th class="px-5 py-3 font-bold text-moss-500">Nama</th>
                        <th class="px-5 py-3 font-bold text-moss-500">Produk</th>
                        <th class="px-5 py-3 font-bold text-moss-500">Urutan</th>
                        <th class="px-5 py-3 font-bold text-moss-500">Status</th>
                        <th class="px-5 py-3 text-right font-bold text-moss-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-vapor-200">
                    @forelse ($categories as $category)
                        <tr class="hover:bg-mist-50">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-forest-800 text-white">
                                        <x-ui.icon name="{{ $category->icon ?? 'package' }}" size="sm"/>
                                    </span>
                                    <div>
                                        <p class="font-bold text-charcoal-900">{{ $category->name }}</p>
                                        <p class="text-xs text-moss-500">{{ \Illuminate\Support\Str::limit($category->description, 60) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 tabular">{{ $category->products_count }}</td>
                            <td class="px-5 py-3.5 tabular">{{ $category->sort_order }}</td>
                            <td class="px-5 py-3.5">
                                <x-ui.status-badge :label="$category->is_active ? 'Aktif' : 'Nonaktif'" :type="$category->is_active ? 'success' : 'muted'"/>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex justify-end gap-1">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-ghost btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-sm text-[#b42318]">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-moss-500">Kategori tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">{{ $categories->links() }}</div>
@endsection
