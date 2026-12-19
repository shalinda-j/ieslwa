<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MemberApplication>
 */
class MemberApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'applicant_name' => $this->faker->name(),
            'applicant_email' => $this->faker->unique()->safeEmail(),
            'applicant_phone' => $this->faker->phoneNumber(),
            'status' => 'PENDING_EMAIL_VERIFICATION',
            'email_verification_token' => Str::random(60),
            'email_verified_at' => null,
            'membership_type' => $this->faker->randomElement(['Member', 'Associate Member', 'Fellow', 'Student Member']),
            'qualifications' => $this->faker->randomElement(['BSc Engineering', 'MSc Engineering', 'PhD Engineering']),
            'experience' => $this->faker->numberBetween(5, 30).' years of engineering experience',
            'approved_by' => null,
            'approved_at' => null,
            'approval_notes' => null,
            'cancelled_at' => null,
            'cancelled_by' => null,
            'cancellation_reason' => null,
            'rejection_reason' => null,
        ];
    }

    /**
     * Indicate that the application has verified email.
     */
    public function emailVerified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => now(),
            'status' => 'PENDING_SECRETARY_APPROVAL',
        ]);
    }

    /**
     * Indicate that the application is approved.
     */
    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'APPROVED',
            'approved_at' => now(),
            'approved_by' => \App\Models\User::factory(),
        ]);
    }

    /**
     * Indicate that the application is rejected.
     */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'REJECTED',
            'rejection_reason' => $this->faker->sentence(),
        ]);
    }

    /**
     * Indicate that the application is cancelled.
     */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'CANCELLED',
            'cancelled_at' => now(),
            'cancelled_by' => \App\Models\User::factory(),
            'cancellation_reason' => 'Applicant requested cancellation',
        ]);
    }
}
