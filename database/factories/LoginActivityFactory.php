<?php

namespace Database\Factories;

use App\Models\LoginActivity;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LoginActivityFactory extends Factory
{
    protected $model = LoginActivity::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
            'login_at' => fake()->dateTimeBetween('-1 month', 'now'),
            'logout_at' => fake()->optional()->dateTimeBetween('-1 month', 'now'),
            'login_successful' => fake()->boolean(90),
            'event_type' => fake()->randomElement(['login', 'logout', 'failed_login']),
        ];
    }
}
