<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BulkOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id'     => ['required', 'exists:products,id'],
            'rows'           => ['required', 'array', 'min:1'],
            'rows.*.size'    => ['required', 'in:S,M,L,XL,XXL,3XL'],
            'rows.*.quantity'=> ['required', 'integer', 'min:1'],
            'rows.*.custom_name'   => ['nullable', 'string', 'max:12', 'regex:/^[a-zA-Z\s]*$/'],
            'rows.*.custom_number' => ['nullable', 'digits_between:1,2'],
            'rows.*.badge_id'      => ['nullable', 'exists:badges,id'],
            'rows.*.note'          => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.required'          => 'Produk jersey harus dipilih.',
            'rows.required'                => 'Minimal satu baris data wajib diisi.',
            'rows.*.size.required'         => 'Ukuran wajib dipilih di setiap baris.',
            'rows.*.size.in'               => 'Ukuran tidak valid (S/M/L/XL/XXL/3XL).',
            'rows.*.quantity.required'     => 'Jumlah wajib diisi.',
            'rows.*.quantity.min'          => 'Jumlah minimal 1.',
            'rows.*.custom_name.max'       => 'Nama maksimal 12 karakter.',
            'rows.*.custom_name.regex'     => 'Nama hanya boleh huruf dan spasi.',
            'rows.*.custom_number.digits_between' => 'Nomor hanya 1-2 digit angka.',
        ];
    }
}
