<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Technology', 'description' => 'Posts about technology and development'],
            ['name' => 'Travel', 'description' => 'Travel experiences and tips'],
            ['name' => 'Business', 'description' => 'Business and entrepreneurship insights'],
            ['name' => 'Personal', 'description' => 'Personal thoughts and reflections'],
        ];

        foreach ($categories as $category) {
            BlogCategory::firstOrCreate(
                ['slug' => Str::slug($category['name'])],
                array_merge($category, ['slug' => Str::slug($category['name'])])
            );
        }
    }
}
