@extends('layouts.admin')
@section('title', 'Order ' . $order->invoice_number)
@section('breadcrumb', 'Orders → Detail')

@section('content')
<div class="max-w-5xl">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Order: {{ $order->invoice_number }}</h1>
            <p class="text-sm text-gray-400">{{ $order->created_at->format('d F Y, H:i') }} WIB</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.orders.print', $order) }}" target="_blank" class="btn-outline btn-sm text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Print Invoice
            </a>
            <a href="{{ route('admin.orders.index') }}" class="btn-outline btn-sm">← Kembali</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left: Order items + Customer -->
        <div class="lg:col-span-2 space-y-5">
            <!-- Items -->
            <div class="bg-white rounded-2xl shadow-card p-6">
                <h2 class="font-bold text-gray-900 mb-4">Item Pesanan</h2>
                <div class="space-y-3">
                    @foreach($order->items as $item)
                    <div class="flex gap-4 py-3 border-b border-gray-50 last:border-0">
                        <div class="w-14 h-16 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                            @if($item->product?->main_image_url)
                                <img src="{{ $item->product->main_image_url }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold text-sm text-gray-900">{{ $item->product_name }}</p>
                            <div class="flex flex-wrap gap-1.5 mt-1">
                                <span class="bg-gray-100 text-gray-600 text-xs px-2 py-0.5 rounded">Size: {{ $item->size }}</span>
                                @if($item->custom_name || $item->custom_number)
                                    <span class="bg-blue-100 text-blue-700 text-xs px-2 py-0.5 rounded">{{ $item->custom_name }} #{{ $item->custom_number }}</span>
                                @endif
                                @if($item->badge)
                                    <span class="bg-purple-100 text-purple-700 text-xs px-2 py-0.5 rounded">{{ $item->badge->name }}</span>
                                @endif
                            </div>
                            @if($item->note)<p class="text-xs text-gray-400 mt-1">📝 {{ $item->note }}</p>@endif
                        </div>
                        <div class="text-right flex-shrink-0 text-sm">
                            <p class="font-bold text-brand-navy">{{ $item->formatted_subtotal }}</p>
                            <p class="text-gray-400">× {{ $item->quantity }}</p>
                        </div>
                    </div>
                    @endforeach
                    <div class="flex justify-between pt-2 font-black text-lg">
                        <span>Total</span>
                        <span class="text-brand-navy">{{ $order->formatted_total }}</span>
                    </div>
                </div>
            </div>

            <!-- Customer -->
            <div class="bg-white rounded-2xl shadow-card p-6">
                <h2 class="font-bold text-gray-900 mb-4">Data Customer</h2>
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div><p class="text-gray-400 text-xs">Nama</p><p class="font-medium">{{ $order->customer_name }}</p></div>
                    <div><p class="text-gray-400 text-xs">WhatsApp</p>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->customer_phone) }}" target="_blank" class="font-medium text-green-600 hover:underline">{{ $order->customer_phone }}</a>
                    </div>
                    <div><p class="text-gray-400 text-xs">Email</p><p class="font-medium">{{ $order->customer_email }}</p></div>
                    <div><p class="text-gray-400 text-xs">Metode Bayar</p><p class="font-medium">{{ $order->payment_method_label }}</p></div>
                    <div class="col-span-2"><p class="text-gray-400 text-xs">Alamat</p><p class="font-medium">{{ $order->address }}, {{ $order->city }}, {{ $order->province }} {{ $order->postal_code }}</p></div>
                    @if($order->note)<div class="col-span-2"><p class="text-gray-400 text-xs">Catatan</p><p class="font-medium">{{ $order->note }}</p></div>@endif
                </div>
            </div>

            <!-- Payment Proof -->
            @if($order->payment_proof)
            <div class="bg-white rounded-2xl shadow-card p-6">
                <h2 class="font-bold text-gray-900 mb-4">Bukti Pembayaran</h2>
                @if(Str::endsWith($order->payment_proof, ['.jpg', '.jpeg', '.png']))
                    <img src="{{ $order->payment_proof_url }}" class="max-h-96 rounded-xl border border-gray-200 object-contain">
                @else
                    <a href="{{ $order->payment_proof_url }}" target="_blank" class="btn-outline btn-sm">Lihat File PDF</a>
                @endif
            </div>
            @endif
        </div>

        <!-- Right: Status controls -->
        <div class="space-y-5">
            <!-- Current Status -->
            <div class="bg-white rounded-2xl shadow-card p-5">
                <h3 class="font-bold text-gray-900 mb-3">Status Pesanan</h3>
                <span class="status-badge {{ $order->order_status_class }} text-sm mb-4 inline-block">{{ $order->order_status_label }}</span>

                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="space-y-3">
                    @csrf @method('PUT')
                    <select name="order_status" class="form-select text-sm">
                        @foreach($orderStatuses as $val => $label)
                        <option value="{{ $val }}" {{ $order->order_status === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn-primary w-full btn-sm">Update Status</button>
                </form>
            </div>

            <!-- Payment Status -->
            <div class="bg-white rounded-2xl shadow-card p-5">
                <h3 class="font-bold text-gray-900 mb-3">Status Pembayaran</h3>
                <span class="status-badge {{ $order->payment_status === 'paid' ? 'status-completed' : ($order->payment_status === 'waiting_confirmation' ? 'status-waiting' : 'status-pending') }} text-sm mb-4 inline-block">
                    {{ $order->payment_status_label }}
                </span>

                <form action="{{ route('admin.orders.update-payment-status', $order) }}" method="POST" class="space-y-3">
                    @csrf @method('PUT')
                    <select name="payment_status" class="form-select text-sm">
                        @foreach($paymentStatuses as $val => $label)
                        <option value="{{ $val }}" {{ $order->payment_status === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn-primary w-full btn-sm">Update Pembayaran</button>
                </form>
            </div>

            <!-- Shipping Info (editable) -->
            <div class="bg-white rounded-2xl shadow-card p-5">
                <h3 class="font-bold text-gray-900 mb-3">Info Pengiriman</h3>
                @if($order->tracking_number)
                    <p class="text-sm font-mono bg-gray-50 rounded px-3 py-2 mb-3">{{ $order->tracking_number }}</p>
                @endif
                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="space-y-3">
                    @csrf @method('PUT')
                    <input type="hidden" name="order_status" value="{{ $order->order_status }}">
                    <input type="text" name="tracking_number" value="{{ old('tracking_number', $order->tracking_number) }}"
                           placeholder="Nomor resi pengiriman" class="form-input text-sm">
                    <button type="submit" class="btn-navy w-full btn-sm">Simpan Resi</button>
                </form>
            </div>

            <!-- WhatsApp Button -->
            @if($order->customer_phone)
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->customer_phone) }}?text={{ urlencode('Halo ' . $order->customer_name . ', pesanan Anda ' . $order->invoice_number . ' dari Armor Sportwear...') }}"
               target="_blank"
               class="flex items-center justify-center gap-2 w-full bg-green-500 hover:bg-green-600 text-white font-semibold text-sm py-2.5 px-4 rounded-xl transition-colors">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                Chat via WhatsApp
            </a>
            @endif
        </div>
    </div>
</div>
@endsection
