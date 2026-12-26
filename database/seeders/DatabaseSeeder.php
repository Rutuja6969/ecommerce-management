<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Coupon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin account
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('Admin@123'),
                'role' => 'admin',
            ]
        );

        // Customer accounts
        for ($i = 1; $i <= 5; $i++) {
            User::updateOrCreate(
                ['email' => "customer{$i}@example.com"],
                [
                    'name' => "Customer {$i}",
                    'password' => Hash::make('Customer@123'),
                    'role' => 'customer',
                ]
            );
        }

        // Categories and products
        $categories = [
            'Fashion' => [
                'T-Shirt', 'Jeans', 'Jacket', 'Shirt',
            ],
            'Electronics' => [
                'Headphones', 'Speaker', 'Smart Watch', 'Earbuds',
            ],
            'Beauty' => [
                'Face Wash', 'Moisturizer', 'Lipstick', 'Sunscreen',
            ],
            'Home' => [
                'Lamp', 'Bedsheet', 'Cushion', 'Wall Clock',
            ],
            'Footwear' => [
                'Sneakers', 'Sandals', 'Sports Shoes', 'Slippers',
            ],
        ];

        $productIndex = 1;

        foreach ($categories as $categoryName => $products) {
            $category = Category::updateOrCreate(
                ['name' => $categoryName],
                [
                    'description' => $categoryName . ' products',
                    'status' => true,
                ]
            );

            foreach ($products as $productName) {
                $sku = 'PROD-' . str_pad($productIndex, 3, '0', STR_PAD_LEFT);

                $product = Product::updateOrCreate(
                    ['sku' => $sku],
                    [
                        'category_id' => $category->id,
                        'name' => $productName,
                        'description' => 'Demo ' . $productName,
                        'price' => 499,
                        'discount_price' => null,
                        'stock' => 50,
                        'min_stock_alert' => 5,
                        'status' => true,
                    ]
                );

                foreach (['Black', 'White'] as $color) {
                    ProductVariant::updateOrCreate(
                        ['sku' => $sku . '-' . strtoupper($color)],
                        [
                            'product_id' => $product->id,
                            'size' => 'Standard',
                            'color' => $color,
                            'price' => 499,
                            'stock' => 25,
                            'status' => true,
                        ]
                    );
                }

                $productIndex++;
            }
        }

        // Sample coupons
        Coupon::updateOrCreate(
            ['code' => 'WELCOME10'],
            [
                'type' => 'percentage',
                'value' => 10,
                'min_cart_value' => 500,
                'max_discount' => 200,
                'max_usage' => 100,
                'max_usage_per_user' => 1,
                'starts_at' => now()->subDay(),
                'expires_at' => now()->addMonths(6),
                'status' => true,
            ]
        );

        Coupon::updateOrCreate(
            ['code' => 'FLAT100'],
            [
                'type' => 'fixed',
                'value' => 100,
                'min_cart_value' => 1000,
                'max_discount' => 100,
                'max_usage' => 50,
                'max_usage_per_user' => 1,
                'starts_at' => now()->subDay(),
                'expires_at' => now()->addMonths(6),
                'status' => true,
            ]
        );
    }
}