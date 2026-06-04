@extends('layouts.app')
@section('title', 'Cart')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <h1 class="text-3xl font-black text-gray-900 mb-8">Keranjang Belanja</h1>

    @if($items->isEmpty())
        <div class="text-center py-20 bg-white rounded-2xl shadow-card">
            <svg class="w-20 h-20 text-gray-200 mx-auto mb-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <h2 class="text-xl font-bold text-gray-500 mb-3">Cart kamu kosong</h2>
            <p class="text-gray-400 mb-6">Belum ada jersey yang ditambahkan. Yuk, pilih jersey kamu!</p>
            <a href="{{ route('products.index') }}" class="btn-primary">Pilih Jersey Sekarang</a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2 space-y-4">
                @foreach($items as $item)
                <div class="card">
                    <div class="card-body">
                        <div class="flex gap-4">
                            <!-- Product Image -->
                            <div class="w-24 h-28 bg-gray-100 rounded-xl overflow-hidden flex-shrink-0">
                                @if($item->product && $item->product->main_image_url)
                                    <img src="{{ $item->product->main_image_url }}"
                                         alt="{{ $item->product->name }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>

                            <!-- Details -->
                            <div class="flex-1 min-w-0">
                                <h3 class="font-bold text-gray-900 mb-1 truncate">{{ $item->product->name ?? 'Produk Dihapus' }}</h3>

                                <div class="flex flex-wrap gap-2 mb-2">
                                    <span class="bg-gray-100 text-gray-600 text-xs font-semibold px-2 py-1 rounded-lg">Size: {{ $item->size }}</span>
                                    @if($item->custom_name || $item->custom_number)
                                        <span class="bg-blue-100 text-blue-700 text-xs font-semibold px-2 py-1 rounded-lg">
                                            {{ $item->custom_name }} {{ $item->custom_number }}
                                        </span>
                                    @endif
                                    @if($item->badge)
                                        <span class="bg-purple-100 text-purple-700 text-xs font-semibold px-2 py-1 rounded-lg">{{ $item->badge->name }}</span>
                                    @endif
                                </div>

                                <div class="text-xs text-gray-400">
                                    @if($item->custom_price > 0)
                                        Harga dasar + custom nama/nomor
                                    @else
                                        Jersey polos
                                    @endif
                                </div>
                            </div>

                            <!-- Price & Actions -->
                            <div class="flex flex-col items-end gap-3 flex-shrink-0">
                                <div class="text-right">
                                    <div class="font-black text-brand-navy">{{ $item->formatted_subtotal }}</div>
                                    <div class="text-xs text-gray-400">Rp {{ number_format($item->unit_price + $item->custom_price + $item->badge_price, 0, ',', '.') }} × {{ $item->quantity }}</div>
                                </div>

                                <!-- Quantity Update -->
                                <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-1.5">
                                    @csrf
                                    <button type="button" onclick="changeQty(this, -1)" class="w-7 h-7 border border-gray-200 rounded-lg text-sm hover:border-brand-navy transition-colors flex items-center justify-center font-bold">−</button>
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="100"
                                           class="w-12 h-7 border border-gray-200 rounded-lg text-center text-sm font-bold focus:outline-none focus:border-brand-navy"
                                           onchange="this.form.submit()">
                                    <button type="button" onclick="changeQty(this, 1)" class="w-7 h-7 border border-gray-200 rounded-lg text-sm hover:border-brand-navy transition-colors flex items-center justify-center font-bold">+</button>
                                    <button type="submit" class="hidden"></button>
                                </form>

                                <!-- Remove -->
                                <form action="{{ route('cart.remove', $item) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-600 text-xs flex items-center gap-1 transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Order Summary -->
            <div>
                <div class="card sticky top-24">
                    <div class="card-body">
                        <h2 class="font-bold text-gray-900 mb-4">Ringkasan Pesanan</h2>

                        <div class="space-y-2 mb-4">
                            <div class="flex justify-between text-sm text-gray-500">
                                <span>Subtotal ({{ $items->sum('quantity') }} item)</span>
                                <span>Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-sm text-gray-500">
                                <span>Ongkos kirim</span>
                                <span class="text-emerald-600 font-medium">Dihitung saat checkout</span>
                            </div>
                        </div>

                        <div class="border-t border-gray-100 pt-4 mb-6">
                            <div class="flex justify-between font-black text-gray-900 text-lg">
                                <span>Total</span>
                                <span class="text-brand-navy">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        @auth
                            <a href="{{ route('checkout.index') }}" class="btn-primary w-full justify-center">
                                Lanjut Checkout
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </a>
                        @else
                            <div class="space-y-3">
                                <a href="{{ route('login') }}?redirect={{ urlencode(route('checkout.index')) }}"
                                   class="btn-primary w-full justify-center">
                                    Login untuk Checkout
                                </a>
                                <p class="text-xs text-center text-gray-400">Perlu login untuk melanjutkan checkout.</p>
                            </div>
                        @endauth

                        <a href="{{ route('products.index') }}" class="block text-center text-sm text-brand-navy font-medium mt-3 hover:underline">
                            ← Lanjut Belanja
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
function changeQty(btn, delta) {
    const input = btn.parentElement.querySelector('input[name="quantity"]');
    const newVal = Math.max(1, Math.min(100, parseInt(input.value) + delta));
    input.value = newVal;
    input.form.submit();
}
</script>
@endpush
@endsection
