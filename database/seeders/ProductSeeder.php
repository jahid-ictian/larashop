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
        Product::create([
            'name' => 'Wireless Headphones',
            'price' => 79.99,
            'image' => 'https://picsum.photos/seed/1/400/300',
            'description' => 'Premium wireless headphones with noise cancellation and 30-hour battery life.',
            'stock_quantity' => 25,
        ]);

        Product::create([
            'name' => 'USB-C Cable',
            'price' => 9.99,
            'image' => 'https://picsum.photos/seed/2/400/300',
            'description' => 'Durable USB-C charging and data transfer cable, 2 meters length.',
            'stock_quantity' => 50,
        ]);

        Product::create([
            'name' => 'Power Bank 20000mAh',
            'price' => 34.99,
            'image' => 'https://picsum.photos/seed/3/400/300',
            'description' => 'Fast charging power bank with dual USB ports and LED display.',
            'stock_quantity' => 15,
        ]);

        Product::create([
            'name' => '4K Webcam',
            'price' => 129.99,
            'image' => 'https://picsum.photos/seed/4/400/300',
            'description' => '4K Ultra HD webcam with auto-focus and built-in microphone for streaming.',
            'stock_quantity' => 8,
        ]);

        Product::create([
            'name' => 'Mechanical Keyboard',
            'price' => 149.99,
            'image' => 'https://picsum.photos/seed/5/400/300',
            'description' => 'RGB mechanical keyboard with Cherry MX switches and programmable keys.',
            'stock_quantity' => 12,
        ]);
    }
}
