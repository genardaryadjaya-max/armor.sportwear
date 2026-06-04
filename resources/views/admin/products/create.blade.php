@extends('layouts.admin')
@section('title', 'Tambah Produk')
@section('breadcrumb', 'Products → Tambah')

@section('content')
<div class="max-w-4xl">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-bold text-gray-900">Tambah Produk Baru</h1>
        <a href="{{ route('admin.products.index') }}" class="btn-outline btn-sm">← Kembali</a>
    </div>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Basic Info -->
        <div class="bg-white rounded-2xl shadow-card p-6">
            <h2 class="font-bold text-gray-900 mb-5">Informasi Produk</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="form-label">Nama Produk <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="form-input @error('name') border-red-400 @enderror" required>
                    @error('name')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label">Slug (auto-generate jika kosong)</label>
                    <input type="text" name="slug" value="{{ old('slug') }}" class="form-input" placeholder="contoh-slug-produk">
                </div>
                <div>
                    <label class="form-label">Kategori <span class="text-red-500">*</span></label>
                    <select name="category" class="form-select @error('category') border-red-400 @enderror" required>
                        @foreach($categories as $key => $label)
                        <option value="{{ $key }}" {{ old('category') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('category')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label">Harga Dasar (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="base_price" value="{{ old('base_price', 120000) }}"
                           min="1000" class="form-input @error('base_price') border-red-400 @enderror" required>
                    @error('base_price')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label">Harga Custom Nama/Nomor (Rp)</label>
                    <input type="number" name="custom_price" value="{{ old('custom_price', 15000) }}"
                           min="0" class="form-input">
                </div>
                <div>
                    <label class="form-label">Bahan/Material</label>
                    <input type="text" name="material" value="{{ old('material') }}"
                           placeholder="Contoh: 100% Polyester Premium" class="form-input">
                </div>
                <div class="flex items-center gap-3">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                           class="w-4 h-4 accent-brand-navy"
                           {{ old('is_active', true) ? 'checked' : '' }}>
                    <label for="is_active" class="form-label mb-0">Produk Aktif (tampil di website)</label>
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label">Deskripsi Produk</label>
                    <textarea name="description" rows="4" class="form-input resize-none"
                              placeholder="Deskripsi detail jersey...">{{ old('description') }}</textarea>
                </div>
                <div>
                    <label class="form-label">Cara Perawatan</label>
                    <textarea name="care_instruction" rows="4" class="form-input resize-none text-sm"
                              placeholder="Cuci dengan air dingin...">{{ old('care_instruction') }}</textarea>
                </div>
                <div>
                    <label class="form-label">Panduan Ukuran</label>
                    <textarea name="size_guide" rows="4" class="form-input resize-none text-sm font-mono"
                              placeholder="S  : Lingkar dada 88-96cm&#10;M  : Lingkar dada 96-104cm">{{ old('size_guide') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Images -->
        <div class="bg-white rounded-2xl shadow-card p-6">
            <h2 class="font-bold text-gray-900 mb-2">Gambar Produk</h2>
            <p class="text-sm text-gray-500 mb-4">Upload beberapa gambar. Pilih tipe untuk setiap gambar.</p>

            <div id="image-inputs">
                <div class="image-row grid grid-cols-3 gap-3 mb-3 p-3 bg-gray-50 rounded-xl">
                    <div>
                        <label class="form-label text-xs">Gambar</label>
                        <input type="file" name="images[]" accept="image/*" class="form-input py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="form-label text-xs">Tipe</label>
                        <select name="image_types[]" class="form-select text-sm py-2">
                            @foreach($imageTypes as $type)
                            <option value="{{ $type }}">{{ ucfirst($type) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-center gap-2 pt-6">
                        <input type="radio" name="main_image_index" value="0" checked class="accent-brand-yellow">
                        <label class="text-xs font-medium text-gray-600">Gambar Utama</label>
                    </div>
                </div>
            </div>

            <button type="button" onclick="addImageRow()"
                    class="btn-outline btn-sm text-sm mt-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Gambar
            </button>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn-primary px-8">Simpan Produk</button>
            <a href="{{ route('admin.products.index') }}" class="btn-outline px-8">Batal</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
let imgIdx = 1;
const imageTypes = @json($imageTypes);

function addImageRow() {
    const container = document.getElementById('image-inputs');
    const div = document.createElement('div');
    div.className = 'image-row grid grid-cols-3 gap-3 mb-3 p-3 bg-gray-50 rounded-xl';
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
        <div class="flex items-center gap-2 pt-6">
            <input type="radio" name="main_image_index" value="${imgIdx}" class="accent-brand-yellow">
            <label class="text-xs font-medium text-gray-600">Gambar Utama</label>
            <button type="button" onclick="this.closest('.image-row').remove()"
                    class="ml-auto text-red-400 hover:text-red-600">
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
