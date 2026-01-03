<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // ready to create some fake data for students table
            // id, name, email, age, created_at, updated_at, date_of_birth, gender, score, user_id
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'age' => $this->faker->numberBetween(10, 25),
            'date_of_birth' => $this->faker->date('Y-m-d'),
            'gender' => $this->faker->randomElement(['m', 'f']),
            'score' => $this->faker->numberBetween(0, 100),
            'user_id' => User::inRandomOrder()->first()->id ?? User::factory(),

        ];
    }
}
