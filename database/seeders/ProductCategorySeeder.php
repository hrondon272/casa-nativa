<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProductImage;
use App\Models\Product;
use App\Models\Category;
use App\Models\BusinessSetting;

class ProductCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $p = Product::factory(20)->create();
        $c = Category::factory()->create();

        $p->categories()->attach($c);

        ProductImage::factory()->for($p)->create();
        BusinessSetting::current()->currency;
    }
}