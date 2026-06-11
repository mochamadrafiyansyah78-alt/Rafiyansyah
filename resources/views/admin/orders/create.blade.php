@extends('layouts.admin')

@section('title', 'Buat Pesanan')
@section('subtitle', 'Tambah pesanan baru dari admin')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.pesanan.index') }}"
           class="p-2.5 rounded-xl hover:bg-gray-100 text-gray-500 transition-colors border border-gray-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h2 class="text-xl font-bold text-gray-800">Buat Pesanan Baru</h2>
            <p class="text-sm text-gray-500">Isi data pelanggan dan pilih produk</p>
        </div>
    </div>

    <x-validation-errors />

    <form action="{{ route('admin.pesanan.store') }}" method="POST" class="space-y-5">
        @csrf

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-bold text-gray-700 mb-4 text-sm uppercase tracking-wide">Data Pelanggan</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Pelanggan <span class="text-red-500">*</span></label>
                    <input type="text" name="customer_name" value="{{ old('customer_name') }}"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                           placeholder="Nama lengkap pelanggan" required />
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">No. WhatsApp</label>
                    <input type="text" name="customer_phone" value="{{ old('customer_phone') }}"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                           placeholder="08xxxxxxxxxx" />
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Catatan</label>
                    <input type="text" name="notes" value="{{ old('notes') }}"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                           placeholder="Catatan tambahan (opsional)" />
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-gray-700 text-sm uppercase tracking-wide">Produk Dipesan</h3>
                <button type="button" onclick="addProductRow()"
                        class="inline-flex items-center gap-1 text-xs bg-emerald-50 hover:bg-emerald-100
                               text-emerald-700 font-bold px-3 py-1.5 rounded-lg transition-colors">
                    + Tambah Produk
                </button>
            </div>

            <div id="productRows" class="space-y-3">
                <div class="product-row flex items-center gap-3">
                    <div class="flex-1">
                        <select name="products[0][id]"
                                class="product-select w-full border border-gray-300 rounded-xl px-4 py-3
                                       text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
                                onchange="calculateTotal()" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                        data-price="{{ $product->price }}"
                                        data-stock="{{ $product->stock }}"
                                        data-unit="{{ $product->unit }}">
                                    {{ $product->name }} — Rp {{ number_format($product->price, 0, ',', '.') }} (Stok: {{ $product->stock }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="w-24">
                        <input type="number" name="products[0][quantity]" min="1" value="1"
                               class="w-full border border-gray-300 rounded-xl px-3 py-3 text-sm text-center
                                      focus:outline-none focus:ring-2 focus:ring-emerald-500"
                               onchange="calculateTotal()" required />
                    </div>
                    <div class="w-36 text-sm font-bold text-emerald-700 subtotal-display">Rp 0</div>
                    <button type="button" onclick="removeRow(this)"
                            class="p-2.5 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-gray-100 flex justify-end">
                <div class="text-right">
                    <p class="text-sm text-gray-500">Total Pesanan</p>
                    <p class="text-3xl font-black text-emerald-600" id="grandTotal">Rp 0</p>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.pesanan.index') }}"
               class="px-5 py-3 text-sm font-semibold text-gray-700 bg-white
                      hover:bg-gray-50 rounded-xl transition-colors border border-gray-200">
                Batal
            </a>
            <button type="submit"
                    class="px-6 py-3 text-sm font-bold text-white bg-emerald-600
                           hover:bg-emerald-700 rounded-xl shadow transition-colors">
                Buat Pesanan
            </button>
        </div>
    </form>
</div>

<script>
    let rowIndex = 1;
    const productOptionsHtml = `
        <option value="">-- Pilih Produk --</option>
        @foreach($products as $product)
            <option value="{{ $product->id }}"
                    data-price="{{ $product->price }}"
                    data-stock="{{ $product->stock }}"
                    data-unit="{{ $product->unit }}">
                {{ $product->name }} — Rp {{ number_format($product->price, 0, ',', '.') }} (Stok: {{ $product->stock }})
            </option>
        @endforeach
    `;

    function addProductRow() {
        const container = document.getElementById('productRows');
        const div = document.createElement('div');
        div.className = 'product-row flex items-center gap-3';
        div.innerHTML = `
            <div class="flex-1">
                <select name="products[${rowIndex}][id]"
                        class="product-select w-full border border-gray-300 rounded-xl px-4 py-3
                               text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
                        onchange="calculateTotal()" required>
                    ${productOptionsHtml}
                </select>
            </div>
            <div class="w-24">
                <input type="number" name="products[${rowIndex}][quantity]" min="1" value="1"
                       class="w-full border border-gray-300 rounded-xl px-3 py-3 text-sm text-center
                              focus:outline-none focus:ring-2 focus:ring-emerald-500"
                       onchange="calculateTotal()" required />
            </div>
            <div class="w-36 text-sm font-bold text-emerald-700 subtotal-display">Rp 0</div>
            <button type="button" onclick="removeRow(this)"
                    class="p-2.5 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>
        `;
        container.appendChild(div);
        rowIndex++;
    }

    function removeRow(btn) {
        const rows = document.querySelectorAll('.product-row');
        if (rows.length <= 1) return;
        btn.closest('.product-row').remove();
        calculateTotal();
    }

    function calculateTotal() {
        let grand = 0;
        document.querySelectorAll('.product-row').forEach(row => {
            const select  = row.querySelector('select');
            const qty     = row.querySelector('input[type="number"]');
            const display = row.querySelector('.subtotal-display');
            const option  = select.options[select.selectedIndex];
            if (option && option.dataset.price) {
                const subtotal = parseInt(option.dataset.price) * parseInt(qty.value || 1);
                grand += subtotal;
                display.textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
            } else {
                display.textContent = 'Rp 0';
            }
        });
        document.getElementById('grandTotal').textContent = 'Rp ' + grand.toLocaleString('id-ID');
    }
</script>

@endsection