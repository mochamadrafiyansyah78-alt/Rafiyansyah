<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Http\Requests\StoreOrderRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    private function getAuthUser(): User
    {
        /** @var User $user */
        $user = Auth::user();
        if (!$user) abort(401, 'Unauthenticated.');
        return $user;
    }

    public function index(): View
    {
        $orders = Order::with('user')->latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function create(): View
    {
        $products = Product::where('stock', '>', 0)->get();
        return view('admin.orders.create', compact('products'));
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $user = $this->getAuthUser();

        DB::transaction(function () use ($request, $user) {
            $orderCode   = 'ORD-' . strtoupper(uniqid());
            $totalAmount = 0;
            $pivotData   = [];

            foreach ($request->products as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['id']);

                if ($product->stock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'products' => "Stok produk '{$product->name}' tidak mencukupi. Stok tersedia: {$product->stock}.",
                    ]);
                }

                $subtotal      = $product->price * $item['quantity'];
                $totalAmount  += $subtotal;

                $pivotData[$product->id] = [
                    'quantity'   => $item['quantity'],
                    'unit_price' => $product->price,
                    'subtotal'   => $subtotal,
                ];
            }

            $order = Order::create([
                'order_code'     => $orderCode,
                'user_id'        => $user->id,
                'customer_name'  => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'notes'          => $request->notes,
                'status'         => 'pending',
                'total_amount'   => $totalAmount,
            ]);

            $order->products()->attach($pivotData);
        });

        return redirect()->route('admin.pesanan.index')
                         ->with('success', 'Pesanan berhasil dibuat.');
    }


    public function show(Order $pesanan): View
    {
        $pesanan->load('products', 'user');
        return view('admin.orders.show', ['order' => $pesanan]);
    }

    public function edit(Order $pesanan): View
    {
        return view('admin.orders.edit', ['order' => $pesanan]);
    }

    public function update(Request $request, Order $pesanan): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'in:pending,processing,lunas,cancelled'],
        ]);

        DB::transaction(function () use ($request, $pesanan) {
            $previousStatus = $pesanan->status;
            $newStatus      = $request->status;

            if ($newStatus === 'lunas' && $previousStatus !== 'lunas') {
                foreach ($pesanan->products as $product) {
                    $quantity = $product->pivot->quantity;
                    $fresh    = Product::lockForUpdate()->findOrFail($product->id);

                    if ($fresh->stock < $quantity) {
                        throw ValidationException::withMessages([
                            'status' => "Stok produk '{$fresh->name}' tidak mencukupi. Stok tersedia: {$fresh->stock}.",
                        ]);
                    }

                    $fresh->decrement('stock', $quantity);
                }
            }

            if ($newStatus === 'cancelled' && $previousStatus === 'lunas') {
                foreach ($pesanan->products as $product) {
                    $quantity = $product->pivot->quantity;
                    Product::where('id', $product->id)->increment('stock', $quantity);
                }
            }

            $pesanan->update(['status' => $newStatus]);
        });

        return redirect()->route('admin.pesanan.show', $pesanan)
                         ->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function destroy(Order $pesanan): RedirectResponse
    {
        $pesanan->delete();

        return redirect()->route('admin.pesanan.index')
                         ->with('success', 'Pesanan berhasil dihapus.');
    }
}