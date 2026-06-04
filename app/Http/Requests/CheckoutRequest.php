<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'customer_name'  => ['required', 'string', 'max:100'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'customer_email' => ['required', 'email', 'max:100'],
            'address'        => ['required', 'string', 'max:500'],
            'city'           => ['required', 'string', 'max:100'],
            'province'       => ['required', 'string', 'max:100'],
            'postal_code'    => ['required', 'string', 'max:10'],
            'note'           => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', 'in:bank_transfer,qris,cod'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.required'  => 'Nama lengkap wajib diisi.',
            'customer_phone.required' => 'Nomor WhatsApp wajib diisi.',
            'customer_email.required' => 'Email wajib diisi.',
            'customer_email.email'    => 'Format email tidak valid.',
            'address.required'        => 'Alamat lengkap wajib diisi.',
            'city.required'           => 'Kota wajib diisi.',
            'province.required'       => 'Provinsi wajib diisi.',
            'postal_code.required'    => 'Kode pos wajib diisi.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in'       => 'Metode pembayaran tidak valid.',
        ];
    }
}
