<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name'        => 'Nastar Premium',
                'sku'         => 'NST-001',
                'price'       => 85000,
                'stock'       => 50,
                'unit'        => 'box',
                'description' => 'Nastar premium isi 30 pcs dengan selai nanas asli pilihan.',
            ],
            [
                'name'        => 'Dessert Box Coklat',
                'sku'         => 'DSB-001',
                'price'       => 65000,
                'stock'       => 8,
                'unit'        => 'box',
                'description' => 'Dessert box coklat premium dengan lapisan brownie dan cream cheese.',
            ],
            [
                'name'        => 'Salad Buah Segar',
                'sku'         => 'SLB-001',
                'price'       => 35000,
                'stock'       => 20,
                'unit'        => 'cup',
                'description' => 'Salad buah segar dengan saus yogurt madu dan topping granola.',
            ],
            [
                'name'        => 'Matcha Latte',
                'sku'         => 'MTL-001',
                'price'       => 28000,
                'stock'       => 5,
                'unit'        => 'cup',
                'description' => 'Minuman matcha latte premium grade A dari Jepang.',
            ],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(['sku' => $product['sku']], $product);
        }
    }
}