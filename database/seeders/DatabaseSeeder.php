<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Toko Rasa',
            'email' => 'admin@gudangrasa.test',
        ]);

        $categories = [
            'Mie Instan',
            'Kopi Sachet',
            'Minuman Serbuk',
            'Snack',
            'Bumbu Dapur',
        ];

        $categoryModels = collect($categories)->mapWithKeys(function ($name) {
            return [$name => Category::firstOrCreate(['name' => $name])];
        });

        $products = [
            ['Mie Instan Ayam Bawang 1 Kardus', 'Mie Instan', 'kardus', 88000, 105000, 24],
            ['Mie Instan Goreng Jumbo 1 Kardus', 'Mie Instan', 'kardus', 94000, 112000, 18],
            ['Kopi Sachet Hitam 1 Renceng', 'Kopi Sachet', 'renceng', 10500, 13500, 80],
            ['Kopi Susu Sachet 1 Renceng', 'Kopi Sachet', 'renceng', 11800, 15000, 75],
            ['Minuman Cokelat Serbuk 1 Renceng', 'Minuman Serbuk', 'renceng', 12500, 16500, 42],
            ['Keripik Singkong Balado 1 Bal', 'Snack', 'bal', 56000, 70000, 16],
            ['Bumbu Penyedap 1 Dus', 'Bumbu Dapur', 'dus', 48000, 61000, 30],
        ];

        foreach ($products as [$name, $category, $unit, $costPrice, $sellingPrice, $stock]) {
            Product::updateOrCreate(
                ['name' => $name],
                [
                    'category_id' => $categoryModels[$category]->id,
                    'unit' => $unit,
                    'cost_price' => $costPrice,
                    'selling_price' => $sellingPrice,
                    'stock' => $stock,
                    'is_active' => true,
                ]
            );
        }
    }
}
