<?php

namespace Database\Factories;

use App\Models\CommitteeMember;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommitteeMemberFactory extends Factory
{
    protected $model = CommitteeMember::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'position' => fake()->randomElement(['President', 'Vice President', 'Secretary', 'Treasurer', 'Committee Member']),
            'bio' => fake()->optional()->paragraph(),
            'photo' => fake()->optional()->imageUrl(200, 200, 'people'),
            'email' => fake()->optional()->safeEmail(),
            'phone' => fake()->optional()->phoneNumber(),
            'order' => fake()->numberBetween(1, 20),
            'is_active' => fake()->boolean(90),
            'term_start' => fake()->optional()->date(),
            'term_end' => fake()->optional()->date('+2 years'),
        ];
    }
}
