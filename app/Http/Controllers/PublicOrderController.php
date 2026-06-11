<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class PublicOrderController extends Controller
{
    public function index(): View
    {
        $products = Product::where('stock', '>', 0)->get();

        return view('shop.index', compact('products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id'     => ['required', 'exists:products,id'],
            'customer_name'  => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'quantity'       => ['required', 'integer', 'min:1'],
        ], [
            'product_id.required'     => 'Produk wajib dipilih.',
            'customer_name.required'  => 'Nama pembeli wajib diisi.',
            'customer_phone.required' => 'Nomor WhatsApp wajib diisi.',
            'quantity.required'       => 'Jumlah beli wajib diisi.',
            'quantity.min'            => 'Jumlah beli minimal 1.',
        ]);

        DB::transaction(function () use ($request) {
            $product = Product::lockForUpdate()->findOrFail($request->product_id);

            if ($product->stock < $request->quantity) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok {$product->name} tidak mencukupi. Stok tersedia: {$product->stock} {$product->unit}.",
                ]);
            }

            $subtotal  = $product->price * $request->quantity;
            $orderCode = 'ORD-' . strtoupper(uniqid());

            $order = Order::create([
                'order_code'     => $orderCode,
                'user_id'        => 1, // Default ke admin pertama
                'customer_name'  => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'status'         => 'pending',
                'total_amount'   => $subtotal,
                'notes'          => 'Order via katalog publik',
            ]);

            $order->products()->attach($product->id, [
                'quantity'   => $request->quantity,
                'unit_price' => $product->price,
                'subtotal'   => $subtotal,
            ]);
        });

        return redirect()->route('shop.index')
                         ->with('success', 'Pesanan berhasil dikirim! Kami akan menghubungi kamu via WhatsApp.');
    }
}