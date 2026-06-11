@extends('layouts.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Selamat datang kembali, ' . auth()->user()->name)

@section('content')

{{-- ===== STATS CARDS ===== --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">

    {{-- Pendapatan Hari Ini --}}
    <div class="card-hover bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-gray-500 text-xs font-semibold uppercase tracking-wide">Pendapatan Hari Ini</p>
                <p class="text-2xl font-black text-gray-800 mt-2">
                    Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}
                </p>
                <p class="text-xs text-emerald-600 font-medium mt-1">
                    ● Update real-time
                </p>
            </div>
            <div class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Pesanan Pending --}}
    <div class="card-hover bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-gray-500 text-xs font-semibold uppercase tracking-wide">Pesanan Pending</p>
                <p class="text-2xl font-black text-yellow-500 mt-2">{{ $pesananPending }}</p>
                <a href="{{ route('admin.pesanan.index') }}"
                   class="text-xs text-yellow-600 font-medium mt-1 hover:underline inline-block">
                    Lihat semua →
                </a>
            </div>
            <div class="w-12 h-12 bg-yellow-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Stok Menipis --}}
    <div class="card-hover bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-gray-500 text-xs font-semibold uppercase tracking-wide">Stok Menipis</p>
                <p class="text-2xl font-black mt-2 {{ $stokMenipis > 0 ? 'text-red-500' : 'text-gray-800' }}">
                    {{ $stokMenipis }}
                </p>
                <a href="{{ route('admin.inventaris.index') }}"
                   class="text-xs text-red-500 font-medium mt-1 hover:underline inline-block">
                    Cek inventaris →
                </a>
            </div>
            <div class="w-12 h-12 bg-red-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Pesanan Baru Hari Ini --}}
    <div class="card-hover bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-gray-500 text-xs font-semibold uppercase tracking-wide">Pesanan Baru Hari Ini</p>
                <p class="text-2xl font-black text-blue-600 mt-2">{{ $pesananBariIni }}</p>
                <p class="text-xs text-blue-400 font-medium mt-1">
                    Total masuk hari ini
                </p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                </svg>
            </div>
        </div>
    </div>

</div>

{{-- ===== BOTTOM SECTION ===== --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    {{-- Recent Activity Table --}}
    <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <div>
                <h2 class="font-bold text-gray-800">Recent Activity</h2>
                <p class="text-xs text-gray-400 mt-0.5">Pesanan terbaru masuk ke sistem</p>
            </div>
            <a href="{{ route('admin.pesanan.index') }}"
               class="text-xs bg-emerald-50 hover:bg-emerald-100 text-emerald-700
                      font-semibold px-3 py-1.5 rounded-lg transition-colors">
                Lihat Semua
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Keterangan</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Kategori</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Tanggal</th>
                        <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($recentOrders as $order)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $order->customer_name }}</p>
                                    <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $order->order_code }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-xs font-semibold px-2.5 py-1 rounded-full
                                    @switch($order->status)
                                        @case('lunas') bg-emerald-100 text-emerald-700 @break
                                        @case('pending') bg-yellow-100 text-yellow-700 @break
                                        @case('processing') bg-blue-100 text-blue-700 @break
                                        @case('cancelled') bg-red-100 text-red-700 @break
                                    @endswitch">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-500 text-xs">
                                {{ $order->created_at->format('d M Y') }}<br>
                                <span class="text-gray-400">{{ $order->created_at->format('H:i') }}</span>
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-gray-800">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-400">
                                <svg class="w-10 h-10 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <p class="font-medium">Belum ada aktivitas</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Stok Menipis Panel --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <div>
                <h2 class="font-bold text-gray-800">⚠️ Stok Menipis</h2>
                <p class="text-xs text-gray-400 mt-0.5">Produk perlu restock segera</p>
            </div>
            <a href="{{ route('admin.inventaris.index') }}"
               class="text-xs bg-red-50 hover:bg-red-100 text-red-600
                      font-semibold px-3 py-1.5 rounded-lg transition-colors">
                Kelola
            </a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($lowStockProducts as $product)
                <div class="flex items-center justify-between px-6 py-4">
                    <div class="flex items-center gap-3">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 class="w-9 h-9 rounded-lg object-cover border border-gray-100" />
                        @else
                            <div class="w-9 h-9 rounded-lg bg-emerald-50 flex items-center justify-center">
                                <svg class="w-5 h-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            </div>
                        @endif
                        <div>
                            <p class="text-sm font-semibold text-gray-800">{{ $product->name }}</p>
                            <p class="text-xs text-gray-400">SKU: {{ $product->sku }}</p>
                        </div>
                    </div>
                    <span class="text-xs font-bold px-2.5 py-1 rounded-full
                        {{ $product->stock == 0 ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700' }}">
                        {{ $product->stock }} {{ $product->unit }}
                    </span>
                </div>
            @empty
                <div class="px-6 py-10 text-center">
                    <p class="text-2xl mb-2">✅</p>
                    <p class="text-gray-500 text-sm font-medium">Semua stok aman</p>
                </div>
            @endforelse
        </div>
    </div>

</div>

@endsection