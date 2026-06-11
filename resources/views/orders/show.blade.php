@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('orders.index') }}"
           class="p-2 rounded-lg hover:bg-gray-100 text-gray-500 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h2 class="text-xl font-bold text-gray-800">Detail Pesanan</h2>
            <p class="text-sm text-gray-500 font-mono">{{ $order->order_code }}</p>
        </div>
    </div>

    {{-- Info Pesanan --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-5">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">Pelanggan</p>
                <p class="font-semibold text-gray-800 mt-1">{{ $order->customer_name }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">Telepon</p>
                <p class="font-semibold text-gray-800 mt-1">{{ $order->customer_phone ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">Tanggal</p>
                <p class="font-semibold text-gray-800 mt-1">{{ $order->created_at->format('d M Y') }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">Status</p>
                <span class="inline-block mt-1 text-xs font-semibold px-2.5 py-1 rounded-full
                    @switch($order->status)
                        @case('lunas') bg-green-100 text-green-700 @break
                        @case('pending') bg-yellow-100 text-yellow-700 @break
                        @case('processing') bg-blue-100 text-blue-700 @break
                        @case('cancelled') bg-red-100 text-red-700 @break
                    @endswitch">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
        </div>
        @if($order->notes)
            <div class="mt-4 pt-4 border-t border-gray-100">
                <p class="text-xs text-gray-400 uppercase tracking-wide">Catatan</p>
                <p class="text-sm text-gray-700 mt-1">{{ $order->notes }}</p>
            </div>
        @endif
    </div>

    {{-- Tabel Produk --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-5">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-700 text-sm">Produk Dipesan</h3>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Produk</th>
                    <th class="text-center px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Qty</th>
                    <th class="text-right px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Harga Satuan</th>
                    <th class="text-right px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($order->products as $product)
                    <tr>
                        <td class="px-5 py-3 font-medium text-gray-800">{{ $product->name }}</td>
                        <td class="px-5 py-3 text-center text-gray-600">{{ $product->pivot->quantity }}</td>
                        <td class="px-5 py-3 text-right text-gray-600">
                            Rp {{ number_format($product->pivot->unit_price, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-3 text-right font-semibold text-gray-800">
                            Rp {{ number_format($product->pivot->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-gray-50 border-t border-gray-100">
                <tr>
                    <td colspan="3" class="px-5 py-3 text-right font-semibold text-gray-700">Total</td>
                    <td class="px-5 py-3 text-right font-bold text-indigo-600 text-base">
                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

    {{-- Update Status --}}
    @if(!in_array($order->status, ['lunas', 'cancelled']))
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-700 text-sm mb-4">Update Status Pesanan</h3>

            @if($errors->has('status'))
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded-lg">
                    {{ $errors->first('status') }}
                </div>
            @endif

            <form action="{{ route('orders.update', $order) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="flex items-center gap-3">
                    <select name="status"
                            class="flex-1 border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="lunas" {{ $order->status == 'lunas' ? 'selected' : '' }}>Lunas</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    <button type="submit"
                            class="px-5 py-2.5 text-sm font-medium text-white bg-indigo-600
                                   hover:bg-indigo-700 rounded-lg shadow transition-colors">
                        Update Status
                    </button>
                </div>
            </form>
        </div>
    @endif

</div>

@endsection