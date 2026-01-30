<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::create([
            'name' => 'Sepatu Sneakers',
            'description' => 'Sepatu nyaman untuk sehari-hari',
            'price' => 500000,
            'image' => 'sneakers.jpg' // pastikan file ada di public/images
        ]);

        Product::create([
            'name' => 'Tas Ransel',
            'description' => 'Tas kuat dan stylish',
            'price' => 350000,
            'image' => 'backpack.jpg'
        ]);
    }
}
