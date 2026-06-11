<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PublicOrderController;
use App\Http\Controllers\Admin\LaporanController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Root redirect
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('login');
});

// ===== PUBLIC ROUTES (Tanpa Login) =====
Route::get('/shop', [PublicOrderController::class, 'index'])->name('shop.index');
Route::post('/shop/order', [PublicOrderController::class, 'store'])->name('shop.order');

// ===== ADMIN ROUTES (Wajib Login) =====
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Inventaris (Produk)
    Route::resource('inventaris', ProductController::class);

    // Pesanan
    Route::resource('pesanan', OrderController::class);

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/print', [LaporanController::class, 'print'])->name('laporan.print');

});

// Breeze Auth Routes
require __DIR__ . '/auth.php';