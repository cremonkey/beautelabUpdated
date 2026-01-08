<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tag;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            ['name' => 'PDRN', 'slug' => 'pdrn', 'tag_url' => null, 'order' => 1],
            ['name' => 'Boosters', 'slug' => 'boosters', 'tag_url' => null, 'order' => 2],
            ['name' => 'Whitening', 'slug' => 'whitening', 'tag_url' => null, 'order' => 3],
            ['name' => 'Acne', 'slug' => 'acne', 'tag_url' => null, 'order' => 4],
            ['name' => 'Hair', 'slug' => 'hair', 'tag_url' => null, 'order' => 5],
            ['name' => 'Lifting', 'slug' => 'lifting', 'tag_url' => null, 'order' => 6],
            ['name' => 'Exosome', 'slug' => 'exosome', 'tag_url' => null, 'order' => 7],
        ];

        foreach ($tags as $tag) {
            Tag::create($tag);
        }
    }
}
