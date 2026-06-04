@extends('layouts.admin')
@section('title', 'Produk')
@section('breadcrumb', 'Products')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-bold text-gray-900">Daftar Produk</h1>
    <a href="{{ route('admin.products.create') }}" class="btn-primary btn-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Produk
    </a>
</div>

<!-- Search & Filter -->
<div class="bg-white rounded-2xl shadow-card p-4 mb-5">
    <form action="{{ route('admin.products.index') }}" method="GET" class="flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..." class="form-input flex-1">
        <select name="category" class="form-select w-44">
            <option value="">Semua Kategori</option>
            <option value="football" {{ request('category') === 'football' ? 'selected' : '' }}>Football</option>
            <option value="futsal" {{ request('category') === 'futsal' ? 'selected' : '' }}>Futsal</option>
            <option value="esports" {{ request('category') === 'esports' ? 'selected' : '' }}>Esports</option>
            <option value="training" {{ request('category') === 'training' ? 'selected' : '' }}>Training</option>
        </select>
        <button type="submit" class="btn-navy btn-sm px-5">Filter</button>
        <a href="{{ route('admin.products.index') }}" class="btn-outline btn-sm px-4">Reset</a>
    </form>
</div>

<!-- Table -->
<div class="bg-white rounded-2xl shadow-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="table-header">Produk</th>
                    <th class="table-header">Kategori</th>
                    <th class="table-header">Harga Dasar</th>
                    <th class="table-header">Custom Price</th>
                    <th class="table-header">Status</th>
                    <th class="table-header">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($products as $product)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="table-cell">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-14 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                                @if($product->mainImage)
                                    <img src="{{ $product->mainImage->url }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900 text-sm">{{ $product->name }}</p>
                                <p class="text-xs text-gray-400">{{ $product->slug }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="table-cell">
                        <span class="bg-blue-100 text-blue-700 text-xs font-semibold px-2.5 py-1 rounded-full">{{ $product->category_label }}</span>
                    </td>
                    <td class="table-cell font-bold">{{ $product->formatted_base_price }}</td>
                    <td class="table-cell text-sm text-gray-500">Rp {{ number_format($product->custom_price, 0, ',', '.') }}</td>
                    <td class="table-cell">
                        <span class="status-badge {{ $product->is_active ? 'status-completed' : 'status-cancelled' }}">
                            {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="table-cell">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn-navy btn-sm text-xs">Edit</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                  onsubmit="return confirm('Hapus produk ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger text-xs px-3 py-1.5">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="table-cell text-center text-gray-400 py-10">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $products->links() }}</div>
</div>
@endsection
