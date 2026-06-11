<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $pendapatanHariIni  = Order::where('status', 'lunas')
                                   ->whereDate('updated_at', today())
                                   ->sum('total_amount');

        $pesananPending     = Order::where('status', 'pending')->count();

        $stokMenipis        = Product::where('stock', '<=', 10)->count();

        $pesananBariIni     = Order::whereDate('created_at', today())->count();

        $recentOrders       = Order::with(['products'])
                                   ->latest()
                                   ->take(8)
                                   ->get();

        $lowStockProducts   = Product::where('stock', '<=', 10)
                                     ->latest()
                                     ->take(5)
                                     ->get();

        return view('admin.dashboard', compact(
            'pendapatanHariIni',
            'pesananPending',
            'stokMenipis',
            'pesananBariIni',
            'recentOrders',
            'lowStockProducts'
        ));
    }
}