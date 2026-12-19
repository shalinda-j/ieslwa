<?php

namespace Database\Factories;

use App\Models\Sponsor;
use Illuminate\Database\Eloquent\Factories\Factory;

class SponsorFactory extends Factory
{
    protected $model = Sponsor::class;

    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'logo_path' => 'sponsors/'.fake()->uuid().'.png',
            'website_url' => fake()->optional()->url(),
            'tier' => fake()->randomElement(['principal', 'platinum', 'gold', 'silver', 'bronze', 'partner']),
            'sort_order' => fake()->numberBetween(1, 20),
            'is_active' => true,
        ];
    }
}
