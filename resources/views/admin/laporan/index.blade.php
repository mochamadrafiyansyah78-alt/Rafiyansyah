@extends('layouts.admin')

@section('title', 'Laporan Keuangan')
@section('subtitle', 'Ringkasan performa keuangan bisnis tahun ' . now()->year)

@section('content')

{{-- Stats Ringkasan --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">

    <div class="card-hover bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Total Penjualan Setahun</p>
        <p class="text-2xl font-black text-emerald-600 mt-2">
            Rp {{ number_format($totalPenjualan, 0, ',', '.') }}
        </p>
        <p class="text-xs text-gray-400 mt-1">Dari semua pesanan lunas</p>
    </div>

    <div class="card-hover bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Total Barang Terjual</p>
        <p class="text-2xl font-black text-blue-600 mt-2">{{ number_format($totalBarangTerjual, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-1">Unit produk terkirim</p>
    </div>

    <div class="card-hover bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Pendapatan Kotor</p>
        <p class="text-2xl font-black text-gray-800 mt-2">
            Rp {{ number_format($pendapatanKotor, 0, ',', '.') }}
        </p>
        <p class="text-xs text-gray-400 mt-1">Sebelum dikurangi modal</p>
    </div>

    <div class="card-hover bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Perkiraan Laba Bersih</p>
        <p class="text-2xl font-black text-yellow-600 mt-2">
            Rp {{ number_format($perkiraanLaba, 0, ',', '.') }}
        </p>
        <p class="text-xs text-gray-400 mt-1">Estimasi margin 35%</p>
    </div>

</div>

{{-- Tabel Bulanan + Tombol Cetak --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
        <div>
            <h2 class="font-bold text-gray-800">Rincian Per Bulan</h2>
            <p class="text-xs text-gray-400 mt-0.5">Rekap penjualan tahun {{ now()->year }}</p>
        </div>
        <a href="{{ route('admin.laporan.print') }}" target="_blank"
           class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white
                  text-sm font-bold px-5 py-2.5 rounded-xl shadow transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            Cetak Laporan
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Bulan</th>
                    <th class="text-center px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Jumlah Pesanan</th>
                    <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Total Penjualan</th>
                    <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Est. Laba Bersih</th>
                    <th class="text-center px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($laporanBulanan as $laporan)
                    <tr class="hover:bg-gray-50/70 transition-colors
                               {{ $loop->index === now()->month - 1 ? 'bg-emerald-50/50' : '' }}">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                @if($loop->index === now()->month - 1)
                                    <span class="w-2 h-2 bg-emerald-500 rounded-full"></span>
                                @else
                                    <span class="w-2 h-2 bg-gray-200 rounded-full"></span>
                                @endif
                                <span class="font-semibold text-gray-800">{{ $laporan['bulan'] }}</span>
                                @if($loop->index === now()->month - 1)
                                    <span class="text-xs bg-emerald-100 text-emerald-700 font-bold px-2 py-0.5 rounded-full">
                                        Bulan Ini
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="font-bold text-gray-700">{{ $laporan['pesanan'] }}</span>
                            <span class="text-gray-400 text-xs ml-1">pesanan</span>
                        </td>
                        <td class="px-6 py-4 text-right font-bold text-gray-800">
                            @if($laporan['total'] > 0)
                                Rp {{ number_format($laporan['total'], 0, ',', '.') }}
                            @else
                                <span class="text-gray-300">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right text-emerald-600 font-bold">
                            @if($laporan['total'] > 0)
                                Rp {{ number_format((int)($laporan['total'] * 0.35), 0, ',', '.') }}
                            @else
                                <span class="text-gray-300">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($loop->index > now()->month - 1)
                                <span class="text-xs text-gray-400 font-medium">Belum Tiba</span>
                            @elseif($laporan['total'] > 0)
                                <span class="text-xs bg-emerald-100 text-emerald-700 font-bold px-2.5 py-1 rounded-full">
                                    Ada Transaksi
                                </span>
                            @else
                                <span class="text-xs bg-gray-100 text-gray-500 font-medium px-2.5 py-1 rounded-full">
                                    Tidak Ada
                                </span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-emerald-50 border-t-2 border-emerald-100">
                <tr>
                    <td class="px-6 py-4 font-black text-gray-800">TOTAL TAHUN {{ now()->year }}</td>
                    <td class="px-6 py-4 text-center font-black text-gray-800">
                        {{ array_sum(array_column($laporanBulanan, 'pesanan')) }} pesanan
                    </td>
                    <td class="px-6 py-4 text-right font-black text-emerald-700 text-base">
                        Rp {{ number_format($totalPenjualan, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 text-right font-black text-emerald-600 text-base">
                        Rp {{ number_format($perkiraanLaba, 0, ',', '.') }}
                    </td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

@endsection