<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:255'],
            'sku'         => ['required', 'string', 'max:100', 'unique:products,sku'],
            'price'       => ['required', 'integer', 'min:0'],
            'stock'       => ['required', 'integer', 'min:0'],
            'unit'        => ['required', 'string', 'in:pcs,box,kg,liter,lusin,porsi,cup'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'   => 'Nama produk wajib diisi.',
            'sku.required'    => 'SKU wajib diisi.',
            'sku.unique'      => 'SKU sudah digunakan produk lain.',
            'price.required'  => 'Harga jual wajib diisi.',
            'price.min'       => 'Harga tidak boleh negatif.',
            'stock.required'  => 'Stok awal wajib diisi.',
            'unit.required'   => 'Satuan wajib dipilih.',
            'unit.in'         => 'Satuan tidak valid.',
            'image.image'     => 'File harus berupa gambar.',
            'image.max'       => 'Ukuran gambar maksimal 2MB.',
        ];
    }
}