<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class LaporanController extends Controller
{
    private function getLaporanData(): array
    {
        $totalPenjualan   = Order::where('status', 'lunas')->sum('total_amount');
        $totalBarangTerjual = Order::where('status', 'lunas')
                                   ->with('products')
                                   ->get()
                                   ->flatMap(fn($o) => $o->products)
                                   ->sum('pivot.quantity');
        $pendapatanKotor  = $totalPenjualan;
        $perkiraanLaba    = (int) ($pendapatanKotor * 0.35);

        $laporanBulanan = [];
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $laporanBulanan[] = [
                'bulan'   => \Carbon\Carbon::create()->month($bulan)->translatedFormat('F'),
                'total'   => Order::where('status', 'lunas')
                                  ->whereMonth('created_at', $bulan)
                                  ->whereYear('created_at', now()->year)
                                  ->sum('total_amount'),
                'pesanan' => Order::where('status', 'lunas')
                                  ->whereMonth('created_at', $bulan)
                                  ->whereYear('created_at', now()->year)
                                  ->count(),
            ];
        }

        return compact(
            'totalPenjualan',
            'totalBarangTerjual',
            'pendapatanKotor',
            'perkiraanLaba',
            'laporanBulanan'
        );
    }

    public function index(): View
    {
        return view('admin.laporan.index', $this->getLaporanData());
    }

    public function print(): View
    {
        return view('admin.laporan.print', $this->getLaporanData());
    }
}