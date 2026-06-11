@extends('layouts.admin')

@section('title', 'Manajemen Pesanan')
@section('subtitle', 'Kelola semua pesanan masuk dari admin & publik')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div class="flex items-center gap-3">
        {{-- Refresh --}}
        <button onclick="window.location.reload()"
                class="inline-flex items-center gap-2 bg-white hover:bg-gray-50 text-gray-700
                       text-sm font-medium px-4 py-2.5 rounded-xl border border-gray-200
                       shadow-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            Refresh
        </button>

        {{-- Export/Cetak --}}
        <button onclick="window.print()"
                class="inline-flex items-center gap-2 bg-white hover:bg-gray-50 text-gray-700
                       text-sm font-medium px-4 py-2.5 rounded-xl border border-gray-200
                       shadow-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            Export/Cetak
        </button>
    </div>

    <a href="{{ route('admin.pesanan.create') }}"
       class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white
              text-sm font-bold px-5 py-2.5 rounded-xl shadow-sm transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Buat Pesanan Baru
    </a>
</div>

{{-- Filter Status --}}
<div class="flex items-center gap-2 mb-5 flex-wrap">
    @php
        $statuses = ['semua' => 'Semua', 'pending' => 'Pending', 'processing' => 'Processing', 'lunas' => 'Lunas', 'cancelled' => 'Cancelled'];
        $activeStatus = request('status', 'semua');
    @endphp
    @foreach($statuses as $key => $label)
        <a href="{{ request()->fullUrlWithQuery(['status' => $key]) }}"
           class="text-xs font-semibold px-4 py-2 rounded-xl border transition-colors
                  {{ $activeStatus === $key
                      ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm'
                      : 'bg-white text-gray-600 border-gray-200 hover:border-emerald-300' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

{{-- Tabel Pesanan --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">No. Order</th>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Pelanggan</th>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Produk</th>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Total</th>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Tanggal</th>
                    <th class="text-center px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($orders as $order)
                    <tr class="hover:bg-gray-50/70 transition-colors">
                        <td class="px-6 py-4">
                            <span class="font-mono text-xs bg-emerald-50 text-emerald-700
                                         border border-emerald-100 px-2.5 py-1 rounded-lg font-bold">
                                #{{ $order->order_code }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-semibold text-gray-800">{{ $order->customer_name }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $order->customer_phone ?? '-' }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-gray-600 text-xs">
                                {{ $order->products->pluck('name')->implode(', ') ?: '-' }}
                            </p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-bold text-gray-800">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-xs font-bold px-3 py-1.5 rounded-full
                                @switch($order->status)
                                    @case('lunas') bg-emerald-100 text-emerald-700 @break
                                    @case('pending') bg-yellow-100 text-yellow-700 @break
                                    @case('processing') bg-blue-100 text-blue-700 @break
                                    @case('cancelled') bg-red-100 text-red-700 @break
                                @endswitch">
                                @switch($order->status)
                                    @case('lunas') ✓ Completed @break
                                    @case('pending') ⏳ Pending @break
                                    @case('processing') 🔄 Processing @break
                                    @case('cancelled') ✕ Cancelled @break
                                @endswitch
                            </span>
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-500">
                            {{ $order->created_at->format('d M Y') }}<br>
                            <span class="text-gray-400">{{ $order->created_at->format('H:i') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.pesanan.show', $order) }}"
                                   class="text-xs bg-emerald-50 hover:bg-emerald-100 text-emerald-700
                                          font-semibold px-3 py-1.5 rounded-lg transition-colors">
                                    Detail
                                </a>
                                <form action="{{ route('admin.pesanan.destroy', $order) }}" method="POST"
                                      onsubmit="return confirm('Yakin hapus pesanan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-xs bg-red-50 hover:bg-red-100 text-red-600
                                                   font-semibold px-3 py-1.5 rounded-lg transition-colors">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center text-gray-400">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            <p class="font-semibold text-gray-500">Belum ada pesanan</p>
                            <p class="text-sm mt-1">Pesanan dari publik dan admin akan muncul di sini</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($orders->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $orders->links() }}
        </div>
    @endif
</div>

@endsection