<table>
    <thead>
        <tr>
            <th colspan="4" style="font-size: 16px; font-weight: bold; text-align: center;">LAPORAN PENJUALAN ARMOR SPORTWEAR</th>
        </tr>
        <tr>
            <th colspan="4" style="font-size: 12px; font-weight: bold; text-align: center;">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}</th>
        </tr>
        <tr>
            <th colspan="4"></th>
        </tr>
        <tr>
            <th colspan="4" style="font-size: 13px; font-weight: bold;">Rangkuman Transaksi</th>
        </tr>
        <tr>
            <th style="font-weight: bold; background-color: #f3f4f6;">Indikator</th>
            <th style="font-weight: bold; background-color: #f3f4f6;" colspan="3">Nilai</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Total Pesanan</td>
            <td colspan="3">{{ $totalOrders }}</td>
        </tr>
        <tr>
            <td>Total Pendapatan (Lunas)</td>
            <td colspan="3">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Menunggu Pembayaran</td>
            <td colspan="3">{{ $pendingOrders }}</td>
        </tr>
        <tr>
            <td>Transaksi Berhasil (Lunas)</td>
            <td colspan="3">{{ $paidOrders }}</td>
        </tr>
        <tr>
            <td colspan="4"></td>
        </tr>
        <tr>
            <th colspan="4" style="font-size: 13px; font-weight: bold;">10 Produk Jersey Terlaris (Lunas)</th>
        </tr>
        <tr>
            <th style="font-weight: bold; background-color: #1e3a5f; color: #ffffff; text-align: center;">Rank</th>
            <th style="font-weight: bold; background-color: #1e3a5f; color: #ffffff;" colspan="2">Produk Jersey</th>
            <th style="font-weight: bold; background-color: #1e3a5f; color: #ffffff; text-align: center;">Kuantitas Terjual</th>
            <th style="font-weight: bold; background-color: #1e3a5f; color: #ffffff; text-align: right;">Pendapatan</th>
        </tr>
        @forelse($topProducts as $index => $item)
        <tr>
            <td style="text-align: center;">{{ $index + 1 }}</td>
            <td colspan="2">{{ $item->product_name }}</td>
            <td style="text-align: center;">{{ $item->total_qty }} pcs</td>
            <td style="text-align: right;">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="5" style="text-align: center; color: #9ca3af;">Tidak ada data penjualan pada periode ini.</td>
        </tr>
        @endforelse
    </tbody>
</table>
