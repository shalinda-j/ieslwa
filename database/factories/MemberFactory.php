<?php

namespace Database\Factories;

use App\Models\MembershipType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Member>
 */
class MemberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'membership_number' => 'IESLWA'.$this->faker->unique()->numberBetween(1000, 9999),
            'membership_type_id' => MembershipType::factory(),
            'title' => $this->faker->randomElement(['Mr.', 'Mrs.', 'Dr.', 'Prof.', 'Eng.']),
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'date_of_birth' => $this->faker->dateTimeBetween('-60 years', '-25 years')->format('Y-m-d'),
            'gender' => $this->faker->randomElement(['male', 'female']),
            'nationality' => 'Sri Lankan',
            'address' => $this->faker->address(),
            'city' => $this->faker->city(),
            'state' => $this->faker->randomElement(['Western', 'Central', 'Southern', 'Northern', 'Eastern']),
            'postal_code' => $this->faker->postcode(),
            'country' => 'Sri Lanka',
            'phone' => $this->faker->phoneNumber(),
            'mobile' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
            'qualification' => $this->faker->randomElement(['BSc Engineering', 'MSc Engineering', 'PhD Engineering']),
            'institution' => $this->faker->randomElement(['University of Moratuwa', 'University of Peradeniya', 'University of Ruhuna']),
            'year_of_graduation' => $this->faker->numberBetween(1980, 2020),
            'professional_experience' => $this->faker->numberBetween(5, 30).' years',
            'current_employer' => $this->faker->company(),
            'job_title' => $this->faker->randomElement(['Senior Engineer', 'Project Manager', 'Consultant', 'Director']),
            'application_date' => $this->faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'approval_date' => null,
            'status' => 'pending',
            'approved_by' => null,
            'notes' => null,
            'email_verified_at' => now(),
        ];
    }

    /**
     * Indicate that the member is approved.
     */
    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'approved',
            'approval_date' => $this->faker->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
            'approved_by' => User::factory(),
        ]);
    }

    /**
     * Indicate that the member is rejected.
     */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rejected',
        ]);
    }

    /**
     * Indicate that the member is pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }
}
