<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['reference' => 'ELEC-001', 'name' => 'Wireless Earbuds', 'category' => 'electronics',
                'short_description' => 'Bluetooth earbuds with charging case.', 'price' => 249.00, 'stock' => 40],
            ['reference' => 'ELEC-002', 'name' => 'USB-C Fast Charger 25W', 'category' => 'electronics',
                'short_description' => '25W fast charger, USB-C cable included.', 'price' => 99.00, 'stock' => 120],
            ['reference' => 'CLOT-001', 'name' => 'Cotton Hoodie', 'category' => 'clothing',
                'short_description' => 'Warm cotton hoodie, unisex sizes S-XL.', 'price' => 199.00, 'stock' => 35],
            ['reference' => 'CLOT-002', 'name' => 'Running Shoes', 'category' => 'clothing',
                'short_description' => 'Lightweight running shoes.', 'price' => 449.00, 'stock' => 20],
            ['reference' => 'LOCA-001', 'name' => 'Argan Oil 250ml', 'category' => 'local-products',
                'short_description' => 'Cold-pressed argan oil from Souss-Massa.', 'price' => 129.00, 'stock' => 60],
            ['reference' => 'LOCA-002', 'name' => 'Orange Blossom Honey 500g', 'category' => 'local-products',
                'short_description' => 'Pure orange blossom honey.', 'price' => 89.00, 'stock' => 0],
        ];

        foreach ($products as $data) {
            $category = Category::where('slug', $data['category'])->firstOrFail();
            unset($data['category']);

            Product::updateOrCreate(
                ['reference' => $data['reference']],
                [...$data, 'category_id' => $category->id, 'image_url' => null]
            );
        }
    }
}
