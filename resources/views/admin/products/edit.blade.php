@extends('layouts.admin')
@section('title', 'Edit Produk')
@section('breadcrumb', 'Products → Edit')

@section('content')
<div class="max-w-4xl">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-bold text-gray-900">Edit Produk: {{ $product->name }}</h1>
        <a href="{{ route('admin.products.index') }}" class="btn-outline btn-sm">← Kembali</a>
    </div>

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        <!-- Basic Info -->
        <div class="bg-white rounded-2xl shadow-card p-6">
            <h2 class="font-bold text-gray-900 mb-5">Informasi Produk</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="form-label">Nama Produk <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}"
                           class="form-input @error('name') border-red-400 @enderror" required>
                    @error('name')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" value="{{ old('slug', $product->slug) }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Kategori <span class="text-red-500">*</span></label>
                    <select name="category" class="form-select" required>
                        @foreach($categories as $key => $label)
                        <option value="{{ $key }}" {{ old('category', $product->category) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Harga Dasar (Rp)</label>
                    <input type="number" name="base_price" value="{{ old('base_price', $product->base_price) }}" min="1000" class="form-input" required>
                </div>
                <div>
                    <label class="form-label">Harga Custom (Rp)</label>
                    <input type="number" name="custom_price" value="{{ old('custom_price', $product->custom_price) }}" min="0" class="form-input">
                </div>
                <div>
                    <label class="form-label">Bahan/Material</label>
                    <input type="text" name="material" value="{{ old('material', $product->material) }}" class="form-input">
                </div>
                <div class="flex items-center gap-3">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                           class="w-4 h-4 accent-brand-navy"
                           {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                    <label for="is_active" class="form-label mb-0">Produk Aktif</label>
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" rows="4" class="form-input resize-none">{{ old('description', $product->description) }}</textarea>
                </div>
                <div>
                    <label class="form-label">Cara Perawatan</label>
                    <textarea name="care_instruction" rows="4" class="form-input resize-none text-sm">{{ old('care_instruction', $product->care_instruction) }}</textarea>
                </div>
                <div>
                    <label class="form-label">Panduan Ukuran</label>
                    <textarea name="size_guide" rows="4" class="form-input resize-none text-sm font-mono">{{ old('size_guide', $product->size_guide) }}</textarea>
                </div>
            </div>
        </div>

        <!-- Existing Images -->
        @if($product->images->isNotEmpty())
        <div class="bg-white rounded-2xl shadow-card p-6">
            <h2 class="font-bold text-gray-900 mb-4">Gambar Saat Ini</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach($product->images as $image)
                <div class="relative group">
                    <img src="{{ $image->url }}" class="w-full h-32 object-cover rounded-xl border border-gray-200">
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 rounded-xl transition-colors"></div>
                    <div class="absolute bottom-2 left-2 right-2 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                        <label class="flex items-center gap-1 bg-brand-yellow text-navy-900 text-xs font-bold px-2 py-1 rounded cursor-pointer flex-1 justify-center">
                            <input type="radio" name="set_main_image" value="{{ $image->id }}" class="hidden"
                                   onchange="this.form.submit()">
                            {{ $image->is_main ? '★ Utama' : 'Set Utama' }}
                        </label>
                    </div>
                    <form action="{{ route('admin.product-images.destroy', $image) }}" method="POST"
                          class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity"
                          onsubmit="return confirm('Hapus gambar ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-7 h-7 bg-red-500 hover:bg-red-600 text-white rounded-full flex items-center justify-center">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </form>
                    @if($image->is_main)
                        <div class="absolute top-2 left-2 bg-brand-yellow text-navy-900 text-xs font-bold px-2 py-0.5 rounded">UTAMA</div>
                    @endif
                    <p class="text-xs text-gray-400 text-center mt-1">{{ ucfirst($image->image_type) }}</p>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Add New Images -->
        <div class="bg-white rounded-2xl shadow-card p-6">
            <h2 class="font-bold text-gray-900 mb-4">Tambah Gambar Baru</h2>
            <div id="new-image-inputs"></div>
            <button type="button" onclick="addNewImageRow()"
                    class="btn-outline btn-sm text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Gambar
            </button>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn-primary px-8">Simpan Perubahan</button>
            <a href="{{ route('admin.products.index') }}" class="btn-outline px-8">Batal</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
let imgIdx = 0;
const imageTypes = @json($imageTypes);

function addNewImageRow() {
    const container = document.getElementById('new-image-inputs');
    const div = document.createElement('div');
    div.className = 'grid grid-cols-3 gap-3 mb-3 p-3 bg-gray-50 rounded-xl';
    div.innerHTML = `
        <div>
            <label class="form-label text-xs">Gambar</label>
            <input type="file" name="images[]" accept="image/*" class="form-input py-1.5 text-xs">
        </div>
        <div>
            <label class="form-label text-xs">Tipe</label>
            <select name="image_types[]" class="form-select text-sm py-2">
                ${imageTypes.map(t => `<option value="${t}">${t.charAt(0).toUpperCase()+t.slice(1)}</option>`).join('')}
            </select>
        </div>
        <div class="flex items-center pt-6">
            <button type="button" onclick="this.closest('div.grid').remove()"
                    class="text-red-400 hover:text-red-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>
        </div>
    `;
    container.appendChild(div);
    imgIdx++;
}
</script>
@endpush
@endsection
