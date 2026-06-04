@extends('layouts.app')
@section('title', 'Bulk Order Jersey')
@section('description', 'Pesan jersey dalam jumlah banyak untuk tim, kelas, atau komunitas. Upload CSV atau isi manual.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Header -->
    <div class="mb-8">
        <div class="inline-flex items-center gap-2 bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm font-semibold mb-3">
            👥 Bulk Order
        </div>
        <h1 class="text-3xl font-black text-gray-900 mb-2">Bulk Order Jersey</h1>
        <p class="text-gray-500">Pesan jersey untuk seluruh tim dalam satu transaksi. Cocok untuk tim futsal, kelas, komunitas, dan event kampus.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

        <!-- LEFT: Controls -->
        <div class="lg:col-span-1 space-y-4">
            <!-- Pilih Produk -->
            <div class="card">
                <div class="card-body">
                    <h3 class="font-bold text-gray-900 mb-3">1. Pilih Produk</h3>
                    <select id="product-select" class="form-select text-sm" onchange="onProductChange()">
                        <option value="">-- Pilih Jersey --</option>
                        @foreach($products as $product)
                        <option value="{{ $product->id }}"
                                data-price="{{ $product->base_price }}"
                                data-custom="{{ $product->custom_price }}"
                                data-name="{{ $product->name }}">
                            {{ $product->name }} – Rp{{ number_format($product->base_price, 0, ',', '.') }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- CSV Upload -->
            <div class="card">
                <div class="card-body">
                    <h3 class="font-bold text-gray-900 mb-3">2. Upload CSV (Opsional)</h3>
                    <a href="{{ route('bulk-order.template') }}"
                       class="flex items-center gap-2 text-sm text-brand-navy font-semibold hover:underline mb-3">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Download Template CSV
                    </a>
                    <input type="file" id="csv-file" accept=".csv,.txt"
                           class="form-input py-2 text-sm file:mr-3 file:py-1 file:px-2 file:border-0 file:text-xs file:font-medium file:bg-brand-navy file:text-white file:rounded file:cursor-pointer"
                           onchange="handleCsvUpload()">
                    <p class="text-xs text-gray-400 mt-2">Format: CSV dengan kolom name, number, size, badge, quantity, note</p>

                    <div id="csv-status" class="hidden mt-3"></div>
                </div>
            </div>

            <!-- Actions -->
            <div class="card">
                <div class="card-body space-y-3">
                    <h3 class="font-bold text-gray-900 mb-1">3. Checkout</h3>
                    <div class="bg-gray-50 rounded-xl p-3 text-sm">
                        <div class="flex justify-between text-gray-500 mb-1">
                            <span>Total Item</span>
                            <span id="total-items-count">0</span>
                        </div>
                        <div class="flex justify-between font-bold text-gray-900">
                            <span>Grand Total</span>
                            <span id="grand-total" class="text-brand-navy">Rp 0</span>
                        </div>
                    </div>

                    <form id="bulk-cart-form" action="{{ route('bulk-order.add-to-cart') }}" method="POST">
                        @csrf
                        <input type="hidden" id="form-product-id" name="product_id" value="">
                        <div id="rows-hidden-inputs"></div>
                        <button type="button" onclick="submitBulkOrder('cart')"
                                class="btn-primary w-full btn-sm justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            Tambah ke Cart
                        </button>
                    </form>

                    @auth
                    <button onclick="submitBulkOrder('checkout')"
                            class="btn-navy w-full btn-sm justify-center">
                        Langsung Checkout
                    </button>
                    @else
                    <a href="{{ route('login') }}" class="btn-navy w-full btn-sm justify-center text-center block">
                        Login untuk Checkout
                    </a>
                    @endauth
                </div>
            </div>
        </div>

        <!-- RIGHT: Table -->
        <div class="lg:col-span-3">
            <div class="card">
                <div class="card-body">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-gray-900">Data Jersey</h3>
                        <button type="button" onclick="addRow()"
                                class="btn-navy btn-sm text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Tambah Baris
                        </button>
                    </div>

                    <!-- Scrollable Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm min-w-[800px]" id="bulk-table">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="table-header w-10">No</th>
                                    <th class="table-header">Nama</th>
                                    <th class="table-header w-20">Nomor</th>
                                    <th class="table-header w-28">Size *</th>
                                    <th class="table-header">Badge</th>
                                    <th class="table-header w-20">Qty *</th>
                                    <th class="table-header">Catatan</th>
                                    <th class="table-header w-28">Subtotal</th>
                                    <th class="table-header w-16">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="bulk-tbody">
                                <!-- Rows added by JS -->
                            </tbody>
                        </table>
                    </div>

                    <div id="no-rows-msg" class="text-center py-10 text-gray-400">
                        <p class="mb-2">Belum ada data. Klik "Tambah Baris" atau upload CSV.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// ===== DATA =====
const BADGES = @json($badges);
const SIZES  = @json($sizes);
let productBasePrice  = 0;
let productCustomPrice = 0;
let rowCount = 0;

function onProductChange() {
    const sel = document.getElementById('product-select');
    const opt = sel.selectedOptions[0];
    if (opt.value) {
        productBasePrice   = parseInt(opt.dataset.price || 0);
        productCustomPrice = parseInt(opt.dataset.custom || 0);
        document.getElementById('form-product-id').value = opt.value;
        recalculateAll();
    }
}

// ===== ROWS =====
function addRow(data = {}) {
    rowCount++;
    const tbody = document.getElementById('bulk-tbody');
    document.getElementById('no-rows-msg').style.display = 'none';

    const badgeOptions = BADGES.map(b => `<option value="${b.id}" data-price="${b.price}" ${data.badge_id == b.id ? 'selected' : ''}>${b.name}${b.price > 0 ? ' +Rp'+b.price.toLocaleString('id-ID') : ''}</option>`).join('');
    const sizeOptions  = SIZES.map(s => `<option value="${s}" ${data.size === s ? 'selected' : ''}>${s}</option>`).join('');

    const tr = document.createElement('tr');
    tr.id = `row-${rowCount}`;
    tr.className = 'border-b border-gray-50 hover:bg-gray-50 transition-colors';
    tr.innerHTML = `
        <td class="table-cell text-gray-400 font-bold">${rowCount}</td>
        <td class="table-cell">
            <input type="text" class="form-input py-1.5 text-xs uppercase row-name" maxlength="12"
                   placeholder="Nama" value="${data.custom_name || ''}"
                   oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g,''); calcRow(${rowCount})">
        </td>
        <td class="table-cell">
            <input type="text" class="form-input py-1.5 text-xs w-16 row-number" maxlength="2"
                   placeholder="No" value="${data.custom_number || ''}"
                   oninput="this.value=this.value.replace(/[^0-9]/g,''); calcRow(${rowCount})">
        </td>
        <td class="table-cell">
            <select class="form-select py-1.5 text-xs row-size" onchange="calcRow(${rowCount})">
                <option value="">Pilih</option>
                ${sizeOptions}
            </select>
        </td>
        <td class="table-cell">
            <select class="form-select py-1.5 text-xs row-badge" onchange="calcRow(${rowCount})">
                <option value="">No Badge</option>
                ${badgeOptions}
            </select>
        </td>
        <td class="table-cell">
            <input type="number" class="form-input py-1.5 text-xs w-16 row-qty" min="1" max="999"
                   value="${data.quantity || 1}" oninput="calcRow(${rowCount})">
        </td>
        <td class="table-cell">
            <input type="text" class="form-input py-1.5 text-xs row-note" placeholder="Catatan"
                   value="${data.note || ''}">
        </td>
        <td class="table-cell font-bold text-brand-navy row-subtotal text-xs">Rp 0</td>
        <td class="table-cell">
            <button onclick="removeRow(${rowCount})" class="text-red-400 hover:text-red-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>
        </td>
    `;
    tbody.appendChild(tr);
    calcRow(rowCount);
}

function removeRow(id) {
    const row = document.getElementById(`row-${id}`);
    if (row) { row.remove(); recalculateAll(); }
    if (document.getElementById('bulk-tbody').children.length === 0) {
        document.getElementById('no-rows-msg').style.display = 'block';
    }
}

function calcRow(id) {
    const row   = document.getElementById(`row-${id}`);
    if (!row) return;

    const name    = row.querySelector('.row-name').value.trim();
    const number  = row.querySelector('.row-number').value.trim();
    const badgeSel = row.querySelector('.row-badge');
    const badgeOpt = badgeSel.selectedOptions[0];
    const badgePrice = badgeOpt && badgeOpt.value ? parseInt(badgeOpt.dataset.price || 0) : 0;
    const qty     = parseInt(row.querySelector('.row-qty').value || 1);
    const customP = (name || number) ? productCustomPrice : 0;
    const subtotal = (productBasePrice + customP + badgePrice) * qty;

    row.querySelector('.row-subtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
    recalculateAll();
}

function recalculateAll() {
    let grand = 0, totalItems = 0;
    document.querySelectorAll('#bulk-tbody tr').forEach(row => {
        const subtotalText = row.querySelector('.row-subtotal')?.textContent || 'Rp 0';
        const num = parseInt(subtotalText.replace(/[^0-9]/g, '')) || 0;
        grand += num;
        totalItems += parseInt(row.querySelector('.row-qty')?.value || 0);
    });
    document.getElementById('grand-total').textContent = 'Rp ' + grand.toLocaleString('id-ID');
    document.getElementById('total-items-count').textContent = totalItems;
}

// ===== CSV UPLOAD =====
function handleCsvUpload() {
    const file = document.getElementById('csv-file').files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function(e) {
        const lines = e.target.result.split('\n').filter(l => l.trim());
        const headers = lines.shift(); // skip header row

        // Clear existing rows
        document.getElementById('bulk-tbody').innerHTML = '';
        rowCount = 0;

        let validRows = 0, errorRows = [];
        const statusDiv = document.getElementById('csv-status');
        statusDiv.classList.remove('hidden');

        lines.forEach((line, idx) => {
            const cols = line.split(',').map(c => c.trim().replace(/^"|"$/g, ''));
            if (cols.length < 5 || cols.every(c => !c)) return;

            const [name, number, size, badgeName, qty, note] = cols;
            const errors = [];

            if (size && !@json($sizes).includes(size.toUpperCase())) {
                errors.push(`Baris ${idx+2}: Size '${size}' tidak valid.`);
            }
            if (parseInt(qty) < 1) errors.push(`Baris ${idx+2}: Qty minimal 1.`);
            if (name && name.length > 12) errors.push(`Baris ${idx+2}: Nama max 12 karakter.`);
            if (number && !/^\d{1,2}$/.test(number)) errors.push(`Baris ${idx+2}: Nomor hanya 1-2 digit.`);

            if (errors.length) {
                errorRows = errorRows.concat(errors);
            }

            // Find badge
            const badge = BADGES.find(b => b.name.toLowerCase() === (badgeName || '').toLowerCase());

            addRow({
                custom_name: name,
                custom_number: number,
                size: size?.toUpperCase(),
                badge_id: badge?.id,
                quantity: parseInt(qty) || 1,
                note: note === '-' ? '' : note,
            });
            validRows++;
        });

        if (errorRows.length) {
            statusDiv.innerHTML = `<div class="bg-red-50 border border-red-200 rounded-lg p-3 text-xs text-red-700 space-y-1">
                <p class="font-bold">⚠ Ada ${errorRows.length} error:</p>
                ${errorRows.map(e => `<p>${e}</p>`).join('')}
            </div>`;
        } else {
            statusDiv.innerHTML = `<div class="bg-green-50 border border-green-200 rounded-lg p-3 text-xs text-green-700">
                ✓ ${validRows} baris berhasil diimport. Periksa data sebelum checkout.
            </div>`;
        }
    };
    reader.readAsText(file);
}

// ===== SUBMIT =====
function submitBulkOrder(action) {
    if (!document.getElementById('product-select').value) {
        alert('Pilih produk jersey terlebih dahulu!');
        return;
    }
    if (document.getElementById('bulk-tbody').children.length === 0) {
        alert('Tambahkan minimal satu baris data jersey!');
        return;
    }

    // Build hidden inputs
    const hiddenContainer = document.getElementById('rows-hidden-inputs');
    hiddenContainer.innerHTML = '';

    let hasError = false;
    document.querySelectorAll('#bulk-tbody tr').forEach((row, i) => {
        const size = row.querySelector('.row-size').value;
        const qty  = parseInt(row.querySelector('.row-qty').value || 0);

        if (!size) { hasError = true; row.querySelector('.row-size').classList.add('border-red-400'); }
        if (qty < 1) { hasError = true; }

        const fields = {
            [`rows[${i}][custom_name]`]:   row.querySelector('.row-name').value,
            [`rows[${i}][custom_number]`]: row.querySelector('.row-number').value,
            [`rows[${i}][size]`]:          size,
            [`rows[${i}][badge_id]`]:      row.querySelector('.row-badge').value,
            [`rows[${i}][quantity]`]:      qty,
            [`rows[${i}][note]`]:          row.querySelector('.row-note').value,
        };

        Object.entries(fields).forEach(([k, v]) => {
            const inp = document.createElement('input');
            inp.type = 'hidden';
            inp.name = k;
            inp.value = v;
            hiddenContainer.appendChild(inp);
        });
    });

    if (hasError) { alert('Size wajib dipilih untuk semua baris!'); return; }

    const form = document.getElementById('bulk-cart-form');
    if (action === 'checkout') {
        form.action = '{{ route("bulk-order.checkout") }}';
    } else {
        form.action = '{{ route("bulk-order.add-to-cart") }}';
    }
    form.submit();
}

// Init with 3 rows
addRow();
addRow();
addRow();
</script>
@endpush
@endsection
