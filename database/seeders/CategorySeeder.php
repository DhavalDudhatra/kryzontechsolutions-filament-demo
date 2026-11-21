<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['name' => 'Technology', 'description' => 'Computers, cameras, and smart devices.'],
            ['name' => 'Fashion', 'description' => 'Everyday clothing, footwear, and accessories.'],
            ['name' => 'Home & Living', 'description' => 'Useful and beautiful pieces for modern spaces.'],
            ['name' => 'Food & Beverage', 'description' => 'Carefully selected coffee, pantry, and lifestyle products.'],
            ['name' => 'Travel & Outdoor', 'description' => 'Practical products for movement and adventure.'],
        ] as $category) {
            Category::query()->updateOrCreate(
                ['name' => $category['name']],
                [...$category, 'is_active' => true],
            );
        }
    }
}
