<?php

namespace Database\Factories;

use App\Models\Page;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PageFactory extends Factory
{
    protected $model = Page::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'slug' => fake()->slug(),
            'content' => fake()->paragraphs(4, true),
            'excerpt' => fake()->optional()->paragraph(),
            'status' => fake()->randomElement(['draft', 'published', 'archived']),
            'parent_id' => null,
            'sort_order' => fake()->numberBetween(0, 100),
            'is_homepage' => fake()->boolean(10),
            'show_in_menu' => fake()->boolean(50),
            'meta_title' => fake()->optional()->sentence(),
            'meta_description' => fake()->optional()->text(160),
            'created_by' => User::factory(),
            'updated_by' => User::factory(),
        ];
    }
}
