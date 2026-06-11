@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs font-medium uppercase tracking-wide">Total Produk</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalProducts }}</p>
                </div>
                <div class="w-11 h-11 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs font-medium uppercase tracking-wide">Total Pesanan</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalOrders }}</p>
                </div>
                <div class="w-11 h-11 bg-blue-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs font-medium uppercase tracking-wide">Pesanan Pending</p>
                    <p class="text-2xl font-bold text-yellow-600 mt-1">{{ $pendingOrders }}</p>
                </div>
                <div class="w-11 h-11 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs font-medium uppercase tracking-wide">Total Pendapatan</p>
                    <p class="text-2xl font-bold text-green-600 mt-1">
                        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </p>
                </div>
                <div class="w-11 h-11 bg-green-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

    </div>

    {{-- Bottom Section --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        {{-- Stok Menipis --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <h2 class="font-semibold text-gray-700 text-sm">⚠️ Stok Menipis</h2>
                <a href="{{ route('products.index') }}"
                   class="text-indigo-600 hover:text-indigo-800 text-xs font-medium">Lihat Semua →</a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($lowStockProducts as $product)
                    <div class="flex items-center justify-between px-5 py-3">
                        <div>
                            <p class="text-sm font-medium text-gray-800">{{ $product->name }}</p>
                            <p class="text-xs text-gray-400">SKU: {{ $product->sku }}</p>
                        </div>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full
                            {{ $product->stock == 0 ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ $product->stock }} {{ $product->unit }}
                        </span>
                    </div>
                @empty
                    <p class="px-5 py-6 text-center text-gray-400 text-sm">Semua stok dalam kondisi aman ✅</p>
                @endforelse
            </div>
        </div>

        {{-- Pesanan Terbaru --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <h2 class="font-semibold text-gray-700 text-sm">🧾 Pesanan Terbaru</h2>
                <a href="{{ route('orders.index') }}"
                   class="text-indigo-600 hover:text-indigo-800 text-xs font-medium">Lihat Semua →</a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($recentOrders as $order)
                    <div class="flex items-center justify-between px-5 py-3">
                        <div>
                            <p class="text-sm font-medium text-gray-800">{{ $order->customer_name }}</p>
                            <p class="text-xs text-gray-400">{{ $order->order_code }}</p>
                        </div>
                        <div class="text-right">
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full
                                @switch($order->status)
                                    @case('lunas') bg-green-100 text-green-700 @break
                                    @case('pending') bg-yellow-100 text-yellow-700 @break
                                    @case('processing') bg-blue-100 text-blue-700 @break
                                    @case('cancelled') bg-red-100 text-red-700 @break
                                @endswitch">
                                {{ ucfirst($order->status) }}
                            </span>
                            <p class="text-xs text-gray-400 mt-1">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="px-5 py-6 text-center text-gray-400 text-sm">Belum ada pesanan masuk.</p>
                @endforelse
            </div>
        </div>

    </div>

@endsection