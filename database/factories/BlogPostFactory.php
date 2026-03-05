<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BlogPost>
 */
class BlogPostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->sentence(4);

        return [
            'user_id' => 1,
            'blog_category_id' => \App\Models\BlogCategory::factory(),
            'title' => $title,
            'slug' => str($title)->slug(),
            'excerpt' => $this->faker->sentence(10),
            'content' => $this->faker->paragraphs(5, true),
            'cover_image' => null,
            'is_published' => $this->faker->boolean(80),
            'published_at' => $this->faker->boolean(80) ? now()->subDays($this->faker->numberBetween(1, 30)) : null,
        ];
    }
}
