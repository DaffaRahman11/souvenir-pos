<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
            'category_code' => 'MKN',
            'name' => 'Makanan',
        ]);
        Category::create([
            'category_code' => 'MIN',
            'name' => 'Minuman',
        ]);
        Category::create([
            'category_code' => 'GCN',
            'name' => 'Gantungan Kunci',
        ]);
        Category::create([
            'category_code' => 'SNK',
            'name' => 'Snack',
        ]);
    }
}
