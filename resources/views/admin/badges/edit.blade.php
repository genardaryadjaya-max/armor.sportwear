@extends('layouts.admin')
@section('title', 'Edit Lencana')
@section('breadcrumb', 'Badges → Edit')

@section('content')
<div class="max-w-2xl">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-bold text-gray-900">Edit Lencana: {{ $badge->name }}</h1>
        <a href="{{ route('admin.badges.index') }}" class="btn-outline btn-sm">← Kembali</a>
    </div>

    <form action="{{ route('admin.badges.update', $badge) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-2xl shadow-card p-6 space-y-4">
            <div>
                <label class="form-label">Nama Lencana <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $badge->name) }}"
                       class="form-input @error('name') border-red-400 @enderror" required
                       placeholder="Contoh: League Badge, Sponsor Badge">
                @error('name')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">Harga Tambahan (Rp) <span class="text-red-500">*</span></label>
                <input type="number" name="price" value="{{ old('price', $badge->price) }}"
                       min="0" class="form-input @error('price') border-red-400 @enderror" required
                       placeholder="Contoh: 10000">
                @error('price')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">Gambar Lencana</label>
                @if($badge->image_url)
                    <div class="flex items-center gap-4 mb-3 p-3 bg-gray-50 rounded-xl border border-gray-100 max-w-sm">
                        <div class="w-16 h-16 bg-white rounded-lg overflow-hidden flex-shrink-0 flex items-center justify-center border border-gray-200">
                            <img src="{{ $badge->image_url }}" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-gray-700">Gambar Saat Ini</p>
                            <p class="text-[10px] text-gray-400 truncate max-w-[200px]">{{ basename($badge->image_path) }}</p>
                        </div>
                    </div>
                @endif

                <input type="file" name="image" accept="image/*"
                       class="form-input @error('image') border-red-400 @enderror">
                <p class="text-xs text-gray-400 mt-1">Format: JPG, JPEG, PNG, WEBP. Maks: 1MB. (Biarkan kosong jika tidak ingin mengubah gambar)</p>
                @error('image')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-3 pt-2">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                       class="w-4 h-4 accent-brand-navy rounded text-brand-navy"
                       {{ old('is_active', $badge->is_active) ? 'checked' : '' }}>
                <label for="is_active" class="form-label mb-0 select-none">Lencana Aktif (dapat dipilih di detail produk)</label>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn-primary px-8">Simpan Perubahan</button>
            <a href="{{ route('admin.badges.index') }}" class="btn-outline px-8">Batal</a>
        </div>
    </form>
</div>
@endsection
