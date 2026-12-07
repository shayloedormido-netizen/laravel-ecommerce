<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Sneakers',
            ' Running Shoes',
            'Basketball Shoes',
            'Sports Shoes',
            'Casual Shoes',
            'Lifestyle',
            'Skateboarding',
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate([
                'name' => $category
            ]);
        }
    }
}