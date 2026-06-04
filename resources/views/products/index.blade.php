@extends('layouts.app')

@section('title', 'Products')
@section('description', 'Lihat koleksi jersey custom Armor Sportwear. Football, futsal, esports, training jersey premium.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-black text-gray-900">Koleksi Jersey</h1>
        <p class="text-gray-500 mt-1">Pilih jersey yang sesuai kebutuhan tim atau komunitas kamu.</p>
    </div>

    <div class="flex gap-8">
        <!-- ===== SIDEBAR FILTER ===== -->
        <aside class="w-56 flex-shrink-0 hidden lg:block">
            <div class="bg-white rounded-2xl shadow-card p-6 sticky top-24">
                <h3 class="font-bold text-gray-900 mb-4">Filter Produk</h3>

                <!-- Category Filter -->
                <div class="mb-6">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Kategori</p>
                    <div class="space-y-2">
                        <a href="{{ route('products.index', array_merge(request()->except('category', 'page'))) }}"
                           class="flex items-center gap-2 text-sm px-3 py-2 rounded-lg transition-colors
                                  {{ !request('category') ? 'bg-brand-navy text-white font-medium' : 'text-gray-600 hover:bg-gray-50' }}">
                            <span>Semua Kategori</span>
                        </a>
                        @foreach($categories as $key => $label)
                        <a href="{{ route('products.index', array_merge(request()->except('category', 'page'), ['category' => $key])) }}"
                           class="flex items-center gap-2 text-sm px-3 py-2 rounded-lg transition-colors
                                  {{ request('category') === $key ? 'bg-brand-navy text-white font-medium' : 'text-gray-600 hover:bg-gray-50' }}">
                            <span>{{ $label }}</span>
                        </a>
                        @endforeach
                    </div>
                </div>

                <!-- Sort -->
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Urutkan</p>
                    <select onchange="window.location=this.value"
                            class="form-select text-sm py-2">
                        <option value="{{ route('products.index', array_merge(request()->except('sort'), ['sort' => 'latest'])) }}"
                                {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>
                            Terbaru
                        </option>
                        <option value="{{ route('products.index', array_merge(request()->except('sort'), ['sort' => 'price_asc'])) }}"
                                {{ request('sort') === 'price_asc' ? 'selected' : '' }}>
                            Harga Termurah
                        </option>
                        <option value="{{ route('products.index', array_merge(request()->except('sort'), ['sort' => 'price_desc'])) }}"
                                {{ request('sort') === 'price_desc' ? 'selected' : '' }}>
                            Harga Termahal
                        </option>
                    </select>
                </div>
            </div>
        </aside>

        <!-- ===== PRODUCTS GRID ===== -->
        <div class="flex-1">
            <!-- Search & Filter Bar -->
            <div class="flex flex-col sm:flex-row gap-3 mb-6">
                <form action="{{ route('products.index') }}" method="GET" class="flex-1 flex gap-3">
                    @foreach(request()->except('search', 'page') as $key => $val)
                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                    @endforeach
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari jersey..."
                           class="form-input flex-1">
                    <button type="submit" class="btn-navy btn-sm px-5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Cari
                    </button>
                </form>

                <!-- Mobile sort -->
                <select onchange="window.location=this.value" class="lg:hidden form-select text-sm py-2 w-auto">
                    <option value="{{ route('products.index', array_merge(request()->except('sort'), ['sort' => 'latest'])) }}"
                            {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="{{ route('products.index', array_merge(request()->except('sort'), ['sort' => 'price_asc'])) }}"
                            {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Termurah</option>
                    <option value="{{ route('products.index', array_merge(request()->except('sort'), ['sort' => 'price_desc'])) }}"
                            {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Termahal</option>
                </select>
            </div>

            <!-- Mobile Category tabs -->
            <div class="lg:hidden flex gap-2 mb-6 overflow-x-auto scrollbar-hidden pb-2">
                <a href="{{ route('products.index', array_merge(request()->except('category', 'page'))) }}"
                   class="px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap flex-shrink-0 transition-colors
                          {{ !request('category') ? 'bg-brand-navy text-white' : 'bg-white text-gray-600 border border-gray-200' }}">
                    Semua
                </a>
                @foreach($categories as $key => $label)
                <a href="{{ route('products.index', array_merge(request()->except('category', 'page'), ['category' => $key])) }}"
                   class="px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap flex-shrink-0 transition-colors
                          {{ request('category') === $key ? 'bg-brand-navy text-white' : 'bg-white text-gray-600 border border-gray-200' }}">
                    {{ $label }}
                </a>
                @endforeach
            </div>

            @if($products->isEmpty())
                <div class="text-center py-20 bg-white rounded-2xl">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <h3 class="text-lg font-semibold text-gray-500 mb-2">Produk tidak ditemukan</h3>
                    <p class="text-gray-400 text-sm mb-6">Coba kata kunci atau filter yang berbeda.</p>
                    <a href="{{ route('products.index') }}" class="btn-navy btn-sm">Reset Filter</a>
                </div>
            @else
                <!-- Results count -->
                <p class="text-sm text-gray-500 mb-4">
                    Menampilkan {{ $products->firstItem() }}-{{ $products->lastItem() }} dari {{ $products->total() }} produk
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach($products as $product)
                    <div class="card group">
                        <!-- Image -->
                        <div class="relative overflow-hidden bg-gray-100 aspect-[3/4]">
                            <img src="{{ $product->main_image_url }}"
                                 alt="{{ $product->name }}"
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute top-3 left-3">
                                <span class="bg-brand-navy text-white text-xs font-semibold px-2.5 py-1 rounded-full">
                                    {{ $product->category_label }}
                                </span>
                            </div>
                        </div>

                        <!-- Info -->
                        <div class="card-body">
                            <h3 class="font-bold text-gray-900 mb-1 line-clamp-2 leading-snug">{{ $product->name }}</h3>
                            <div class="flex items-end gap-2 mb-4">
                                <span class="text-brand-navy font-black text-lg">{{ $product->formatted_base_price }}</span>
                                <span class="text-gray-400 text-xs mb-0.5">/ jersey</span>
                            </div>
                            <a href="{{ route('products.show', $product->slug) }}"
                               class="btn-primary w-full btn-sm justify-center">
                                Detail Produk
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
