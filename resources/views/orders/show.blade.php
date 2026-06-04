@extends('layouts.app')
@section('title', 'Order ' . $order->invoice_number)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-black text-gray-900">Detail Pesanan</h1>
            <p class="text-gray-500 text-sm mt-1">Invoice: <strong class="text-gray-800">{{ $order->invoice_number }}</strong></p>
        </div>
        <div class="flex items-center gap-3">
            <span class="status-badge {{ $order->order_status_class }}">
                {{ $order->order_status_label }}
            </span>
            <a href="{{ route('admin.orders.print', $order) }}" target="_blank"
               class="btn-outline btn-sm text-sm"
               onclick="window.print(); return false;">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Print Invoice
            </a>
        </div>
    </div>

    <div class="space-y-6">
        <!-- Status Timeline -->
        <div class="card">
            <div class="card-body">
                <h2 class="font-bold text-gray-900 mb-5">Status Pesanan</h2>
                @php
                $statusSteps = [
                    'pending_payment'      => ['Menunggu Pembayaran', 'Pesanan dibuat. Silakan lakukan pembayaran.'],
                    'waiting_confirmation' => ['Menunggu Konfirmasi', 'Bukti bayar diterima. Sedang dikonfirmasi admin.'],
                    'paid'                 => ['Pembayaran Dikonfirmasi', 'Pembayaran dikonfirmasi. Jersey akan segera diproses.'],
                    'processing'           => ['Sedang Diproses', 'Jersey sedang diproduksi/dikemas.'],
                    'shipped'              => ['Dikirim', 'Paket sudah dikirim ke alamat kamu.'],
                    'completed'            => ['Selesai', 'Pesanan sudah diterima. Terima kasih!'],
                    'cancelled'            => ['Dibatalkan', 'Pesanan dibatalkan.'],
                ];
                $statusKeys = array_keys($statusSteps);
                $currentIdx = array_search($order->order_status, $statusKeys);
                @endphp

                <div class="flex items-start gap-0 overflow-x-auto scrollbar-hidden pb-2">
                    @foreach($statusSteps as $key => $step)
                    @php
                        $stepIdx = array_search($key, $statusKeys);
                        $isDone  = $currentIdx !== false && $stepIdx <= $currentIdx;
                        $isActive= $key === $order->order_status;
                    @endphp
                    <div class="flex-1 min-w-[120px] text-center relative">
                        @if(!$loop->last)
                        <div class="absolute top-4 left-1/2 w-full h-0.5 {{ $isDone ? 'bg-brand-navy' : 'bg-gray-200' }}"></div>
                        @endif
                        <div class="relative z-10 w-8 h-8 rounded-full mx-auto mb-2 flex items-center justify-center
                                    {{ $isActive ? 'bg-brand-yellow text-navy-900' : ($isDone ? 'bg-brand-navy text-white' : 'bg-gray-200 text-gray-400') }}">
                            @if($isDone && !$isActive)
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                </svg>
                            @else
                                <div class="w-2 h-2 rounded-full {{ $isActive ? 'bg-navy-900' : ($isDone ? 'bg-white' : 'bg-gray-400') }}"></div>
                            @endif
                        </div>
                        <p class="text-xs font-semibold {{ $isActive ? 'text-brand-navy' : ($isDone ? 'text-gray-700' : 'text-gray-300') }} leading-snug px-1">
                            {{ $step[0] }}
                        </p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Upload Payment Proof -->
        @if(in_array($order->payment_status, ['unpaid', 'rejected']))
        <div class="card border-2 border-brand-yellow/30 bg-amber-50">
            <div class="card-body">
                <h2 class="font-bold text-gray-900 mb-2 flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    {{ $order->payment_status === 'rejected' ? 'Bukti Pembayaran Ditolak – Upload Ulang' : 'Upload Bukti Pembayaran' }}
                </h2>
                <p class="text-sm text-gray-600 mb-4">
                    @if($order->payment_method === 'bank_transfer')
                        Transfer ke rekening BCA 1234567890 a/n Armor Sportwear, kemudian upload buktinya.
                    @elseif($order->payment_method === 'qris')
                        Scan QRIS di bawah ini dan upload bukti pembayaran.
                    @endif
                </p>
                <div class="bg-white rounded-xl p-4 mb-4 text-sm border border-amber-100">
                    <div class="flex justify-between mb-1"><span class="text-gray-500">Invoice</span><strong>{{ $order->invoice_number }}</strong></div>
                    <div class="flex justify-between"><span class="text-gray-500">Total</span><strong class="text-brand-navy">{{ $order->formatted_total }}</strong></div>
                </div>

                <form action="{{ route('orders.upload-payment', $order->invoice_number) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">File Bukti Pembayaran <span class="text-red-500">*</span></label>
                        <input type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf"
                               class="form-input py-2 file:mr-4 file:py-1 file:px-3 file:border-0 file:text-sm file:font-medium file:bg-brand-navy file:text-white file:rounded-lg file:cursor-pointer">
                        <p class="text-xs text-gray-400 mt-1">Format: JPG, JPEG, PNG, atau PDF. Maksimal 2MB.</p>
                        @error('payment_proof')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="btn-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        Upload Bukti Pembayaran
                    </button>
                </form>
            </div>
        </div>
        @elseif($order->payment_proof)
        <div class="card">
            <div class="card-body">
                <h2 class="font-bold text-gray-900 mb-3">Bukti Pembayaran</h2>
                <div class="flex items-center gap-3">
                    <span class="status-badge {{ $order->payment_status === 'paid' ? 'status-paid' : ($order->payment_status === 'waiting_confirmation' ? 'status-waiting' : 'status-rejected') }}">
                        {{ $order->payment_status_label }}
                    </span>
                    <a href="{{ $order->payment_proof_url }}" target="_blank"
                       class="text-brand-navy text-sm font-medium hover:underline flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        Lihat File
                    </a>
                </div>
            </div>
        </div>
        @endif

        <!-- Order Items -->
        <div class="card">
            <div class="card-body">
                <h2 class="font-bold text-gray-900 mb-4">Item Pesanan</h2>
                <div class="space-y-4">
                    @foreach($order->items as $item)
                    <div class="flex gap-4 py-3 border-b border-gray-50 last:border-0">
                        <div class="w-16 h-20 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                            @if($item->product?->main_image_url)
                                <img src="{{ $item->product->main_image_url }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="flex-1">
                            <p class="font-bold text-gray-900">{{ $item->product_name }}</p>
                            <div class="flex flex-wrap gap-2 mt-1">
                                <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded">Size: {{ $item->size }}</span>
                                @if($item->custom_name || $item->custom_number)
                                    <span class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded">{{ $item->custom_name }} #{{ $item->custom_number }}</span>
                                @endif
                                @if($item->badge)
                                    <span class="text-xs bg-purple-100 text-purple-700 px-2 py-0.5 rounded">{{ $item->badge->name }}</span>
                                @endif
                            </div>
                            @if($item->note)
                                <p class="text-xs text-gray-400 mt-1">📝 {{ $item->note }}</p>
                            @endif
                        </div>
                        <div class="text-right flex-shrink-0">
                            <p class="font-black text-brand-navy">{{ $item->formatted_subtotal }}</p>
                            <p class="text-xs text-gray-400">× {{ $item->quantity }}</p>
                        </div>
                    </div>
                    @endforeach

                    <div class="flex justify-between pt-2 font-black text-lg text-gray-900">
                        <span>Total</span>
                        <span class="text-brand-navy">{{ $order->formatted_total }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer Info -->
        <div class="card">
            <div class="card-body">
                <h2 class="font-bold text-gray-900 mb-4">Informasi Pengiriman</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                    <div><span class="text-gray-400">Nama</span><p class="font-medium">{{ $order->customer_name }}</p></div>
                    <div><span class="text-gray-400">WhatsApp</span><p class="font-medium">{{ $order->customer_phone }}</p></div>
                    <div><span class="text-gray-400">Email</span><p class="font-medium">{{ $order->customer_email }}</p></div>
                    <div><span class="text-gray-400">Metode Bayar</span><p class="font-medium">{{ $order->payment_method_label }}</p></div>
                    <div class="sm:col-span-2"><span class="text-gray-400">Alamat</span><p class="font-medium">{{ $order->address }}, {{ $order->city }}, {{ $order->province }} {{ $order->postal_code }}</p></div>
                    @if($order->note)
                    <div class="sm:col-span-2"><span class="text-gray-400">Catatan</span><p class="font-medium">{{ $order->note }}</p></div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-8">
        <a href="{{ route('my-orders') }}" class="btn-outline">← Riwayat Pesanan</a>
    </div>
</div>
@endsection
