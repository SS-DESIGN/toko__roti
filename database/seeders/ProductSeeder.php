<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product; // Pastikan model Product dipanggil

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Croissant Butter Premium',
            'description' => 'Croissant renyah dengan lapisan butter berkualitas tinggi.',
            'price' => 18000,
            'stock' => 20,
            'image_url' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=500&q=80',
        ]);

        Product::create([
            'name' => 'Baguette Garlic Crispy',
            'description' => 'Roti khas Prancis dengan olesan bawang putih dan peterseli.',
            'price' => 25000,
            'stock' => 15,
            'image_url' => 'https://images.unsplash.com/photo-1549931319-a545dcf3bc73?w=500&q=80',
        ]);

        Product::create([
            'name' => 'Slice Cake Vanilla Strawberry',
            'description' => 'Kue bolu vanila lembut dengan krim dan stroberi segar.',
            'price' => 35000,
            'stock' => 10,
            'image_url' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=500&q=80',
        ]);
    }
}
