<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $clothes = Category::firstOrCreate(['name' => 'ملابس']);
        $shoes = Category::firstOrCreate(['name' => 'أحذية']);
        $accessories = Category::firstOrCreate(['name' => 'إكسسوارات']);

        Product::firstOrCreate(
            ['name' => 'قميص قطني'],
            ['quantity' => 15, 'price' => 50, 'description' => 'قميص قطني مريح للاستخدام اليومي.', 'category_id' => $clothes->id]
        );

        Product::firstOrCreate(
            ['name' => 'حذاء يومي'],
            ['quantity' => 8, 'price' => 75, 'description' => 'حذاء عملي ومريح.', 'category_id' => $shoes->id]
        );

        Product::firstOrCreate(
            ['name' => 'ساعة بسيطة'],
            ['quantity' => 12, 'price' => 90, 'description' => 'ساعة بتصميم أنيق.', 'category_id' => $accessories->id]
        );
    }
}
