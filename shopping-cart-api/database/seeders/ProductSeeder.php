<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Wireless Headphones',
                'description' => 'High-quality wireless headphones with noise cancellation',
                'price' => 199.99,
                'stock_quantity' => 50,
                'image_url' => 'https://via.placeholder.com/300x300?text=Headphones'
            ],
            [
                'name' => 'Smartphone',
                'description' => 'Latest smartphone with advanced camera',
                'price' => 899.99,
                'stock_quantity' => 25,
                'image_url' => 'https://via.placeholder.com/300x300?text=Phone'
            ],
            [
                'name' => 'Laptop',
                'description' => 'Powerful laptop for work and gaming',
                'price' => 1299.99,
                'stock_quantity' => 15,
                'image_url' => 'https://via.placeholder.com/300x300?text=Laptop'
            ]
        ];
        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
