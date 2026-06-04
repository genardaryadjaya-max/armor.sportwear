@extends('layouts.app')

@section('title', $product->name)
@section('description', Str::limit($product->description, 160))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-8">
        <a href="{{ route('home') }}" class="hover:text-brand-navy transition-colors">Home</a>
        <span>/</span>
        <a href="{{ route('products.index') }}" class="hover:text-brand-navy transition-colors">Products</a>
        <span>/</span>
        <span class="text-gray-700 font-medium">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

        <!-- ===== LEFT: GALLERY (55%) ===== -->
        <div class="lg:col-span-7">
            <div class="flex gap-4" x-data="jerseyGallery()">
                <!-- Thumbnails Vertikal -->
                <div class="flex flex-col gap-2 w-16 flex-shrink-0">
                    @foreach($product->images as $i => $image)
                    <div @click="setActive({{ $i }})"
                         :class="activeIndex === {{ $i }} ? 'thumb-item active' : 'thumb-item'"
                         class="thumb-item overflow-hidden">
                        <img src="{{ $image->url }}"
                             alt="{{ $image->type_label }}"
                             class="w-full h-full object-cover hover:scale-110 transition-transform duration-200">
                    </div>
                    @endforeach
                </div>

                <!-- Main Image -->
                <div class="flex-1 relative bg-gray-50 rounded-2xl overflow-hidden aspect-square">
                    @foreach($product->images as $i => $image)
                    <div x-show="activeIndex === {{ $i }}" x-transition class="absolute inset-0">
                        <img src="{{ $image->url }}"
                             alt="{{ $image->type_label }}"
                             class="w-full h-full object-contain p-4">
                    </div>
                    @endforeach

                    <!-- Jersey Preview Overlay (back view) -->
                    <div id="jersey-preview-overlay"
                         class="absolute inset-0 pointer-events-none hidden">
                        <div class="relative w-full h-full flex items-center justify-center">
                            <div id="preview-text-container" class="absolute text-center"
                                 style="top: 35%; width: 60%; left: 20%;">
                                <div id="preview-name"
                                     class="font-black text-white uppercase tracking-widest drop-shadow-lg"
                                     style="font-size: clamp(14px, 3vw, 24px); text-shadow: 2px 2px 4px rgba(0,0,0,0.8);">
                                </div>
                                <div id="preview-number"
                                     class="font-black text-white drop-shadow-lg leading-none"
                                     style="font-size: clamp(36px, 8vw, 72px); text-shadow: 3px 3px 6px rgba(0,0,0,0.8);">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Accordion Info (desktop) -->
            <div class="mt-8 hidden lg:block">
                @include('products._accordion', ['product' => $product])
            </div>
        </div>

        <!-- ===== RIGHT: CUSTOMIZER (45%) ===== -->
        <div class="lg:col-span-5">
            <!-- Category Label -->
            <div class="inline-flex items-center gap-1.5 bg-brand-navy/10 text-brand-navy px-3 py-1 rounded-full text-xs font-semibold mb-3">
                {{ $product->category_label }}
            </div>

            <!-- Product Name -->
            <h1 class="text-2xl lg:text-3xl font-black text-gray-900 leading-tight mb-2">{{ $product->name }}</h1>

            <!-- Price -->
            <div class="flex items-center gap-3 mb-6">
                <span id="display-total" class="text-3xl font-black text-brand-navy">{{ $product->formatted_base_price }}</span>
                <span class="text-gray-400 text-sm">/ jersey</span>
            </div>

            <!-- ===== FORM ===== -->
            <form action="{{ route('cart.add') }}" method="POST" id="add-to-cart-form">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" id="selected-badge-id" name="badge_id" value="">

                <!-- Hidden data untuk JS -->
                <input type="hidden" id="base-price" value="{{ $product->base_price }}">
                <input type="hidden" id="custom-price-amount" value="{{ $product->custom_price }}">

                <!-- ===== SIZE SELECTION ===== -->
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-3">
                        <label class="form-label mb-0">Ukuran Jersey <span class="text-red-500">*</span></label>
                        <button type="button" onclick="openSizeGuide()"
                                class="text-brand-navy text-xs font-semibold hover:underline flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 11h.01M12 11h.01M15 11h.01M12 7h.01M15 7h.01M9 17h6"/>
                            </svg>
                            Size Guide
                        </button>
                    </div>
                    <div class="flex gap-2 flex-wrap" id="size-buttons">
                        @foreach($sizes as $size)
                        <button type="button"
                                onclick="selectSize('{{ $size }}')"
                                class="size-btn" data-size="{{ $size }}">
                            {{ $size }}
                        </button>
                        @endforeach
                    </div>
                    <input type="hidden" name="size" id="selected-size" value="">
                    @error('size')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                    <p id="size-error" class="form-error hidden">Pilih ukuran jersey terlebih dahulu.</p>
                </div>

                <!-- ===== CUSTOMISE: NAME & NUMBER ===== -->
                <div class="mb-6">
                    <label class="form-label">Customisasi (Opsional)</label>

                    <!-- Tab: Choose a player / Add your name -->
                    <div class="flex rounded-xl border border-gray-200 mb-4 overflow-hidden" id="custom-tabs">
                        <button type="button" onclick="setCustomTab('player')" id="tab-player"
                                class="flex-1 py-2.5 text-sm font-semibold transition-all duration-200 bg-brand-navy text-white">
                            Tanpa Custom
                        </button>
                        <button type="button" onclick="setCustomTab('name')" id="tab-name"
                                class="flex-1 py-2.5 text-sm font-semibold transition-all duration-200 bg-white text-gray-600 hover:bg-gray-50">
                            Tambah Nama
                        </button>
                    </div>

                    <!-- Custom Name & Number fields -->
                    <div id="custom-fields" class="hidden space-y-3">
                        <div>
                            <label class="form-label text-xs">Nama (maks. 12 karakter, huruf & spasi)</label>
                            <input type="text" name="custom_name" id="custom-name"
                                   maxlength="12" placeholder="Contoh: GENARD"
                                   class="form-input uppercase"
                                   oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g,''); updatePreview()">
                            <p class="text-xs text-gray-400 mt-1"><span id="name-count">0</span>/12 karakter</p>
                        </div>
                        <div>
                            <label class="form-label text-xs">Nomor (1-2 digit angka)</label>
                            <input type="text" name="custom_number" id="custom-number"
                                   maxlength="2" placeholder="Contoh: 10"
                                   class="form-input"
                                   oninput="this.value=this.value.replace(/[^0-9]/g,''); updatePreview()">
                        </div>
                        <div class="bg-brand-navy/5 rounded-lg px-3 py-2 text-xs text-brand-navy flex items-center gap-2">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Custom name & number: +<span id="custom-price-label">{{ number_format($product->custom_price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- ===== ADD A BADGE ===== -->
                @if($badges->isNotEmpty())
                <div class="mb-6">
                    <label class="form-label">Pilih Badge (Opsional)</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach($badges as $badge)
                        <button type="button"
                                onclick="selectBadge({{ $badge->id }}, {{ $badge->price }}, '{{ $badge->name }}')"
                                data-badge-id="{{ $badge->id }}"
                                data-badge-price="{{ $badge->price }}"
                                class="badge-pill">
                            {{ $badge->name }}
                            @if($badge->price > 0)
                                <span class="text-gray-400 ml-1 text-xs">+Rp{{ number_format($badge->price, 0, ',', '.') }}</span>
                            @else
                                <span class="text-gray-400 ml-1 text-xs">Gratis</span>
                            @endif
                        </button>
                        @endforeach
                    </div>
                    <input type="hidden" id="badge-price" value="0">
                </div>
                @endif

                <!-- ===== QUANTITY ===== -->
                <div class="mb-6">
                    <label class="form-label">Jumlah</label>
                    <div class="flex items-center gap-3">
                        <button type="button" onclick="adjustQty(-1)"
                                class="w-10 h-10 rounded-lg border-2 border-gray-200 hover:border-brand-navy hover:text-brand-navy font-bold text-lg transition-all duration-200 flex items-center justify-center">
                            −
                        </button>
                        <input type="number" name="quantity" id="quantity"
                               value="1" min="1" max="100"
                               class="form-input text-center w-20 py-2 font-bold text-lg"
                               oninput="updateSubtotal()">
                        <button type="button" onclick="adjustQty(1)"
                                class="w-10 h-10 rounded-lg border-2 border-gray-200 hover:border-brand-navy hover:text-brand-navy font-bold text-lg transition-all duration-200 flex items-center justify-center">
                            +
                        </button>
                    </div>
                </div>

                <!-- ===== SUBTOTAL ===== -->
                <div class="bg-gray-50 rounded-xl p-4 mb-6">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm text-gray-500">Harga dasar</span>
                        <span class="text-sm font-medium" id="breakdown-base">{{ $product->formatted_base_price }}</span>
                    </div>
                    <div id="breakdown-custom-row" class="flex items-center justify-between mb-2 hidden">
                        <span class="text-sm text-gray-500">Custom nama & nomor</span>
                        <span class="text-sm font-medium text-brand-navy" id="breakdown-custom">+Rp0</span>
                    </div>
                    <div id="breakdown-badge-row" class="flex items-center justify-between mb-2 hidden">
                        <span class="text-sm text-gray-500">Badge</span>
                        <span class="text-sm font-medium text-brand-navy" id="breakdown-badge">+Rp0</span>
                    </div>
                    <div class="border-t border-gray-200 pt-2 mt-2 flex items-center justify-between">
                        <span class="text-sm font-semibold text-gray-700">Subtotal (<span id="qty-display">1</span> pcs)</span>
                        <span class="text-lg font-black text-brand-navy" id="subtotal-display">{{ $product->formatted_base_price }}</span>
                    </div>
                </div>

                <!-- Note -->
                <div class="mb-6">
                    <label class="form-label text-xs text-gray-500">Catatan (opsional)</label>
                    <textarea name="note" rows="2"
                              placeholder="Contoh: warna sablon putih, dll."
                              class="form-input text-sm resize-none"></textarea>
                </div>

                <!-- ===== ADD TO CART BUTTON ===== -->
                <button type="submit" class="btn-primary w-full py-4 text-lg rounded-xl mb-3 justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    ADD TO CART
                </button>

                @error('size')
                <p class="text-red-500 text-sm text-center">{{ $message }}</p>
                @enderror
            </form>

            <!-- Accordion (mobile) -->
            <div class="mt-8 lg:hidden">
                @include('products._accordion', ['product' => $product])
            </div>
        </div>
    </div>
</div>

<!-- ===== SIZE GUIDE MODAL ===== -->
<div id="size-guide-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm"
     onclick="if(event.target===this) closeSizeGuide()">
    <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4 shadow-2xl">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-gray-900">Size Guide</h3>
            <button onclick="closeSizeGuide()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="text-sm text-gray-700 whitespace-pre-line leading-relaxed bg-gray-50 rounded-xl p-4 font-mono">
            {{ $product->size_guide ?: "S  : Lingkar dada 88-96cm\nM  : Lingkar dada 96-104cm\nL  : Lingkar dada 104-112cm\nXL : Lingkar dada 112-120cm\nXXL: Lingkar dada 120-128cm\n3XL: Lingkar dada 128-136cm" }}
        </div>
        <p class="text-xs text-gray-400 mt-3">* Ukuran dapat sedikit berbeda (±2cm). Kami menyarankan pesan satu ukuran lebih besar jika ragu.</p>
    </div>
</div>

@endsection

@push('scripts')
<script>
// ===== GALLERY =====
function jerseyGallery() {
    return {
        activeIndex: 0,
        setActive(i) {
            this.activeIndex = i;
            // Jika ini gambar back dan custom mode aktif, tampilkan overlay
            updateOverlayVisibility(i);
        }
    };
}

// ===== DATA HARGA =====
const BASE_PRICE    = parseInt(document.getElementById('base-price').value);
const CUSTOM_PRICE  = parseInt(document.getElementById('custom-price-amount').value);
let currentCustomPrice = 0;
let currentBadgePrice  = 0;
let selectedBadgeId    = null;
let customTabActive    = false;
let activeImageIndex   = 0;

// Indeks gambar back (asumsikan index 1)
const backImageIndex = 1;

// ===== SIZE SELECTION =====
function selectSize(size) {
    document.getElementById('selected-size').value = size;
    document.getElementById('size-error').classList.add('hidden');
    document.querySelectorAll('#size-buttons .size-btn').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.size === size);
    });
}

// ===== CUSTOM TAB =====
function setCustomTab(tab) {
    customTabActive = tab === 'name';
    const fields = document.getElementById('custom-fields');
    const tabPlayer = document.getElementById('tab-player');
    const tabName   = document.getElementById('tab-name');

    if (customTabActive) {
        fields.classList.remove('hidden');
        tabPlayer.classList.remove('bg-brand-navy', 'text-white');
        tabPlayer.classList.add('bg-white', 'text-gray-600');
        tabName.classList.remove('bg-white', 'text-gray-600');
        tabName.classList.add('bg-brand-navy', 'text-white');

        // Switch to back image view for preview
        switchToBackImage();
        document.getElementById('jersey-preview-overlay').classList.remove('hidden');
    } else {
        fields.classList.add('hidden');
        tabPlayer.classList.add('bg-brand-navy', 'text-white');
        tabPlayer.classList.remove('bg-white', 'text-gray-600');
        tabName.classList.add('bg-white', 'text-gray-600');
        tabName.classList.remove('bg-brand-navy', 'text-white');

        // Clear custom fields
        document.getElementById('custom-name').value = '';
        document.getElementById('custom-number').value = '';
        document.getElementById('preview-name').textContent = '';
        document.getElementById('preview-number').textContent = '';
        document.getElementById('jersey-preview-overlay').classList.add('hidden');

        currentCustomPrice = 0;
        updateSubtotal();
    }
}

function switchToBackImage() {
    // Trigger click on back thumbnail (index 1 = back)
    const thumbs = document.querySelectorAll('.thumb-item');
    if (thumbs[backImageIndex]) {
        thumbs[backImageIndex].click();
    }
}

// ===== PREVIEW =====
function updatePreview() {
    const name   = document.getElementById('custom-name').value.toUpperCase();
    const number = document.getElementById('custom-number').value;

    document.getElementById('preview-name').textContent   = name;
    document.getElementById('preview-number').textContent = number;

    // Update char count
    document.getElementById('name-count').textContent = name.length;

    // Calculate custom price
    currentCustomPrice = (name.trim() || number.trim()) ? CUSTOM_PRICE : 0;

    // Show/hide breakdown row
    const customRow = document.getElementById('breakdown-custom-row');
    if (currentCustomPrice > 0) {
        customRow.classList.remove('hidden');
        document.getElementById('breakdown-custom').textContent = '+Rp' + formatNumber(currentCustomPrice);
    } else {
        customRow.classList.add('hidden');
    }

    updateSubtotal();
}

function updateOverlayVisibility(index) {
    activeImageIndex = index;
    const overlay = document.getElementById('jersey-preview-overlay');
    if (customTabActive && index === backImageIndex) {
        overlay.classList.remove('hidden');
    } else {
        overlay.classList.add('hidden');
    }
}

// ===== BADGE SELECTION =====
function selectBadge(badgeId, badgePrice, badgeName) {
    // Toggle selection
    if (selectedBadgeId === badgeId) {
        selectedBadgeId = null;
        currentBadgePrice = 0;
        document.getElementById('selected-badge-id').value = '';
    } else {
        selectedBadgeId = badgeId;
        currentBadgePrice = badgePrice;
        document.getElementById('selected-badge-id').value = badgeId;
    }
    document.getElementById('badge-price').value = currentBadgePrice;

    // Update pill styles
    document.querySelectorAll('.badge-pill').forEach(btn => {
        const isSelected = parseInt(btn.dataset.badgeId) === selectedBadgeId;
        btn.classList.toggle('active', isSelected);
    });

    // Update badge breakdown
    const badgeRow = document.getElementById('breakdown-badge-row');
    if (currentBadgePrice > 0) {
        badgeRow.classList.remove('hidden');
        document.getElementById('breakdown-badge').textContent = '+Rp' + formatNumber(currentBadgePrice);
    } else {
        badgeRow.classList.add('hidden');
    }

    updateSubtotal();
}

// ===== QUANTITY =====
function adjustQty(delta) {
    const input = document.getElementById('quantity');
    const newVal = Math.max(1, Math.min(100, parseInt(input.value || 1) + delta));
    input.value = newVal;
    updateSubtotal();
}

// ===== SUBTOTAL CALCULATOR =====
function updateSubtotal() {
    const qty      = parseInt(document.getElementById('quantity').value || 1);
    const subtotal = (BASE_PRICE + currentCustomPrice + currentBadgePrice) * qty;

    document.getElementById('subtotal-display').textContent = 'Rp ' + formatNumber(subtotal);
    document.getElementById('display-total').textContent     = 'Rp ' + formatNumber(subtotal);
    document.getElementById('qty-display').textContent       = qty;
}

// ===== UTILITIES =====
function formatNumber(n) {
    return n.toLocaleString('id-ID');
}

// ===== SIZE GUIDE MODAL =====
function openSizeGuide() {
    document.getElementById('size-guide-modal').classList.remove('hidden');
    document.getElementById('size-guide-modal').classList.add('flex');
}
function closeSizeGuide() {
    document.getElementById('size-guide-modal').classList.add('hidden');
    document.getElementById('size-guide-modal').classList.remove('flex');
}

// ===== FORM VALIDATION =====
document.getElementById('add-to-cart-form').addEventListener('submit', function(e) {
    if (!document.getElementById('selected-size').value) {
        e.preventDefault();
        document.getElementById('size-error').classList.remove('hidden');
        document.getElementById('size-buttons').scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
});

// Init
updateSubtotal();
</script>
@endpush
