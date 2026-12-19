<?php

namespace Database\Factories;

use App\Models\Issue;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class IssueFactory extends Factory
{
    protected $model = Issue::class;

    public function definition(): array
    {
        return [
            'uuid' => fake()->uuid(),
            'title' => fake()->sentence(),
            'description' => fake()->optional()->paragraph(),
            'status' => fake()->randomElement(['open', 'in_progress', 'resolved', 'closed']),
            'priority' => fake()->randomElement(['low', 'medium', 'high', 'critical']),
            'category' => fake()->optional()->randomElement(['bug', 'feature', 'improvement', 'security']),
            'reporter_id' => User::factory(),
            'assigned_to' => fake()->optional()->randomElement([User::factory()]),
        ];
    }
}
