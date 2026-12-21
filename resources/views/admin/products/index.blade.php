@extends('layouts.admin')

@section('pagetitle', 'Peralatan')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="micro-label">Inventaris</p>
            <h2 class="display-md mt-1 text-xl">Manajemen peralatan</h2>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <x-ui.icon name="plus" size="sm"/> Peralatan baru
        </a>
    </div>

    <form method="GET" action="{{ route('admin.products.index') }}" class="mt-5 flex flex-wrap gap-2">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari peralatan" class="input max-w-xs" aria-label="Cari peralatan">
        <select name="category" class="input max-w-xs" aria-label="Filter kategori">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected($activeCategory == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline">Filter</button>
    </form>

    <div class="mt-5 overflow-hidden rounded-2xl border border-vapor-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-vapor-200 bg-mist-50 text-left">
                        <th class="px-5 py-3 font-bold text-moss-500">Peralatan</th>
                        <th class="px-5 py-3 font-bold text-moss-500">Kategori</th>
                        <th class="px-5 py-3 text-right font-bold text-moss-500">Tarif/hari</th>
                        <th class="px-5 py-3 text-right font-bold text-moss-500">Stok</th>
                        <th class="px-5 py-3 font-bold text-moss-500">Status</th>
                        <th class="px-5 py-3 text-right font-bold text-moss-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-vapor-200">
                    @forelse ($products as $product)
                        <tr class="hover:bg-mist-50">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="h-11 w-11 shrink-0 overflow-hidden rounded-lg bg-vapor-200">
                                        @if ($product->images->isNotEmpty())
                                            <img src="{{ $product->images->first()->url() }}" alt="" class="h-full w-full object-cover">
                                        @else
                                            <div class="flex h-full w-full items-center justify-center">
                                                <x-ui.icon name="tent" size="sm" class="text-forest-800/50"/>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-bold text-charcoal-900">{{ $product->name }}</p>
                                        <p class="text-xs text-moss-500 tabular">{{ $product->rental_count }} kali disewa</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-moss-500">{{ $product->category?->name }}</td>
                            <td class="px-5 py-3.5 text-right font-bold tabular">Rp{{ number_format($product->daily_price, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5 text-right tabular">
                                {{ $product->total_stock }}
                                <span class="text-xs text-moss-400">(P{{ $product->maintenance_stock }}/R{{ $product->damaged_stock }})</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex flex-wrap gap-1">
                                    <x-ui.status-badge :label="$product->is_active ? 'Aktif' : 'Nonaktif'" :type="$product->is_active ? 'success' : 'muted'"/>
                                    @if ($product->is_featured)
                                        <x-ui.status-badge label="Unggulan" type="warning"/>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex justify-end gap-1">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-ghost btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus peralatan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-sm text-[#b42318]">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-moss-500">Peralatan tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">{{ $products->links() }}</div>
@endsection
