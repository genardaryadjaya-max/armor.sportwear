<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan Armor Sportwear</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333333;
            font-size: 13px;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }
        .header {
            border-bottom: 3px solid #1e3a5f;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header table {
            width: 100%;
        }
        .title {
            font-size: 20px;
            font-weight: bold;
            color: #1e3a5f;
            text-transform: uppercase;
        }
        .subtitle {
            font-size: 12px;
            color: #666666;
            margin-top: 5px;
        }
        .date-range {
            text-align: right;
            font-size: 12px;
            font-weight: bold;
            color: #1e3a5f;
        }
        .stats-grid {
            margin-bottom: 25px;
            width: 100%;
        }
        .stats-card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px;
            text-align: center;
            width: 23%;
            float: left;
            margin-right: 2%;
        }
        .stats-card:last-child {
            margin-right: 0;
        }
        .stats-label {
            font-size: 10px;
            text-transform: uppercase;
            color: #64748b;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .stats-value {
            font-size: 16px;
            font-weight: bold;
            color: #0f172a;
        }
        .clearfix {
            clear: both;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #1e3a5f;
            margin-top: 25px;
            margin-bottom: 10px;
            border-left: 4px solid #f5c518;
            padding-left: 8px;
        }
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table-data th {
            background-color: #1e3a5f;
            color: #ffffff;
            font-weight: bold;
            text-align: left;
            padding: 8px 10px;
            font-size: 11px;
            text-transform: uppercase;
        }
        .table-data td {
            padding: 8px 10px;
            border-bottom: 1px solid #e2e8f0;
        }
        .table-data tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .font-bold {
            font-weight: bold;
        }
        .text-emerald {
            color: #10b981;
            font-weight: bold;
        }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
            text-align: center;
            font-size: 10px;
            color: #94a3b8;
        }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td>
                    <div class="title">ARMOR SPORTWEAR</div>
                    <div class="subtitle">Laporan Ringkasan Penjualan &amp; Bestseller</div>
                </td>
                <td class="date-range">
                    Periode:<br>
                    {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
                </td>
            </tr>
        </table>
    </div>

    <!-- Ringkasan Transaksi -->
    <div class="stats-grid">
        <div class="stats-card">
            <div class="stats-label">Total Pesanan</div>
            <div class="stats-value">{{ $totalOrders }}</div>
        </div>
        <div class="stats-card">
            <div class="stats-label">Pendapatan Lunas</div>
            <div class="stats-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        </div>
        <div class="stats-card">
            <div class="stats-label">Menunggu Bayar</div>
            <div class="stats-value">{{ $pendingOrders }}</div>
        </div>
        <div class="stats-card">
            <div class="stats-label">Selesai/Lunas</div>
            <div class="stats-value">{{ $paidOrders }}</div>
        </div>
    </div>
    <div class="clearfix"></div>

    <!-- Top Products -->
    <div class="section-title">10 Produk Jersey Terlaris (Lunas)</div>
    <table class="table-data">
        <thead>
            <tr>
                <th class="text-center" style="width: 8%">Rank</th>
                <th style="width: 50%">Nama Jersey</th>
                <th class="text-center" style="width: 20%">Kuantitas Terjual</th>
                <th class="text-right" style="width: 22%">Total Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($topProducts as $index => $item)
            <tr>
                <td class="text-center font-bold" style="color: #64748b;">{{ $index + 1 }}</td>
                <td class="font-bold">{{ $item->product_name }}</td>
                <td class="text-center">{{ $item->total_qty }} pcs</td>
                <td class="text-right text-emerald">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center" style="color: #64748b; padding: 20px;">Tidak ada data penjualan pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Laporan Penjualan Otomatis - Armor Sportwear. Dicetak pada {{ now()->format('d M Y H:i:s') }}.
    </div>
</body>
</html>
