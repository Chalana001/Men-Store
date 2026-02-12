<?php

namespace Database\Seeders;

// 1. Models ටික මෙතනට Import කරගන්න ඕනේ
use App\Models\User;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'user',
            'email' => 'user@example.com',
        ]);

        // 1. Categories හදමු
        $categories = ['Men', 'Women', 'Bags', 'Clothing', 'Shoes', 'Accessories', 'Kids'];
        
        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['slug' => strtolower($cat)], 
                ['name' => $cat]
            );
        }

        // 2. Brands හදමු
        $brands = ['Nike', 'Adidas', 'Zara', 'Gucci', 'H&M', 'Louis Vuitton'];
        
        foreach ($brands as $brand) {
            Brand::firstOrCreate(
                ['slug' => strtolower(str_replace(' ', '-', $brand))],
                ['name' => $brand]
            );
        }

        // 3. Products 50ක් හදමු
        // මෙතනදී අපි හදන products වලට random category සහ brand assign කරනවා
        Product::factory(50)->make()->each(function ($product) {
            $product->category_id = Category::inRandomOrder()->first()->id;
            $product->brand_id = Brand::inRandomOrder()->first()->id;
            $product->save();
        });

        echo "✅ Dummy Data 50ක් සාර්ථකව ඇතුළත් කළා! \n";
    }
}