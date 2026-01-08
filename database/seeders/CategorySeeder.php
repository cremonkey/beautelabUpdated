<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'PDRN Syringes', 'slug' => 'pdrn-syringes'],
            ['name' => 'Skin Boosters', 'slug' => 'skin-boosters'],
            ['name' => 'Whitening', 'slug' => 'whitening'],
            ['name' => 'Hair Growth', 'slug' => 'hair-growth'],
            ['name' => 'Acne Treatment', 'slug' => 'acne-treatment'],
            ['name' => 'Anti-Aging', 'slug' => 'anti-aging'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
