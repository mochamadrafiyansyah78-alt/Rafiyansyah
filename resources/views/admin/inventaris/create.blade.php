@extends('layouts.admin')

@section('title', 'Tambah Produk')
@section('subtitle', 'Tambah produk baru ke inventaris')

@section('content')

<div class="max-w-2xl mx-auto">

    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.inventaris.index') }}"
           class="p-2.5 rounded-xl hover:bg-gray-100 text-gray-500 transition-colors border border-gray-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h2 class="text-xl font-bold text-gray-800">Tambah Produk Baru</h2>
            <p class="text-sm text-gray-500">Isi detail produk yang ingin ditambahkan</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

        <x-validation-errors />

        <form action="{{ route('admin.inventaris.store') }}" method="POST"
              enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Nama Produk <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                           placeholder="Contoh: Nastar Premium, Dessert Box" required />
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        SKU <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="sku" value="{{ old('sku') }}"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                           placeholder="Contoh: NST-001" required />
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Satuan <span class="text-red-500">*</span>
                    </label>
                    <select name="unit"
                            class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                        <option value="pcs"   {{ old('unit') == 'pcs'   ? 'selected' : '' }}>Pcs</option>
                        <option value="box"   {{ old('unit') == 'box'   ? 'selected' : '' }}>Box</option>
                        <option value="kg"    {{ old('unit') == 'kg'    ? 'selected' : '' }}>Kg</option>
                        <option value="liter" {{ old('unit') == 'liter' ? 'selected' : '' }}>Liter</option>
                        <option value="lusin" {{ old('unit') == 'lusin' ? 'selected' : '' }}>Lusin</option>
                        <option value="porsi" {{ old('unit') == 'porsi' ? 'selected' : '' }}>Porsi</option>
                        <option value="cup"   {{ old('unit') == 'cup'   ? 'selected' : '' }}>Cup</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Harga Jual (Rp) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="price" value="{{ old('price') }}" min="0"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                           placeholder="Contoh: 85000" required />
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Stok Awal <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="stock" value="{{ old('stock', 0) }}" min="0"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                           required />
                </div>

                {{-- Upload Gambar --}}
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Foto Produk</label>
                    <div class="flex items-start gap-4">
                        <div id="previewWrapper"
                             class="w-24 h-24 rounded-2xl border-2 border-dashed border-gray-300
                                    flex items-center justify-center bg-gray-50 overflow-hidden flex-shrink-0">
                            <img id="imagePreview" src="#" alt="Preview"
                                 class="w-full h-full object-cover hidden" />
                            <svg id="imagePlaceholder" class="w-8 h-8 text-gray-300"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <input type="file" name="image" accept="image/*"
                                   class="w-full text-sm text-gray-500 border border-gray-300 rounded-xl
                                          px-3 py-2.5 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg
                                          file:border-0 file:text-xs file:font-semibold
                                          file:bg-emerald-50 file:text-emerald-700
                                          hover:file:bg-emerald-100 cursor-pointer"
                                   onchange="previewImage(event)" />
                            <p class="text-xs text-gray-400 mt-1.5">JPG, PNG, WEBP. Maksimal 2MB</p>
                        </div>
                    </div>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi Produk</label>
                    <textarea name="description" rows="3"
                              class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm
                                     focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                              placeholder="Deskripsi singkat produk (opsional)">{{ old('description') }}</textarea>
                </div>

            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('admin.inventaris.index') }}"
                   class="px-5 py-3 text-sm font-semibold text-gray-700 bg-gray-100
                          hover:bg-gray-200 rounded-xl transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-3 text-sm font-bold text-white bg-emerald-600
                               hover:bg-emerald-700 rounded-xl shadow transition-colors">
                    Simpan Produk
                </button>
            </div>

        </form>
    </div>
</div>

<script>
    function previewImage(event) {
        const file        = event.target.files[0];
        const preview     = document.getElementById('imagePreview');
        const placeholder = document.getElementById('imagePlaceholder');
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        }
    }
</script>

@endsection