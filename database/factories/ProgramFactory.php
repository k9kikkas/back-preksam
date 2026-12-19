<?php

namespace Database\Factories;

use App\Models\Program;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Program>
 */
class ProgramFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'description' => fake()->paragraph(),
            'images' => null,
            'date' => fake()->date(),
            'duration' => '2 tundi',
            'age_restriction' => '6+',
            'price' => fake()->randomFloat(2, 0, 100),
        ];
    }
}
