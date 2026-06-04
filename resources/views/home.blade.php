@extends('layouts.app')

@section('title', 'Home')
@section('description', 'Armor Sportwear – Custom jersey premium. Football, futsal, esports, training. Custom nama, nomor, dan badge. Pesan satuan atau bulk order.')

@section('content')

<!-- ===== HERO SECTION ===== -->
<section class="relative bg-navy-gradient overflow-hidden min-h-[90vh] flex items-center">
    <!-- Background pattern -->
    <div class="absolute inset-0 hero-pattern"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-navy-950/80 via-navy-900/50 to-transparent"></div>

    <!-- Floating shapes -->
    <div class="absolute top-20 right-20 w-64 h-64 bg-brand-yellow/5 rounded-full blur-3xl"></div>
    <div class="absolute bottom-20 right-40 w-96 h-96 bg-brand-navy-light/20 rounded-full blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <!-- Left Content -->
        <div class="animate-fade-in">
            <div class="inline-flex items-center gap-2 bg-brand-yellow/20 border border-brand-yellow/30 px-4 py-2 rounded-full mb-6">
                <div class="w-2 h-2 bg-brand-yellow rounded-full animate-pulse"></div>
                <span class="text-brand-yellow text-sm font-medium">Custom Jersey Premium</span>
            </div>

            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white leading-tight mb-6">
                Jersey Custom
                <span class="block text-brand-yellow">Untuk Tim</span>
                <span class="block">Kamu</span>
            </h1>

            <p class="text-white/70 text-lg leading-relaxed mb-8 max-w-lg">
                Custom jersey berkualitas premium untuk football, futsal, esports, dan training.
                Bisa custom nama, nomor, dan badge. Pesan satuan atau bulk order untuk tim.
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 mb-10">
                <a href="{{ route('products.index') }}" class="btn-primary text-lg px-8 py-4 rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    Custom Jersey Sekarang
                </a>
                <a href="{{ route('bulk-order.index') }}" class="btn-outline border-white/30 text-white hover:bg-white hover:text-navy-900 text-lg px-8 py-4 rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
                    </svg>
                    Bulk Order Tim
                </a>
            </div>

            <!-- Stats -->
            <div class="flex gap-8">
                <div>
                    <div class="text-2xl font-black text-brand-yellow">500+</div>
                    <div class="text-white/50 text-xs">Order Selesai</div>
                </div>
                <div class="border-l border-white/20 pl-8">
                    <div class="text-2xl font-black text-brand-yellow">50+</div>
                    <div class="text-white/50 text-xs">Tim & Komunitas</div>
                </div>
                <div class="border-l border-white/20 pl-8">
                    <div class="text-2xl font-black text-brand-yellow">4.9★</div>
                    <div class="text-white/50 text-xs">Rating Pelanggan</div>
                </div>
            </div>
        </div>

        <!-- Right: Jersey Image -->
        <div class="relative flex justify-center lg:justify-end">
            <div class="relative">
                <!-- Glow effect -->
                <div class="absolute inset-0 bg-brand-yellow/20 rounded-full blur-3xl scale-110"></div>

                @if($featuredProducts->first() && $featuredProducts->first()->mainImage)
                    <img src="{{ $featuredProducts->first()->main_image_url }}"
                         alt="Armor Sportwear Jersey"
                         class="relative w-72 sm:w-96 lg:w-[420px] object-contain drop-shadow-2xl hover:scale-105 transition-transform duration-500">
                @else
                    <!-- Placeholder SVG jersey -->
                    <div class="relative w-72 sm:w-80 lg:w-96 h-96 bg-white/10 rounded-3xl flex items-center justify-center border-2 border-white/20 backdrop-blur-sm">
                        <div class="text-center">
                            <svg class="w-32 h-32 text-white/30 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            <p class="text-white/40 text-sm">Jersey Mockup</p>
                        </div>
                    </div>
                @endif

                <!-- Floating badge cards -->
                <div class="absolute -left-4 top-12 bg-white rounded-2xl px-4 py-3 shadow-xl">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div>
                            <div class="text-xs font-semibold text-gray-800">Custom Nama</div>
                            <div class="text-xs text-gray-500">& Nomor Punggung</div>
                        </div>
                    </div>
                </div>

                <div class="absolute -right-4 bottom-20 bg-brand-yellow rounded-2xl px-4 py-3 shadow-xl">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-navy-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div>
                            <div class="text-xs font-bold text-navy-900">Proses Cepat</div>
                            <div class="text-xs text-navy-700">3-7 Hari Kerja</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Wave bottom -->
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 60" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 60L48 50C96 40 192 20 288 15C384 10 480 20 576 25C672 30 768 30 864 25C960 20 1056 10 1152 10C1248 10 1344 20 1392 25L1440 30V60H1392C1344 60 1248 60 1152 60C1056 60 960 60 864 60C768 60 672 60 576 60C480 60 384 60 288 60C192 60 96 60 48 60H0Z" fill="#f9fafb"/>
        </svg>
    </div>
</section>

<!-- ===== FEATURED PRODUCTS ===== -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <div class="inline-flex items-center gap-2 bg-brand-navy/10 text-brand-navy px-4 py-1.5 rounded-full text-sm font-semibold mb-4">
                ⭐ Produk Unggulan
            </div>
            <h2 class="text-3xl lg:text-4xl font-black text-gray-900 mb-3">Koleksi Jersey Terbaru</h2>
            <p class="text-gray-500 max-w-xl mx-auto">Pilihan jersey custom premium untuk berbagai kebutuhan tim dan komunitas kamu.</p>
        </div>

        @if($featuredProducts->isEmpty())
            <div class="text-center py-12 text-gray-400">
                <p>Belum ada produk tersedia.</p>
            </div>
        @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredProducts as $product)
            <div class="card group">
                <!-- Product Image -->
                <div class="relative overflow-hidden bg-gray-100 aspect-[3/4]">
                    <img src="{{ $product->main_image_url }}"
                         alt="{{ $product->name }}"
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <!-- Category badge -->
                    <div class="absolute top-3 left-3">
                        <span class="bg-brand-navy text-white text-xs font-semibold px-2.5 py-1 rounded-full">
                            {{ $product->category_label }}
                        </span>
                    </div>
                </div>

                <!-- Product Info -->
                <div class="card-body">
                    <h3 class="font-bold text-gray-900 text-sm leading-snug mb-1 line-clamp-2">{{ $product->name }}</h3>
                    <div class="text-brand-navy font-black text-lg mb-4">{{ $product->formatted_base_price }}</div>
                    <a href="{{ route('products.show', $product->slug) }}"
                       class="btn-primary w-full btn-sm text-sm justify-center">
                        Detail Produk
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-10">
            <a href="{{ route('products.index') }}" class="btn-outline">
                Lihat Semua Produk
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
        @endif
    </div>
</section>

<!-- ===== WHY US SECTION ===== -->
<section class="py-20 bg-white" id="about">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <div class="inline-flex items-center gap-2 bg-brand-yellow/20 text-yellow-700 px-4 py-1.5 rounded-full text-sm font-semibold mb-4">
                💪 Keunggulan Kami
            </div>
            <h2 class="text-3xl lg:text-4xl font-black text-gray-900 mb-3">Kenapa Pilih Armor Sportwear?</h2>
            <p class="text-gray-500 max-w-xl mx-auto">Kami berkomitmen memberikan jersey terbaik dengan layanan yang memuaskan.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
            $features = [
                ['icon' => 'M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z', 'title' => 'Custom Nama & Nomor', 'desc' => 'Custom nama dan nomor punggung sesuai keinginan. Huruf dan angka jelas, tidak mudah pudar.', 'color' => 'bg-blue-100 text-blue-600'],
                ['icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z', 'title' => 'Bisa Pesan Satuan', 'desc' => 'Tidak perlu order banyak. Satu jersey pun bisa! Cocok untuk kebutuhan personal dan hadiah.', 'color' => 'bg-emerald-100 text-emerald-600'],
                ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z', 'title' => 'Bulk Order Tim', 'desc' => 'Cocok untuk tim futsal, kelas, komunitas, dan event kampus. Bisa upload CSV untuk order massal.', 'color' => 'bg-purple-100 text-purple-600'],
                ['icon' => 'M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z', 'title' => 'Preview Detail Pesanan', 'desc' => 'Lihat preview nama dan nomor di atas jersey sebelum checkout. Pastikan sesuai keinginan.', 'color' => 'bg-orange-100 text-orange-600'],
                ['icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Proses Cepat', 'desc' => 'Pengerjaan 3-7 hari kerja untuk order reguler. Tim kami bekerja profesional dan tepat waktu.', 'color' => 'bg-red-100 text-red-600'],
                ['icon' => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z', 'title' => 'Kualitas Premium', 'desc' => 'Bahan polyester premium moisture-wicking yang nyaman dan tahan lama. Sablon sublimasi berkualitas.', 'color' => 'bg-yellow-100 text-yellow-600'],
            ];
            @endphp

            @foreach($features as $f)
            <div class="flex gap-4 p-6 rounded-2xl bg-gray-50 hover:bg-gray-100 transition-colors duration-200 group">
                <div class="w-12 h-12 {{ $f['color'] }} rounded-xl flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform duration-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $f['icon'] }}"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 mb-1.5">{{ $f['title'] }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $f['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ===== HOW TO ORDER ===== -->
<section class="py-20 bg-navy-gradient relative overflow-hidden">
    <div class="absolute inset-0 hero-pattern"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <div class="inline-flex items-center gap-2 bg-white/10 text-white px-4 py-1.5 rounded-full text-sm font-semibold mb-4">
                📋 Cara Pemesanan
            </div>
            <h2 class="text-3xl lg:text-4xl font-black text-white mb-3">Cara Pesan Jersey</h2>
            <p class="text-white/60 max-w-xl mx-auto">Proses pemesanan mudah dan cepat, bisa dilakukan kapan saja dan di mana saja.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
            @php
            $steps = [
                ['num' => '01', 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z', 'title' => 'Pilih Jersey', 'desc' => 'Browse koleksi jersey dan pilih yang sesuai kebutuhan.'],
                ['num' => '02', 'icon' => 'M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z', 'title' => 'Isi Customisasi', 'desc' => 'Pilih size, isi nama, nomor, dan badge yang diinginkan.'],
                ['num' => '03', 'icon' => 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z', 'title' => 'Masukkan Cart', 'desc' => 'Tambahkan jersey ke cart dan lanjutkan ke checkout.'],
                ['num' => '04', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'title' => 'Checkout', 'desc' => 'Isi data pengiriman dan pilih metode pembayaran.'],
                ['num' => '05', 'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z', 'title' => 'Upload Bukti', 'desc' => 'Upload bukti pembayaran dan pesanan akan segera diproses.'],
            ];
            @endphp

            @foreach($steps as $i => $step)
            <div class="relative flex flex-col items-center text-center">
                @if(!$loop->last)
                    <div class="hidden lg:block absolute left-1/2 top-8 w-full border-t-2 border-dashed border-white/20 z-0"></div>
                @endif
                <div class="relative z-10 w-16 h-16 bg-brand-yellow rounded-2xl flex items-center justify-center mb-4 shadow-lg">
                    <svg class="w-7 h-7 text-navy-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $step['icon'] }}"/>
                    </svg>
                    <div class="absolute -top-2 -right-2 w-6 h-6 bg-navy-900 text-brand-yellow text-xs font-black rounded-full flex items-center justify-center">{{ $loop->iteration }}</div>
                </div>
                <h3 class="font-bold text-white mb-2">{{ $step['title'] }}</h3>
                <p class="text-white/60 text-xs leading-relaxed">{{ $step['desc'] }}</p>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('products.index') }}" class="btn-primary text-lg px-10 py-4 rounded-xl">
                Mulai Pesan Sekarang
            </a>
        </div>
    </div>
</section>

<!-- ===== BULK ORDER CTA ===== -->
<section class="py-20 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="bg-white rounded-3xl p-10 shadow-card">
            <div class="inline-flex items-center gap-2 bg-purple-100 text-purple-700 px-4 py-1.5 rounded-full text-sm font-semibold mb-6">
                👥 Untuk Tim & Komunitas
            </div>
            <h2 class="text-3xl lg:text-4xl font-black text-gray-900 mb-4">Pesan Banyak? Gunakan Bulk Order!</h2>
            <p class="text-gray-500 text-lg leading-relaxed mb-8 max-w-2xl mx-auto">
                Pesan jersey untuk seluruh tim dalam satu transaksi. Input manual atau upload file CSV.
                Cocok untuk tim futsal, kelas, komunitas, dan event kampus.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('bulk-order.index') }}" class="btn-navy text-lg px-8 py-4 rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
                    </svg>
                    Buka Bulk Order
                </a>
                <a href="{{ route('bulk-order.template') }}" class="btn-outline text-lg px-8 py-4 rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Download Template CSV
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
