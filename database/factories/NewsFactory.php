<?php

namespace Database\Factories;

use App\Models\News;
use App\Models\NewsCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class NewsFactory extends Factory
{
    protected $model = News::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(5),
            'slug' => fake()->slug(),
            'content' => fake()->paragraphs(5, true),
            'excerpt' => fake()->optional()->paragraph(),
            'category_id' => NewsCategory::factory(),
            'author_id' => User::factory(),
            'featured_image' => fake()->optional()->imageUrl(800, 400, 'news'),
            'status' => fake()->randomElement(['draft', 'published', 'archived']),
            'is_featured' => fake()->boolean(20),
            'published_at' => fake()->optional()->dateTimeBetween('-1 month', 'now'),
            'meta_title' => fake()->optional()->sentence(),
            'meta_description' => fake()->optional()->text(160),
        ];
    }
}
