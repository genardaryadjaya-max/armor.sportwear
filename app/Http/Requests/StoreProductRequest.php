<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'name'             => ['required', 'string', 'max:150'],
            'slug'             => ['nullable', 'string', 'max:200', 'unique:products,slug'],
            'category'         => ['required', 'in:football,futsal,esports,training'],
            'description'      => ['nullable', 'string'],
            'base_price'       => ['required', 'integer', 'min:1000'],
            'custom_price'     => ['required', 'integer', 'min:0'],
            'material'         => ['nullable', 'string', 'max:255'],
            'care_instruction' => ['nullable', 'string'],
            'size_guide'       => ['nullable', 'string'],
            'is_active'        => ['boolean'],
            // Upload gambar
            'images'           => ['nullable', 'array'],
            'images.*'         => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_types'      => ['nullable', 'array'],
            'image_types.*'    => ['in:front,back,detail,model,other'],
            'main_image_index' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'       => 'Nama produk wajib diisi.',
            'category.required'   => 'Kategori wajib dipilih.',
            'category.in'         => 'Kategori tidak valid.',
            'base_price.required' => 'Harga dasar wajib diisi.',
            'base_price.min'      => 'Harga dasar minimal Rp1.000.',
            'images.*.image'      => 'File harus berupa gambar.',
            'images.*.mimes'      => 'Format gambar harus JPG, JPEG, PNG, atau WebP.',
            'images.*.max'        => 'Ukuran gambar maksimal 2MB.',
        ];
    }
}
