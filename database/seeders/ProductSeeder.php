<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run()
    {
        DB::table('products')->truncate();
        $products = [];
        $images = [];
        $baseImageUrl = 'https://picsum.photos/seed/'; // Using picsum.photos for random images
        $imageSize = '400/400'; // Fixed size

        for ($i = 1; $i <= 100; $i++) {
            $products[] = [
                'name' => "Product $i",
                'description' => "Description for product $i.",
                'price' => rand(10, 500),
                'stock' => rand(10, 200),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Insert products and get their IDs
        DB::table('products')->insert($products);

        // Get the last 100 inserted IDs (assuming auto-increment and no other inserts)
        $productIds = DB::table('products')->orderBy('id', 'desc')->limit(100)->pluck('id')->reverse()->values();

        foreach ($productIds as $i => $productId) {
            $images[] = [
                'product_id' => $productId,
                'image_path' => $baseImageUrl . ($i + 1) . "/$imageSize",
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('product_images')->insert($images);
    }
}