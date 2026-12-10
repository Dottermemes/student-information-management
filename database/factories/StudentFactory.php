<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\School;
/**
 * @extends Factory<Student>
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
            'name' => fake()->name(),
            'grade' => fake()->numberBetween(0, 100), 
            'info' => fake()->realText(500),
            'school_id' => School::inRandomOrder()->value('id') ?? School::factory(),
        ];
    }
}
