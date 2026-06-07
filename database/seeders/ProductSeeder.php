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
            ['name' => 'Whiskas Adult Tuna 1.2kg', 'code' => 'CAT-WK-TUNA-12', 'sell_price' => 78000, 'buy_price' => 62000, 'stock' => 35, 'minimum_stock' => 8, 'unit' => 'pack', 'categories' => ['Kucing', 'Makanan']],
            ['name' => 'Me-O Persian 1.1kg', 'code' => 'CAT-MEO-PERSIAN', 'sell_price' => 72000, 'buy_price' => 56000, 'stock' => 28, 'minimum_stock' => 8, 'unit' => 'pack', 'categories' => ['Kucing', 'Makanan']],
            ['name' => 'Bolt Cat Food Tuna 1kg', 'code' => 'CAT-BOLT-TUNA', 'sell_price' => 32000, 'buy_price' => 24500, 'stock' => 60, 'minimum_stock' => 12, 'unit' => 'pack', 'categories' => ['Kucing', 'Makanan']],
            ['name' => 'Royal Canin Kitten 400g', 'code' => 'CAT-RC-KITTEN-400', 'sell_price' => 65000, 'buy_price' => 51000, 'stock' => 20, 'minimum_stock' => 6, 'unit' => 'pack', 'categories' => ['Kucing', 'Makanan']],
            ['name' => 'Pasir Kucing Bentonite Lavender 10L', 'code' => 'CAT-LITTER-LAV-10', 'sell_price' => 58000, 'buy_price' => 43000, 'stock' => 40, 'minimum_stock' => 10, 'unit' => 'bag', 'categories' => ['Kucing', 'Pasir & Toilet']],
            ['name' => 'Pasir Kucing Tofu Original 6L', 'code' => 'CAT-LITTER-TOFU-6', 'sell_price' => 68000, 'buy_price' => 52000, 'stock' => 25, 'minimum_stock' => 8, 'unit' => 'bag', 'categories' => ['Kucing', 'Pasir & Toilet']],
            ['name' => 'Dog Choice Adult Beef 1kg', 'code' => 'DOG-CHOICE-BEEF', 'sell_price' => 42000, 'buy_price' => 32000, 'stock' => 32, 'minimum_stock' => 8, 'unit' => 'pack', 'categories' => ['Anjing', 'Makanan']],
            ['name' => 'Pedigree Adult Chicken 1.5kg', 'code' => 'DOG-PED-CHICK-15', 'sell_price' => 92000, 'buy_price' => 73000, 'stock' => 18, 'minimum_stock' => 5, 'unit' => 'pack', 'categories' => ['Anjing', 'Makanan']],
            ['name' => 'Snack Anjing Dental Stick 100g', 'code' => 'DOG-DENTAL-100', 'sell_price' => 28000, 'buy_price' => 19000, 'stock' => 45, 'minimum_stock' => 10, 'unit' => 'pack', 'categories' => ['Anjing', 'Makanan']],
            ['name' => 'TetraMin Fish Food 100ml', 'code' => 'FISH-TETRA-100', 'sell_price' => 42000, 'buy_price' => 30000, 'stock' => 30, 'minimum_stock' => 8, 'unit' => 'botol', 'categories' => ['Ikan', 'Makanan']],
            ['name' => 'Pelet Ikan Koi Growth 1kg', 'code' => 'FISH-KOI-GROWTH', 'sell_price' => 55000, 'buy_price' => 40000, 'stock' => 22, 'minimum_stock' => 6, 'unit' => 'pack', 'categories' => ['Ikan', 'Makanan']],
            ['name' => 'Aerator Aquarium 2 Lubang', 'code' => 'FISH-AERATOR-2', 'sell_price' => 85000, 'buy_price' => 62000, 'stock' => 12, 'minimum_stock' => 4, 'unit' => 'pcs', 'categories' => ['Ikan', 'Aksesoris']],
            ['name' => 'Makanan Burung Kenari 500g', 'code' => 'BIRD-KENARI-500', 'sell_price' => 24000, 'buy_price' => 16500, 'stock' => 38, 'minimum_stock' => 10, 'unit' => 'pack', 'categories' => ['Burung', 'Makanan']],
            ['name' => 'Millet Putih Burung 1kg', 'code' => 'BIRD-MILLET-1KG', 'sell_price' => 30000, 'buy_price' => 22000, 'stock' => 34, 'minimum_stock' => 10, 'unit' => 'pack', 'categories' => ['Burung', 'Makanan']],
            ['name' => 'Makanan Hamster Mix 500g', 'code' => 'HAM-MIX-500', 'sell_price' => 28000, 'buy_price' => 19000, 'stock' => 26, 'minimum_stock' => 7, 'unit' => 'pack', 'categories' => ['Hamster', 'Makanan']],
            ['name' => 'Serbuk Kayu Hamster 1kg', 'code' => 'HAM-BEDDING-1KG', 'sell_price' => 22000, 'buy_price' => 14000, 'stock' => 40, 'minimum_stock' => 10, 'unit' => 'pack', 'categories' => ['Hamster', 'Kandang & Tempat']],
            ['name' => 'Makanan Kelinci Premium 1kg', 'code' => 'RAB-FOOD-1KG', 'sell_price' => 35000, 'buy_price' => 25000, 'stock' => 20, 'minimum_stock' => 6, 'unit' => 'pack', 'categories' => ['Kelinci', 'Makanan']],
            ['name' => 'Hay Timothy 500g', 'code' => 'RAB-HAY-500', 'sell_price' => 45000, 'buy_price' => 32000, 'stock' => 18, 'minimum_stock' => 5, 'unit' => 'pack', 'categories' => ['Kelinci', 'Makanan']],
            ['name' => 'Shampoo Kucing Anti Kutu 250ml', 'code' => 'GRM-CAT-FLEA-250', 'sell_price' => 38000, 'buy_price' => 26000, 'stock' => 24, 'minimum_stock' => 6, 'unit' => 'botol', 'categories' => ['Kucing', 'Grooming']],
            ['name' => 'Shampoo Anjing Gentle 250ml', 'code' => 'GRM-DOG-GENTLE-250', 'sell_price' => 42000, 'buy_price' => 30000, 'stock' => 20, 'minimum_stock' => 6, 'unit' => 'botol', 'categories' => ['Anjing', 'Grooming']],
            ['name' => 'Vitamin Bulu Kucing 60 Tablet', 'code' => 'VIT-CAT-FUR-60', 'sell_price' => 65000, 'buy_price' => 48000, 'stock' => 16, 'minimum_stock' => 5, 'unit' => 'botol', 'categories' => ['Kucing', 'Vitamin & Obat']],
            ['name' => 'Obat Tetes Kutu Kucing', 'code' => 'MED-CAT-FLEA-DROP', 'sell_price' => 55000, 'buy_price' => 39000, 'stock' => 18, 'minimum_stock' => 5, 'unit' => 'pcs', 'categories' => ['Kucing', 'Vitamin & Obat']],
            ['name' => 'Kalung Kucing Motif Bell', 'code' => 'ACC-CAT-COLLAR', 'sell_price' => 18000, 'buy_price' => 9000, 'stock' => 50, 'minimum_stock' => 12, 'unit' => 'pcs', 'categories' => ['Kucing', 'Aksesoris']],
            ['name' => 'Tali Tuntun Anjing Medium', 'code' => 'ACC-DOG-LEASH-M', 'sell_price' => 45000, 'buy_price' => 30000, 'stock' => 22, 'minimum_stock' => 6, 'unit' => 'pcs', 'categories' => ['Anjing', 'Aksesoris']],
            ['name' => 'Mainan Bola Kucing Bell', 'code' => 'TOY-CAT-BELL', 'sell_price' => 15000, 'buy_price' => 7000, 'stock' => 80, 'minimum_stock' => 15, 'unit' => 'pcs', 'categories' => ['Kucing', 'Mainan']],
            ['name' => 'Mainan Gigit Anjing Tulang Karet', 'code' => 'TOY-DOG-BONE', 'sell_price' => 32000, 'buy_price' => 21000, 'stock' => 35, 'minimum_stock' => 8, 'unit' => 'pcs', 'categories' => ['Anjing', 'Mainan']],
            ['name' => 'Kandang Lipat Kucing Medium', 'code' => 'CAGE-CAT-M', 'sell_price' => 185000, 'buy_price' => 135000, 'stock' => 7, 'minimum_stock' => 2, 'unit' => 'pcs', 'categories' => ['Kucing', 'Kandang & Tempat']],
            ['name' => 'Tempat Makan Stainless Double', 'code' => 'BOWL-DOUBLE-SS', 'sell_price' => 38000, 'buy_price' => 24000, 'stock' => 30, 'minimum_stock' => 8, 'unit' => 'pcs', 'categories' => ['Aksesoris', 'Kandang & Tempat']],
        ];

        foreach ($products as $productData) {
            $categoryNames = $productData['categories'];
            unset($productData['categories']);

            $product = Product::updateOrCreate(['code' => $productData['code']], $productData + [
                'description' => 'Produk petshop berkualitas untuk kebutuhan hewan peliharaan.',
                'pending_stock_deduction' => 0,
                'is_management' => true,
                'image' => null,
                'is_active' => true,
            ]);

            $categoryIds = Category::whereIn('name', $categoryNames)->pluck('id');
            $product->categories()->sync($categoryIds);
        }
    }
}
