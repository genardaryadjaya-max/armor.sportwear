<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $order->invoice_number }} – Armor Sportwear</title>
    <style>
        body {
            font-family: 'Inter', Helvetica, Arial, sans-serif;
            color: #333333;
            font-size: 13px;
            line-height: 1.5;
            margin: 0;
            padding: 30px;
            background-color: #ffffff;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        .header {
            border-bottom: 2px solid #1e3a5f;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header table {
            width: 100%;
        }
        .brand-name {
            font-size: 24px;
            font-weight: 800;
            color: #1e3a5f;
            letter-spacing: -0.5px;
        }
        .brand-sub {
            font-size: 11px;
            font-weight: 600;
            color: #f5c518;
            text-transform: uppercase;
        }
        .invoice-title {
            text-align: right;
            font-size: 20px;
            font-weight: bold;
            color: #1e3a5f;
        }
        .invoice-meta {
            text-align: right;
            font-size: 12px;
            color: #64748b;
            margin-top: 5px;
        }
        .details-table {
            width: 100%;
            margin-bottom: 30px;
        }
        .details-table td {
            vertical-align: top;
            width: 50%;
        }
        .details-heading {
            font-size: 11px;
            text-transform: uppercase;
            color: #64748b;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .details-value {
            font-size: 13px;
            font-weight: 500;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .items-table th {
            background-color: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            color: #475569;
            font-weight: 600;
            text-align: left;
            padding: 12px 10px;
            font-size: 11px;
            text-transform: uppercase;
        }
        .items-table td {
            padding: 12px 10px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }
        .custom-badge {
            display: inline-block;
            background-color: #f1f5f9;
            color: #475569;
            font-size: 10px;
            font-weight: 500;
            padding: 2px 6px;
            border-radius: 4px;
            margin-right: 4px;
            margin-top: 3px;
        }
        .custom-text {
            background-color: #eff6ff;
            color: #1d4ed8;
        }
        .custom-badge-pill {
            background-color: #faf5ff;
            color: #6b21a8;
        }
        .subtotal-table {
            width: 40%;
            margin-left: auto;
            margin-bottom: 30px;
            border-collapse: collapse;
        }
        .subtotal-table td {
            padding: 8px 10px;
            font-size: 13px;
        }
        .subtotal-label {
            color: #64748b;
            text-align: right;
        }
        .subtotal-val {
            text-align: right;
            font-weight: 600;
        }
        .grand-total {
            font-size: 16px;
            font-weight: 800;
            color: #1e3a5f;
            border-top: 2px solid #e2e8f0;
            padding-top: 10px;
        }
        .note-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 30px;
            font-size: 12px;
            color: #475569;
        }
        .no-print-bar {
            max-width: 800px;
            margin: 0 auto 20px auto;
            text-align: right;
        }
        .btn-print {
            background-color: #1e3a5f;
            color: #ffffff;
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-print:hover {
            background-color: #0f2035;
        }
        @media print {
            .no-print-bar {
                display: none;
            }
            body {
                padding: 0;
            }
            .invoice-box {
                border: none;
                box-shadow: none;
                padding: 0;
            }
        }
    </style>
</head>
<body>

    <div class="no-print-bar">
        <button class="btn-print" onclick="window.print()">Print / PDF</button>
    </div>

    <div class="invoice-box">
        <!-- Header -->
        <div class="header">
            <table>
                <tr>
                    <td>
                        <div class="brand-name">ARMOR SPORTWEAR</div>
                        <div class="brand-sub">Custom Jersey Premium</div>
                    </td>
                    <td>
                        <div class="invoice-title">INVOICE</div>
                        <div class="invoice-meta">
                            No. Invoice: <strong>{{ $order->invoice_number }}</strong><br>
                            Tanggal: {{ $order->created_at->format('d M Y, H:i') }} WIB
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Billing/Shipping details -->
        <table class="details-table">
            <tr>
                <td>
                    <div class="details-heading">Informasi Customer</div>
                    <div class="details-value">
                        <strong>{{ $order->customer_name }}</strong><br>
                        WhatsApp: {{ $order->customer_phone }}<br>
                        Email: {{ $order->customer_email }}
                    </div>
                </td>
                <td>
                    <div class="details-heading">Tujuan Pengiriman</div>
                    <div class="details-value">
                        {{ $order->address }}<br>
                        {{ $order->city }}, {{ $order->province }}<br>
                        Kode Pos: {{ $order->postal_code }}
                    </div>
                </td>
            </tr>
        </table>

        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th>Detail Produk Jersey</th>
                    <th style="text-align: right; width: 15%">Harga Dasar</th>
                    <th style="text-align: center; width: 10%">Qty</th>
                    <th style="text-align: right; width: 20%">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>
                        <strong>{{ $item->product_name }}</strong>
                        <div style="margin-top: 3px;">
                            <span class="custom-badge">Size: {{ $item->size }}</span>
                            @if($item->custom_name || $item->custom_number)
                                <span class="custom-badge custom-text">Name/Num: {{ $item->custom_name }} #{{ $item->custom_number }}</span>
                            @endif
                            @if($item->badge)
                                <span class="custom-badge custom-badge-pill">Badge: {{ $item->badge->name }}</span>
                            @endif
                        </div>
                        @if($item->note)
                            <div style="font-size: 11px; color: #64748b; margin-top: 5px;">📝 Catatan: {{ $item->note }}</div>
                        @endif
                    </td>
                    <td style="text-align: right;">{{ $item->formatted_unit_price }}</td>
                    <td style="text-align: center;">{{ $item->quantity }}</td>
                    <td style="text-align: right; font-weight: 600;">{{ $item->formatted_subtotal }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals & Payment Info -->
        <table style="width: 100%;">
            <tr>
                <td style="vertical-align: top; width: 50%">
                    <div class="details-heading">Informasi Pembayaran</div>
                    <div class="details-value" style="font-size: 12px; line-height: 1.6;">
                        Metode: <strong>{{ $order->payment_method_label }}</strong><br>
                        Status Pembayaran: <strong>{{ $order->payment_status_label }}</strong><br>
                        Status Order: <strong>{{ $order->order_status_label }}</strong>
                        @if($order->tracking_number)
                            <br>No. Resi Pengiriman: <strong style="font-family: monospace;">{{ $order->tracking_number }}</strong>
                        @endif
                    </div>
                </td>
                <td style="vertical-align: top; width: 50%">
                    <table class="subtotal-table">
                        <tr>
                            <td class="subtotal-label">Subtotal</td>
                            <td class="subtotal-val">{{ $order->formatted_total }}</td>
                        </tr>
                        <tr>
                            <td class="subtotal-label">Ongkos Kirim</td>
                            <td class="subtotal-val">Rp 0</td>
                        </tr>
                        <tr class="grand-total">
                            <td class="subtotal-label grand-total">Total Bayar</td>
                            <td class="subtotal-val grand-total">{{ $order->formatted_total }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <!-- Note Box -->
        @if($order->note)
        <div class="note-box">
            <strong>Catatan Tambahan Customer:</strong><br>
            {{ $order->note }}
        </div>
        @endif

        <div style="text-align: center; margin-top: 50px; font-size: 11px; color: #94a3b8;">
            Terima kasih telah berbelanja custom jersey premium di Armor Sportwear!
        </div>
    </div>

    <script>
        // Auto trigger print window when document loaded
        window.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                window.print();
            }, 500);
        });
    </script>
</body>
</html>
