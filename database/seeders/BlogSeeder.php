<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create categories
        $categories = BlogCategory::factory(4)->create();

        // Create tags
        $tags = BlogTag::factory(8)->create();

        // Create posts
        $posts = BlogPost::factory(10)->create([
            'blog_category_id' => $categories->random()->id,
        ]);

        // Attach random tags to each post
        $posts->each(function (BlogPost $post) use ($tags) {
            $post->tags()->attach(
                $tags->random(rand(2, 4))->pluck('id')->toArray()
            );
        });
    }
}
