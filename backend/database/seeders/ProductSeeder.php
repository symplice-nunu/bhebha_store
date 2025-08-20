<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $electronicsCategory = Category::where('slug', 'electronics')->first();
        $clothingCategory = Category::where('slug', 'clothing')->first();
        $booksCategory = Category::where('slug', 'books')->first();
        $homeGardenCategory = Category::where('slug', 'home-garden')->first();

        $products = [
            // Electronics
            [
                'name' => 'Smartphone X',
                'slug' => 'smartphone-x',
                'description' => 'Latest smartphone with advanced features',
                'price' => 599.99,
                'stock' => 50,
                'image' => 'smartphone-x.jpg',
                'is_active' => true,
                'category_id' => $electronicsCategory->id
            ],
            [
                'name' => 'Laptop Pro',
                'slug' => 'laptop-pro',
                'description' => 'High-performance laptop for professionals',
                'price' => 1299.99,
                'stock' => 25,
                'image' => 'laptop-pro.jpg',
                'is_active' => true,
                'category_id' => $electronicsCategory->id
            ],
            [
                'name' => 'Wireless Headphones',
                'slug' => 'wireless-headphones',
                'description' => 'Premium wireless headphones with noise cancellation',
                'price' => 199.99,
                'stock' => 100,
                'image' => 'wireless-headphones.jpg',
                'is_active' => true,
                'category_id' => $electronicsCategory->id
            ],

            // Clothing
            [
                'name' => 'Classic T-Shirt',
                'slug' => 'classic-t-shirt',
                'description' => 'Comfortable cotton t-shirt in various colors',
                'price' => 24.99,
                'stock' => 200,
                'image' => 'classic-t-shirt.jpg',
                'is_active' => true,
                'category_id' => $clothingCategory->id
            ],
            [
                'name' => 'Denim Jeans',
                'slug' => 'denim-jeans',
                'description' => 'High-quality denim jeans for all occasions',
                'price' => 79.99,
                'stock' => 150,
                'image' => 'denim-jeans.jpg',
                'is_active' => true,
                'category_id' => $clothingCategory->id
            ],

            // Books
            [
                'name' => 'Programming Fundamentals',
                'slug' => 'programming-fundamentals',
                'description' => 'Learn the basics of programming',
                'price' => 39.99,
                'stock' => 75,
                'image' => 'programming-fundamentals.jpg',
                'is_active' => true,
                'category_id' => $booksCategory->id
            ],

            // Home & Garden
            [
                'name' => 'Garden Tool Set',
                'slug' => 'garden-tool-set',
                'description' => 'Complete set of essential garden tools',
                'price' => 89.99,
                'stock' => 60,
                'image' => 'garden-tool-set.jpg',
                'is_active' => true,
                'category_id' => $homeGardenCategory->id
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
