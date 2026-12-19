<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\EventCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'slug' => fake()->slug(),
            'description' => fake()->optional()->paragraphs(2, true),
            'event_type' => fake()->randomElement(['webinar', 'seminar', 'workshop', 'conference', 'cpd_course', 'other']),
            'category_id' => EventCategory::factory(),
            'venue' => fake()->optional()->company(),
            'venue_type' => fake()->randomElement(['physical', 'online', 'hybrid']),
            'online_link' => fake()->optional()->url(),
            'start_date' => fake()->dateTimeBetween('now', '+6 months'),
            'end_date' => fake()->optional()->dateTimeBetween('+1 day', '+6 months'),
            'start_time' => fake()->time(),
            'end_time' => fake()->optional()->time(),
            'registration_deadline' => fake()->optional()->dateTimeBetween('now', '+3 months'),
            'max_participants' => fake()->optional()->numberBetween(10, 200),
            'registration_fee' => fake()->randomFloat(2, 0, 500),
            'member_fee' => fake()->randomFloat(2, 0, 300),
            'status' => fake()->randomElement(['draft', 'published', 'cancelled', 'completed']),
            'is_featured' => fake()->boolean(20),
            'cpd_points' => fake()->randomFloat(1, 0, 10),
            'organizer' => fake()->optional()->company(),
            'contact_person' => fake()->optional()->name(),
            'contact_email' => fake()->optional()->safeEmail(),
            'contact_phone' => fake()->optional()->phoneNumber(),
            'created_by' => User::factory(),
        ];
    }
}
