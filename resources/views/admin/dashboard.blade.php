@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('breadcrumb', 'Dashboard')

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    @php
    $statCards = [
        ['label' => 'Total Produk',    'value' => $stats['total_products'],   'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', 'color' => 'bg-blue-500'],
        ['label' => 'Total Customer',  'value' => $stats['total_customers'],  'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'color' => 'bg-purple-500'],
        ['label' => 'Total Order',     'value' => $stats['total_orders'],     'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'color' => 'bg-brand-navy'],
        ['label' => 'Total Pendapatan','value' => 'Rp ' . number_format($stats['total_revenue'], 0, ',', '.'), 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 8v1m0 0c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'bg-emerald-500'],
    ];
    @endphp

    @foreach($statCards as $card)
    <div class="bg-white rounded-2xl p-5 shadow-card">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs text-gray-400 font-medium uppercase tracking-wider mb-1">{{ $card['label'] }}</p>
                <p class="text-2xl font-black text-gray-900">{{ $card['value'] }}</p>
            </div>
            <div class="{{ $card['color'] }} w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $card['icon'] }}"/>
                </svg>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Order Status Summary -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
    @php
    $statusData = [
        ['label' => 'Pending',    'value' => $stats['pending_orders'],    'class' => 'bg-yellow-100 text-yellow-800'],
        ['label' => 'Menunggu',   'value' => $stats['waiting_orders'],    'class' => 'bg-blue-100 text-blue-800'],
        ['label' => 'Dibayar',    'value' => $stats['paid_orders'],       'class' => 'bg-green-100 text-green-800'],
        ['label' => 'Diproses',   'value' => $stats['processing_orders'], 'class' => 'bg-purple-100 text-purple-800'],
        ['label' => 'Selesai',    'value' => $stats['completed_orders'],  'class' => 'bg-emerald-100 text-emerald-800'],
    ];
    @endphp
    @foreach($statusData as $s)
    <div class="bg-white rounded-xl p-4 shadow-card text-center">
        <div class="text-2xl font-black text-gray-900 mb-1">{{ $s['value'] }}</div>
        <span class="status-badge {{ $s['class'] }}">{{ $s['label'] }}</span>
    </div>
    @endforeach
</div>

<!-- Recent Orders -->
<div class="bg-white rounded-2xl shadow-card overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
        <h2 class="font-bold text-gray-900">Pesanan Terbaru</h2>
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-brand-navy font-medium hover:underline">Lihat Semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="table-header">Invoice</th>
                    <th class="table-header">Customer</th>
                    <th class="table-header">Total</th>
                    <th class="table-header">Status Pesanan</th>
                    <th class="table-header">Pembayaran</th>
                    <th class="table-header">Tanggal</th>
                    <th class="table-header">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($recentOrders as $order)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="table-cell font-bold text-brand-navy">{{ $order->invoice_number }}</td>
                    <td class="table-cell">{{ $order->customer_name }}</td>
                    <td class="table-cell font-semibold">{{ $order->formatted_total }}</td>
                    <td class="table-cell"><span class="status-badge {{ $order->order_status_class }}">{{ $order->order_status_label }}</span></td>
                    <td class="table-cell">
                        <span class="status-badge {{ $order->payment_status === 'paid' ? 'status-paid' : ($order->payment_status === 'waiting_confirmation' ? 'status-waiting' : 'status-pending') }}">
                            {{ $order->payment_status_label }}
                        </span>
                    </td>
                    <td class="table-cell text-gray-400">{{ $order->created_at->format('d M Y') }}</td>
                    <td class="table-cell">
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn-navy btn-sm text-xs">Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
