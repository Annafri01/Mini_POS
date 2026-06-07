<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Kucing', 'slug' => 'kucing', 'color' => '#f97316', 'sequence' => 1],
            ['name' => 'Anjing', 'slug' => 'anjing', 'color' => '#eab308', 'sequence' => 2],
            ['name' => 'Ikan', 'slug' => 'ikan', 'color' => '#0ea5e9', 'sequence' => 3],
            ['name' => 'Burung', 'slug' => 'burung', 'color' => '#22c55e', 'sequence' => 4],
            ['name' => 'Hamster', 'slug' => 'hamster', 'color' => '#a855f7', 'sequence' => 5],
            ['name' => 'Kelinci', 'slug' => 'kelinci', 'color' => '#ec4899', 'sequence' => 6],
            ['name' => 'Makanan', 'slug' => 'makanan', 'color' => '#14b8a6', 'sequence' => 7],
            ['name' => 'Pasir & Toilet', 'slug' => 'pasir-toilet', 'color' => '#64748b', 'sequence' => 8],
            ['name' => 'Vitamin & Obat', 'slug' => 'vitamin-obat', 'color' => '#ef4444', 'sequence' => 9],
            ['name' => 'Grooming', 'slug' => 'grooming', 'color' => '#8b5cf6', 'sequence' => 10],
            ['name' => 'Aksesoris', 'slug' => 'aksesoris', 'color' => '#f59e0b', 'sequence' => 11],
            ['name' => 'Mainan', 'slug' => 'mainan', 'color' => '#06b6d4', 'sequence' => 12],
            ['name' => 'Kandang & Tempat', 'slug' => 'kandang-tempat', 'color' => '#84cc16', 'sequence' => 13],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category + [
                'description' => null,
                'is_active' => true,
            ]);
        }
    }
}
