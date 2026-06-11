<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:255'],
            'sku'         => ['required', 'string', 'max:100',
                               Rule::unique('products', 'sku')->ignore($this->route('inventari'))],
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
            'stock.required'  => 'Stok wajib diisi.',
            'unit.in'         => 'Satuan tidak valid.',
            'image.image'     => 'File harus berupa gambar.',
            'image.max'       => 'Ukuran gambar maksimal 2MB.',
        ];
    }
}