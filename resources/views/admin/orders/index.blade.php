@extends('layouts.admin')
@section('title', 'Pesanan')
@section('breadcrumb', 'Orders')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-bold text-gray-900">Daftar Pesanan</h1>
</div>

<!-- Filter -->
<div class="bg-white rounded-2xl shadow-card p-4 mb-5">
    <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Invoice / nama / email..." class="form-input flex-1 min-w-48">
        <select name="order_status" class="form-select w-48">
            <option value="">Semua Status</option>
            @foreach($orderStatuses as $val => $label)
            <option value="{{ $val }}" {{ request('order_status') === $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <select name="payment_status" class="form-select w-48">
            <option value="">Semua Pembayaran</option>
            @foreach($paymentStatuses as $val => $label)
            <option value="{{ $val }}" {{ request('payment_status') === $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-navy btn-sm px-5">Filter</button>
        <a href="{{ route('admin.orders.index') }}" class="btn-outline btn-sm px-4">Reset</a>
    </form>
</div>

<!-- Table -->
<div class="bg-white rounded-2xl shadow-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="table-header">Invoice</th>
                    <th class="table-header">Customer</th>
                    <th class="table-header">Total</th>
                    <th class="table-header">Status</th>
                    <th class="table-header">Pembayaran</th>
                    <th class="table-header">Tanggal</th>
                    <th class="table-header">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($orders as $order)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="table-cell font-bold text-brand-navy text-sm">{{ $order->invoice_number }}</td>
                    <td class="table-cell">
                        <div class="font-medium text-sm">{{ $order->customer_name }}</div>
                        <div class="text-xs text-gray-400">{{ $order->customer_phone }}</div>
                    </td>
                    <td class="table-cell font-bold">{{ $order->formatted_total }}</td>
                    <td class="table-cell"><span class="status-badge {{ $order->order_status_class }}">{{ $order->order_status_label }}</span></td>
                    <td class="table-cell">
                        <span class="status-badge {{ $order->payment_status === 'paid' ? 'status-completed' : ($order->payment_status === 'waiting_confirmation' ? 'status-waiting' : ($order->payment_status === 'rejected' ? 'status-cancelled' : 'status-pending')) }}">
                            {{ $order->payment_status_label }}
                        </span>
                    </td>
                    <td class="table-cell text-gray-400 text-sm">{{ $order->created_at->format('d M Y') }}</td>
                    <td class="table-cell">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn-navy btn-sm text-xs">Detail</a>
                            <a href="{{ route('admin.orders.print', $order) }}" target="_blank" class="btn-outline btn-sm text-xs">Print</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="table-cell text-center text-gray-400 py-10">Tidak ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $orders->links() }}</div>
</div>
@endsection
