<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ChatbotConversation>
 */
class ChatbotConversationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => null,
            'session_id' => Str::uuid()->toString(),
            'message' => $this->faker->sentence(),
            'response' => $this->faker->paragraph(),
            'model' => 'gpt-3.5-turbo',
            'tokens_used' => $this->faker->numberBetween(10, 100),
        ];
    }

    public function forUser(User $user): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => $user->id,
        ]);
    }
}
