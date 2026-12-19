<?php

namespace Database\Factories;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AnnouncementFactory extends Factory
{
    protected $model = Announcement::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'content' => fake()->paragraphs(3, true),
            'announcement_type' => fake()->randomElement(['general', 'urgent', 'event', 'membership']),
            'priority' => fake()->randomElement(['low', 'medium', 'high']),
            'start_date' => fake()->optional()->dateTimeBetween('now', '+1 month'),
            'end_date' => fake()->optional()->dateTimeBetween('+1 month', '+3 months'),
            'is_active' => fake()->boolean(80),
            'show_on_homepage' => fake()->boolean(50),
            'target_audience' => fake()->randomElement(['all', 'members', 'public']),
            'created_by' => User::factory(),
        ];
    }
}
