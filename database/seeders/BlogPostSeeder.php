<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogPostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $technologyCategory = BlogCategory::where('slug', 'technology')->first();
        $laravelTag = BlogTag::where('slug', 'laravel')->first();
        $phpTag = BlogTag::where('slug', 'php')->first();

        if (! $admin || ! $technologyCategory) {
            return;
        }

        $posts = [
            [
                'title' => 'Getting Started with Laravel Breeze',
                'excerpt' => 'Learn how to quickly set up authentication in your Laravel application using Breeze.',
                'content' => '<p>Laravel Breeze is a simple authentication scaffolding solution that provides a great starting point for your Laravel project.</p><p>In this post, we explore how to install and customize Breeze for your needs.</p>',
                'is_published' => true,
            ],
            [
                'title' => 'Building a Blog with Laravel and Quill',
                'excerpt' => 'A complete guide to building a powerful blog system using Laravel and the Quill rich text editor.',
                'content' => '<p>Creating a blog with Laravel and Quill gives you a flexible, powerful blogging platform.</p><p>This guide walks through the entire setup process...</p>',
                'is_published' => true,
            ],
            [
                'title' => 'Laravel Best Practices',
                'excerpt' => 'Essential best practices for writing clean, maintainable Laravel code.',
                'content' => '<p>Writing clean code is essential for long-term project success.</p><p>Here are the key best practices every Laravel developer should follow...</p>',
                'is_published' => false,
            ],
        ];

        foreach ($posts as $post) {
            $slug = Str::slug($post['title']);
            $blogPost = BlogPost::firstOrCreate(
                ['slug' => $slug],
                array_merge($post, [
                    'slug' => $slug,
                    'user_id' => $admin->id,
                    'blog_category_id' => $technologyCategory->id,
                    'published_at' => $post['is_published'] ? now() : null,
                ])
            );

            if ($laravelTag && $phpTag) {
                $blogPost->tags()->syncWithoutDetaching([$laravelTag->id, $phpTag->id]);
            }
        }
    }
}
