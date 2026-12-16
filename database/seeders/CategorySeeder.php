<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['name' => 'Electronics', 'slug' => 'electronics', 'description' => 'Phones, audio and accessories.'],
            ['name' => 'Clothing', 'slug' => 'clothing', 'description' => 'Everyday clothing and shoes.'],
            ['name' => 'Local Products', 'slug' => 'local-products', 'description' => 'Moroccan local products: oils, honey and crafts.'],
        ] as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
