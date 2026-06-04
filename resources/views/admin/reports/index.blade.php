@extends('layouts.admin')
@section('title', 'Laporan Penjualan')
@section('breadcrumb', 'Laporan')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <h1 class="text-xl font-bold text-gray-900">Laporan Penjualan</h1>
    
    <!-- Action Buttons -->
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.reports.export-pdf', request()->query()) }}" class="btn-navy btn-sm inline-flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Export PDF
        </a>
        <a href="{{ route('admin.reports.export-excel', request()->query()) }}" class="btn-primary btn-sm inline-flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Export Excel
        </a>
    </div>
</div>

<!-- Date Filter Card -->
<div class="bg-white rounded-2xl shadow-card p-5 mb-8">
    <form action="{{ route('admin.reports.index') }}" method="GET" class="flex flex-col sm:flex-row items-end gap-4">
        <div class="flex-1 w-full">
            <label class="form-label">Tanggal Mulai</label>
            <input type="date" name="start_date" value="{{ $startDate }}" class="form-input">
        </div>
        <div class="flex-1 w-full">
            <label class="form-label">Tanggal Akhir</label>
            <input type="date" name="end_date" value="{{ $endDate }}" class="form-input">
        </div>
        <div class="w-full sm:w-auto flex gap-2">
            <button type="submit" class="btn-navy w-full sm:w-auto px-6 py-2.5 text-sm">Filter Laporan</button>
            <a href="{{ route('admin.reports.index') }}" class="btn-outline w-full sm:w-auto px-5 py-2.5 text-sm text-center">Reset</a>
        </div>
    </form>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="bg-white rounded-2xl p-5 shadow-card border-l-4 border-brand-navy">
        <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-1">Total Pesanan</p>
        <p class="text-3xl font-black text-gray-900">{{ $totalOrders }}</p>
        <p class="text-xs text-gray-400 mt-2">Dalam rentang tanggal terpilih</p>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-card border-l-4 border-emerald-500">
        <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-1">Total Pendapatan (Lunas)</p>
        <p class="text-3xl font-black text-gray-900">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-2">Dari pesanan berstatus paid/lunas</p>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-card border-l-4 border-yellow-500">
        <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-1">Menunggu Pembayaran</p>
        <p class="text-3xl font-black text-gray-900">{{ $pendingOrders }}</p>
        <p class="text-xs text-gray-400 mt-2">Pesanan baru belum dibayar</p>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-card border-l-4 border-green-500">
        <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-1">Transaksi Berhasil</p>
        <p class="text-3xl font-black text-gray-900">{{ $paidOrders }}</p>
        <p class="text-xs text-gray-400 mt-2">Pesanan berstatus lunas</p>
    </div>
</div>

<!-- Top Products Section -->
<div class="bg-white rounded-2xl shadow-card overflow-hidden">
    <div class="p-6 border-b border-gray-100">
        <h2 class="font-bold text-gray-900">10 Produk Jersey Terlaris (Lunas)</h2>
        <p class="text-xs text-gray-400 mt-1">Berdasarkan total kuantitas jersey yang dipesan dan telah dibayar</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="table-header w-16 text-center">Rank</th>
                    <th class="table-header">Produk Jersey</th>
                    <th class="table-header text-center">Kuantitas Terjual</th>
                    <th class="table-header text-right">Pendapatan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($topProducts as $index => $item)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="table-cell text-center font-bold text-gray-400">{{ $index + 1 }}</td>
                    <td class="table-cell font-semibold text-gray-900">{{ $item->product_name }}</td>
                    <td class="table-cell text-center font-bold text-brand-navy">{{ $item->total_qty }} pcs</td>
                    <td class="table-cell text-right font-semibold text-emerald-600">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="table-cell text-center text-gray-400 py-10">Belum ada data penjualan pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
