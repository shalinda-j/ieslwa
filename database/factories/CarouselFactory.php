<?php

namespace Database\Factories;

use App\Models\Carousel;
use Illuminate\Database\Eloquent\Factories\Factory;

class CarouselFactory extends Factory
{
    protected $model = Carousel::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'subtitle' => fake()->optional()->sentence(),
            'description' => fake()->optional()->paragraph(),
            'image_path' => 'carousel/test-'.fake()->numberBetween(1, 3).'.jpg',
            'button_text' => fake()->optional()->word(),
            'button_link' => fake()->optional()->url(),
            'button_text_secondary' => fake()->optional()->word(),
            'button_link_secondary' => fake()->optional()->url(),
            'opacity' => fake()->numberBetween(50, 100),
            'order' => fake()->numberBetween(1, 10),
            'is_active' => fake()->boolean(80),
        ];
    }
}
