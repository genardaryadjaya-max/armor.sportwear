<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $productId = $this->route('product');

        return [
            'name'             => ['required', 'string', 'max:150'],
            'slug'             => ['nullable', 'string', 'max:200', "unique:products,slug,{$productId}"],
            'category'         => ['required', 'in:football,futsal,esports,training'],
            'description'      => ['nullable', 'string'],
            'base_price'       => ['required', 'integer', 'min:1000'],
            'custom_price'     => ['required', 'integer', 'min:0'],
            'material'         => ['nullable', 'string', 'max:255'],
            'care_instruction' => ['nullable', 'string'],
            'size_guide'       => ['nullable', 'string'],
            'is_active'        => ['boolean'],
            'images'           => ['nullable', 'array'],
            'images.*'         => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_types'      => ['nullable', 'array'],
            'image_types.*'    => ['in:front,back,detail,model,other'],
            'main_image_index' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
