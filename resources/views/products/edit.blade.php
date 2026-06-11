@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')

<div class="max-w-2xl mx-auto">

    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('products.index') }}"
           class="p-2 rounded-lg hover:bg-gray-100 text-gray-500 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h2 class="text-xl font-bold text-gray-800">Edit Produk</h2>
            <p class="text-sm text-gray-500">{{ $product->name }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">

        <x-validation-errors />

        <form action="{{ route('products.update', $product) }}" method="POST"
              enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                           required />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">SKU <span class="text-red-500">*</span></label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                           required />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Satuan <span class="text-red-500">*</span></label>
                    <select name="unit"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="pcs"   {{ old('unit', $product->unit) == 'pcs'   ? 'selected' : '' }}>Pcs</option>
                        <option value="kg"    {{ old('unit', $product->unit) == 'kg'    ? 'selected' : '' }}>Kg</option>
                        <option value="liter" {{ old('unit', $product->unit) == 'liter' ? 'selected' : '' }}>Liter</option>
                        <option value="box"   {{ old('unit', $product->unit) == 'box'   ? 'selected' : '' }}>Box</option>
                        <option value="lusin" {{ old('unit', $product->unit) == 'lusin' ? 'selected' : '' }}>Lusin</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" min="0"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                           required />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stok <span class="text-red-500">*</span></label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                           required />
                </div>

                {{-- Upload Gambar --}}
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Foto Produk</label>
                    <div class="flex items-start gap-4">
                        <div class="w-24 h-24 rounded-xl border-2 border-dashed border-gray-300
                                    flex items-center justify-center bg-gray-50 overflow-hidden flex-shrink-0">
                            @if($product->image)
                                <img id="imagePreview"
                                     src="{{ Storage::url($product->image) }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-full object-cover" />
                            @else
                                <img id="imagePreview" src="#" alt="Preview"
                                     class="w-full h-full object-cover hidden" />
                                <svg id="imagePlaceholder" class="w-8 h-8 text-gray-300"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            @endif
                        </div>
                        <div class="flex-1">
                            <input type="file" name="image" id="imageInput" accept="image/*"
                                   class="w-full text-sm text-gray-500 border border-gray-300 rounded-lg
                                          px-3 py-2 file:mr-3 file:py-1.5 file:px-3 file:rounded-md
                                          file:border-0 file:text-xs file:font-medium
                                          file:bg-indigo-50 file:text-indigo-700
                                          hover:file:bg-indigo-100 cursor-pointer"
                                   onchange="previewImage(event)" />
                            <p class="text-xs text-gray-400 mt-1.5">
                                Biarkan kosong jika tidak ingin mengganti foto. Format: JPG, PNG, WEBP. Maks: 2MB
                            </p>
                        </div>
                    </div>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="description" rows="3"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                                     focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">{{ old('description', $product->description) }}</textarea>
                </div>

            </div>

            <div class="flex items-center justify-end gap-3 pt-2 border-t border-gray-100">
                <a href="{{ route('products.index') }}"
                   class="px-4 py-2.5 text-sm font-medium text-gray-700 bg-gray-100
                          hover:bg-gray-200 rounded-lg transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2.5 text-sm font-medium text-white bg-indigo-600
                               hover:bg-indigo-700 rounded-lg shadow transition-colors">
                    Update Produk
                </button>
            </div>

        </form>
    </div>
</div>

<script>
    function previewImage(event) {
        const file    = event.target.files[0];
        const preview = document.getElementById('imagePreview');
        const placeholder = document.getElementById('imagePlaceholder');
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
            if (placeholder) placeholder.classList.add('hidden');
        }
    }
</script>

@endsection