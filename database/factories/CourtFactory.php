<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Builds fake Court rows for seeding and testing.
 *
 * @extends Factory<\App\Models\Court>
 */
class CourtFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'        => 'Court ' . fake()->unique()->numberBetween(1, 100),
            'sport'       => fake()->randomElement(['basketball', 'badminton', 'volleyball', 'tennis']),
            'description' => fake()->paragraph(),
            'status'      => fake()->randomElement(['available', 'maintenance', 'closed']),
            // Creates a user for the court unless one is supplied
            'user_id'     => User::factory(),
        ];
    }
}