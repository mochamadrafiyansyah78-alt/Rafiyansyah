<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $nastar  = Product::where('sku', 'NST-001')->first();
        $dessert = Product::where('sku', 'DSB-001')->first();
        $salad   = Product::where('sku', 'SLB-001')->first();
        $matcha  = Product::where('sku', 'MTL-001')->first();

        if (!$nastar || !$dessert) return;

        $dummyOrders = [
            [
                'order_code'     => 'ORD-1001',
                'user_id'        => 1,
                'customer_name'  => 'Aurellia Ayu Salsabila',
                'customer_phone' => '08123456789',
                'status'         => 'lunas',
                'total_amount'   => 170000,
                'notes'          => null,
                'products'       => [
                    $nastar->id  => ['quantity' => 2, 'unit_price' => 85000, 'subtotal' => 170000],
                ],
            ],
            [
                'order_code'     => 'ORD-1002',
                'user_id'        => 1,
                'customer_name'  => 'Elza Auliya Putri',
                'customer_phone' => '08234567890',
                'status'         => 'pending',
                'total_amount'   => 65000,
                'notes'          => 'Minta dikemas rapi',
                'products'       => [
                    $dessert->id => ['quantity' => 1, 'unit_price' => 65000, 'subtotal' => 65000],
                ],
            ],
            [
                'order_code'     => 'ORD-1003',
                'user_id'        => 1,
                'customer_name'  => 'Bintang Ramadhani',
                'customer_phone' => '08345678901',
                'status'         => 'processing',
                'total_amount'   => 91000,
                'notes'          => null,
                'products'       => [
                    $salad->id   => ['quantity' => 1, 'unit_price' => 35000, 'subtotal' => 35000],
                    $matcha->id  => ['quantity' => 2, 'unit_price' => 28000, 'subtotal' => 56000],
                ],
            ],
            [
                'order_code'     => 'ORD-1004',
                'user_id'        => 1,
                'customer_name'  => 'Salwa Nadia Firdaus',
                'customer_phone' => '08456789012',
                'status'         => 'lunas',
                'total_amount'   => 120000,
                'notes'          => null,
                'products'       => [
                    $nastar->id  => ['quantity' => 1, 'unit_price' => 85000, 'subtotal' => 85000],
                    $salad->id   => ['quantity' => 1, 'unit_price' => 35000, 'subtotal' => 35000],
                ],
            ],
        ];

        foreach ($dummyOrders as $data) {
            $products = $data['products'];
            unset($data['products']);

            $order = Order::firstOrCreate(['order_code' => $data['order_code']], $data);
            if ($order->wasRecentlyCreated) {
                $order->products()->attach($products);
            }
        }
    }
}