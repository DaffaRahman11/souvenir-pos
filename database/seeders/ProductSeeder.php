<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $makanan = Category::where('name', 'makanan')->first();
        $minuman = Category::where('name', 'minuman')->first();

        Product::create([
            'barcode' => '08542',
            'name' => 'Ayam Gepuk',
            'category_id' => $makanan->id,
            'purchase_price' => 5000,
            'selling_price' => 6000,
            'stock' => 30,
        ]);
        Product::create([
            'barcode' => '12345',
            'name' => 'Le Minerale',
            'category_id' => $minuman->id,
            'purchase_price' => 2500,
            'selling_price' => 3000,
            'stock' => 10,
        ]);
    }
}
