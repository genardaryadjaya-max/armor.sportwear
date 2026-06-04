@extends('layouts.admin')
@section('title', 'Daftar Customer')
@section('breadcrumb', 'Customers')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-bold text-gray-900">Kelola Customer</h1>
</div>

<!-- Search Form -->
<div class="bg-white rounded-2xl shadow-card p-4 mb-5">
    <form action="{{ route('admin.customers.index') }}" method="GET" class="flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email customer..." class="form-input flex-1">
        <button type="submit" class="btn-navy btn-sm px-6">Cari</button>
        <a href="{{ route('admin.customers.index') }}" class="btn-outline btn-sm px-4">Reset</a>
    </form>
</div>

<!-- Table -->
<div class="bg-white rounded-2xl shadow-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="table-header">Nama</th>
                    <th class="table-header">Email</th>
                    <th class="table-header">WhatsApp / HP</th>
                    <th class="table-header text-center">Total Order</th>
                    <th class="table-header">Bergabung Pada</th>
                    <th class="table-header">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($customers as $customer)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="table-cell">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-brand-navy rounded-full flex items-center justify-center text-white font-bold text-xs flex-shrink-0">
                                {{ strtoupper(substr($customer->name, 0, 1)) }}
                            </div>
                            <span class="font-semibold text-gray-900 text-sm">{{ $customer->name }}</span>
                        </div>
                    </td>
                    <td class="table-cell text-sm text-gray-600">{{ $customer->email }}</td>
                    <td class="table-cell">
                        @if($customer->phone)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $customer->phone) }}" target="_blank" class="text-green-600 hover:underline font-medium text-sm flex items-center gap-1">
                                {{ $customer->phone }}
                            </a>
                        @else
                            <span class="text-xs text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="table-cell text-center font-bold text-brand-navy">{{ $customer->orders_count }} order</td>
                    <td class="table-cell text-gray-400 text-xs">{{ $customer->created_at->format('d M Y') }}</td>
                    <td class="table-cell">
                        <a href="{{ route('admin.customers.show', $customer) }}" class="btn-navy btn-sm text-xs">Detail &amp; Riwayat</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="table-cell text-center text-gray-400 py-10">Belum ada customer terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $customers->links() }}</div>
</div>
@endsection
