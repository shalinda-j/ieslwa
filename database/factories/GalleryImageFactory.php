<?php

namespace Database\Factories;

use App\Models\GalleryAlbum;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GalleryImage>
 */
class GalleryImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'album_id' => GalleryAlbum::factory(),
            'image_path' => 'gallery/images/test_'.Str::random(10).'.jpg',
            'title' => 'Test Image '.$this->faker->numberBetween(1, 100),
            'description' => $this->faker->optional()->sentence(),
            'order' => $this->faker->numberBetween(1, 10),
        ];
    }
}
