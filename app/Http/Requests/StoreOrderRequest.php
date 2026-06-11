<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name'           => ['required', 'string', 'max:255'],
            'customer_phone'          => ['nullable', 'string', 'max:20'],
            'notes'                   => ['nullable', 'string', 'max:1000'],
            'products'                => ['required', 'array', 'min:1'],
            'products.*.id'           => ['required', 'exists:products,id'],
            'products.*.quantity'     => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.required'       => 'Nama pelanggan wajib diisi.',
            'products.required'            => 'Minimal 1 produk harus dipilih.',
            'products.*.id.required'       => 'Produk tidak valid.',
            'products.*.id.exists'         => 'Produk tidak ditemukan di database.',
            'products.*.quantity.required' => 'Jumlah produk wajib diisi.',
            'products.*.quantity.min'      => 'Jumlah minimal 1.',
        ];
    }
}