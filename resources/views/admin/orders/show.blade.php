@extends('layouts.admin')

@section('title', 'Detail Pesanan')
@section('subtitle', $order->order_code)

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
            <h2 class="text-xl font-bold text-gray-800">Detail Pesanan</h2>
            <p class="text-sm text-gray-500 font-mono">{{ $order->order_code }}</p>
        </div>
    </div>

    {{-- Info Grid --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-5">
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold">Pelanggan</p>
                <p class="font-bold text-gray-800 mt-1">{{ $order->customer_name }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold">WhatsApp</p>
                <p class="font-semibold text-gray-800 mt-1">{{ $order->customer_phone ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold">Tanggal</p>
                <p class="font-semibold text-gray-800 mt-1">{{ $order->created_at->format('d M Y, H:i') }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold">Status</p>
                <span class="inline-block mt-1 text-xs font-bold px-3 py-1.5 rounded-full
                    @switch($order->status)
                        @case('lunas') bg-emerald-100 text-emerald-700 @break
                        @case('pending') bg-yellow-100 text-yellow-700 @break
                        @case('processing') bg-blue-100 text-blue-700 @break
                        @case('cancelled') bg-red-100 text-red-700 @break
                    @endswitch">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
        </div>
        @if($order->notes)
            <div class="mt-5 pt-5 border-t border-gray-100">
                <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold">Catatan</p>
                <p class="text-sm text-gray-700 mt-1">{{ $order->notes }}</p>
            </div>
        @endif
    </div>

    {{-- Produk --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-5">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-800">Produk Dipesan</h3>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Produk</th>
                    <th class="text-center px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Qty</th>
                    <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Harga Satuan</th>
                    <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($order->products as $product)
                    <tr>
                        <td class="px-6 py-4 font-semibold text-gray-800">{{ $product->name }}</td>
                        <td class="px-6 py-4 text-center text-gray-600">{{ $product->pivot->quantity }}</td>
                        <td class="px-6 py-4 text-right text-gray-600">
                            Rp {{ number_format($product->pivot->unit_price, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-right font-bold text-gray-800">
                            Rp {{ number_format($product->pivot->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-emerald-50 border-t-2 border-emerald-100">
                <tr>
                    <td colspan="3" class="px-6 py-4 text-right font-bold text-gray-700">Total Pembayaran</td>
                    <td class="px-6 py-4 text-right font-black text-emerald-700 text-lg">
                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

    {{-- Update Status --}}
    @if(!in_array($order->status, ['lunas', 'cancelled']))
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-bold text-gray-800 mb-4">Update Status Pesanan</h3>

            @if($errors->has('status'))
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded-xl">
                    {{ $errors->first('status') }}
                </div>
            @endif

            <form action="{{ route('admin.pesanan.update', $order) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="flex items-center gap-3">
                    <select name="status"
                            class="flex-1 border border-gray-300 rounded-xl px-4 py-3 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <option value="pending"    {{ $order->status == 'pending'    ? 'selected' : '' }}>⏳ Pending</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>🔄 Processing</option>
                        <option value="lunas"      {{ $order->status == 'lunas'      ? 'selected' : '' }}>✓ Lunas</option>
                        <option value="cancelled"  {{ $order->status == 'cancelled'  ? 'selected' : '' }}>✕ Cancelled</option>
                    </select>
                    <button type="submit"
                            class="px-6 py-3 text-sm font-bold text-white bg-emerald-600
                                   hover:bg-emerald-700 rounded-xl shadow transition-colors">
                        Update Status
                    </button>
                </div>
            </form>
        </div>
    @else
        <div class="bg-gray-50 border border-gray-200 rounded-2xl p-5 text-center text-gray-500 text-sm">
            Pesanan ini sudah berstatus <strong>{{ ucfirst($order->status) }}</strong> dan tidak dapat diubah lagi.
        </div>
    @endif

</div>

@endsection