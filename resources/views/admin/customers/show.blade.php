@extends('layouts.admin')
@section('title', 'Detail Customer: ' . $customer->name)
@section('breadcrumb', 'Customers → Detail')

@section('content')
<div class="max-w-4xl">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-bold text-gray-900">Detail Customer</h1>
        <a href="{{ route('admin.customers.index') }}" class="btn-outline btn-sm">← Kembali</a>
    </div>

    <!-- Customer Profile Card -->
    <div class="bg-white rounded-2xl shadow-card p-6 mb-8 flex flex-col md:flex-row items-start md:items-center gap-6">
        <div class="w-16 h-16 bg-navy-900 text-white rounded-full flex items-center justify-center font-bold text-2xl">
            {{ strtoupper(substr($customer->name, 0, 1)) }}
        </div>
        <div class="flex-1 space-y-1">
            <h2 class="text-lg font-bold text-gray-900">{{ $customer->name }}</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-x-6 gap-y-1 text-sm text-gray-600">
                <p>✉️ <span class="font-medium ml-1">{{ $customer->email }}</span></p>
                <p>📞 
                    @if($customer->phone)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $customer->phone) }}" target="_blank" class="font-medium text-green-600 hover:underline ml-1">{{ $customer->phone }}</a>
                    @else
                        <span class="text-gray-400 ml-1">-</span>
                    @endif
                </p>
                <p>📅 Bergabung: <span class="font-medium ml-1">{{ $customer->created_at->format('d F Y') }}</span></p>
            </div>
        </div>
    </div>

    <!-- Customer Orders History -->
    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h3 class="font-bold text-gray-900">Riwayat Pesanan</h3>
            <p class="text-xs text-gray-400 mt-1">Daftar semua pesanan yang dilakukan oleh customer ini</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="table-header">Invoice</th>
                        <th class="table-header">Total</th>
                        <th class="table-header">Status Pesanan</th>
                        <th class="table-header">Pembayaran</th>
                        <th class="table-header">Tanggal</th>
                        <th class="table-header">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($orders as $order)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="table-cell font-bold text-brand-navy">{{ $order->invoice_number }}</td>
                        <td class="table-cell font-semibold">{{ $order->formatted_total }}</td>
                        <td class="table-cell"><span class="status-badge {{ $order->order_status_class }}">{{ $order->order_status_label }}</span></td>
                        <td class="table-cell">
                            <span class="status-badge {{ $order->payment_status === 'paid' ? 'status-paid' : ($order->payment_status === 'waiting_confirmation' ? 'status-waiting' : 'status-pending') }}">
                                {{ $order->payment_status_label }}
                            </span>
                        </td>
                        <td class="table-cell text-gray-400 text-xs">{{ $order->created_at->format('d M Y, H:i') }}</td>
                        <td class="table-cell">
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn-navy btn-sm text-xs">Detail Order</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="table-cell text-center text-gray-400 py-10">Belum ada riwayat pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $orders->links() }}</div>
    </div>
</div>
@endsection
