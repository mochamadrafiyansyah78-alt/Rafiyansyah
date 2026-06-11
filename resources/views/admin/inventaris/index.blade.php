@extends('layouts.admin')

@section('title', 'Inventaris Produk')
@section('subtitle', 'Kelola stok dan data produk toko kamu')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div class="flex items-center gap-2">
        {{-- Info Stok --}}
        <div class="bg-emerald-50 border border-emerald-100 rounded-xl px-4 py-2.5 flex items-center gap-2">
            <div class="w-2 h-2 bg-emerald-500 rounded-full"></div>
            <span class="text-emerald-700 text-xs font-semibold">
                {{ $products->total() }} Total Produk
            </span>
        </div>
    </div>
    <a href="{{ route('admin.inventaris.create') }}"
       class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white
              text-sm font-bold px-5 py-2.5 rounded-xl shadow-sm transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        + Tambah Produk Baru
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Foto</th>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Nama Produk</th>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">SKU</th>
                    <th class="text-right px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Harga Modal</th>
                    <th class="text-right px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Harga Jual</th>
                    <th class="text-center px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Sisa Stok</th>
                    <th class="text-center px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($products as $product)
                    <tr class="hover:bg-gray-50/70 transition-colors">

                        {{-- Foto --}}
                        <td class="px-6 py-4">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     alt="{{ $product->name }}"
                                     class="w-12 h-12 object-cover rounded-xl border border-gray-200 shadow-sm" />
                            @else
                                <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-100
                                            flex items-center justify-center">
                                    <svg class="w-6 h-6 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                </div>
                            @endif
                        </td>

                        {{-- Nama Produk --}}
                        <td class="px-6 py-4">
                            <p class="font-bold text-gray-800">{{ $product->name }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ Str::limit($product->description, 35) }}</p>
                            <p class="text-xs text-gray-400">Satuan: {{ $product->unit }}</p>
                        </td>

                        {{-- SKU --}}
                        <td class="px-6 py-4">
                            <span class="font-mono text-xs bg-gray-100 text-gray-600
                                         px-2.5 py-1 rounded-lg border border-gray-200">
                                {{ $product->sku }}
                            </span>
                        </td>

                        {{-- Harga Modal (estimasi 65% dari harga jual) --}}
                        <td class="px-6 py-4 text-right">
                            <p class="text-gray-500 text-sm font-medium">
                                Rp {{ number_format((int)($product->price * 0.65), 0, ',', '.') }}
                            </p>
                        </td>

                        {{-- Harga Jual --}}
                        <td class="px-6 py-4 text-right">
                            <p class="font-bold text-gray-800">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </p>
                        </td>

                        {{-- Sisa Stok --}}
                        <td class="px-6 py-4 text-center">
                            <div class="flex flex-col items-center gap-1">
                                <span class="text-sm font-black px-3 py-1.5 rounded-xl
                                    {{ $product->stock == 0
                                        ? 'bg-red-100 text-red-700'
                                        : ($product->stock <= 10
                                            ? 'bg-yellow-100 text-yellow-700'
                                            : 'bg-emerald-100 text-emerald-700') }}">
                                    {{ $product->stock }} {{ $product->unit }}
                                </span>
                                @if($product->stock == 0)
                                    <span class="text-xs text-red-500 font-semibold">Habis</span>
                                @elseif($product->stock <= 10)
                                    <span class="text-xs text-yellow-600 font-semibold">Menipis</span>
                                @endif
                            </div>
                        </td>

                        {{-- Aksi --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.inventaris.edit', $product) }}"
                                   class="inline-flex items-center gap-1.5 text-xs bg-blue-50 hover:bg-blue-100
                                          text-blue-700 font-semibold px-3 py-1.5 rounded-lg transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    Edit
                                </a>
                                <form action="{{ route('admin.inventaris.destroy', $product) }}" method="POST"
                                      onsubmit="return confirm('Yakin hapus produk {{ addslashes($product->name) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center gap-1.5 text-xs bg-red-50 hover:bg-red-100
                                                   text-red-600 font-semibold px-3 py-1.5 rounded-lg transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center text-gray-400">
                            <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            </div>
                            <p class="font-bold text-gray-500 text-base">Belum ada produk</p>
                            <p class="text-sm mt-1 mb-4">Mulai tambahkan produk pertama kamu</p>
                            <a href="{{ route('admin.inventaris.create') }}"
                               class="inline-flex items-center gap-2 bg-emerald-600 text-white text-sm
                                      font-bold px-5 py-2.5 rounded-xl hover:bg-emerald-700 transition-colors">
                                + Tambah Produk Pertama
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($products->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
            {{ $products->links() }}
        </div>
    @endif
</div>

@endsection