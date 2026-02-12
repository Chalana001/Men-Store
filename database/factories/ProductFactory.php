<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Piqué Biker Jacket', 'Multi-pocket Chest Bag', 'Diagonal Textured Cap', 
                'Anorak Over Shirt', 'Twill Cargo Shorts', 'Basic Flowing Scarf', 
                'Contrast Sunglasses', 'Leather Sneakers', 'Wool Blend Coat', 'Cotton Polo Shirt'
            ]) . ' ' . fake()->word(), // නියම නමක් වගේ පේන්න වචන එකතු කරනවා
            
            // අපි කලින් පාවිච්චි කරපු template images
            'image' => 'https://preview.colorlib.com/theme/malefashion/img/product/product-' . fake()->numberBetween(1, 8) . '.jpg',
            
            'price' => fake()->randomFloat(2, 20, 250), // $20 සිට $250 අතර මිලක්
            'description' => fake()->paragraph(),
            'featured' => fake()->boolean(20), // 20% ක චාන්ස් එකක් තියෙනවා Featured වෙන්න
            
            // මේවා Seeder එකෙන් override කරනවා, ඒත් default අගයක් තිබීම හොඳයි
            'category_id' => 1, 
            'brand_id' => 1,
        ];
    }
}