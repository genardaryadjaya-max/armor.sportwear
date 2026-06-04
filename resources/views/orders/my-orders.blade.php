@extends('layouts.app')
@section('title', 'Pesanan Saya')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-3xl font-black text-gray-900 mb-8">Pesanan Saya</h1>

    @if($orders->isEmpty())
        <div class="text-center py-20 bg-white rounded-2xl shadow-card">
            <svg class="w-16 h-16 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <h2 class="text-lg font-bold text-gray-500 mb-3">Belum ada pesanan</h2>
            <p class="text-gray-400 mb-6">Yuk mulai custom jersey pertama kamu!</p>
            <a href="{{ route('products.index') }}" class="btn-primary">Pilih Jersey</a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
            <div class="card hover:shadow-card-hover transition-shadow duration-200">
                <div class="card-body">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-3 mb-1">
                                <h3 class="font-bold text-gray-900">{{ $order->invoice_number }}</h3>
                                <span class="status-badge {{ $order->order_status_class }}">{{ $order->order_status_label }}</span>
                            </div>
                            <p class="text-sm text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
                            <p class="text-sm text-gray-400 mt-1">{{ $order->items->count() }} item jersey</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="text-right">
                                <div class="font-black text-brand-navy text-lg">{{ $order->formatted_total }}</div>
                                <div class="text-xs text-gray-400">{{ $order->payment_status_label }}</div>
                            </div>
                            <a href="{{ route('my-orders.show', $order->invoice_number) }}"
                               class="btn-navy btn-sm whitespace-nowrap">
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-6">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
