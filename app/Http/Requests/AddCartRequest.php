<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddCartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // siapa pun bisa tambah ke cart
    }

    public function rules(): array
    {
        return [
            'product_id'    => ['required', 'exists:products,id'],
            'size'          => ['required', 'in:S,M,L,XL,XXL,3XL'],
            'quantity'      => ['required', 'integer', 'min:1', 'max:100'],
            'badge_id'      => ['nullable', 'exists:badges,id'],
            'custom_name'   => ['nullable', 'string', 'max:12', 'regex:/^[a-zA-Z\s]*$/'],
            'custom_number' => ['nullable', 'digits_between:1,2'],
            'note'          => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.required'    => 'Produk harus dipilih.',
            'size.required'          => 'Ukuran jersey wajib dipilih.',
            'size.in'                => 'Ukuran tidak valid. Pilih S, M, L, XL, XXL, atau 3XL.',
            'quantity.min'           => 'Jumlah minimal 1.',
            'quantity.max'           => 'Jumlah maksimal 100 per transaksi.',
            'badge_id.exists'        => 'Badge tidak ditemukan.',
            'custom_name.max'        => 'Nama custom maksimal 12 karakter.',
            'custom_name.regex'      => 'Nama custom hanya boleh huruf dan spasi.',
            'custom_number.digits_between' => 'Nomor custom hanya angka 1-2 digit.',
        ];
    }
}
