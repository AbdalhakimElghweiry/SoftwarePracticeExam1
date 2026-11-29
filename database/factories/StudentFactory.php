<?php

namespace Database\Factories;

use App\Models\Classroom;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'student_number' => fake()->unique()->numerify('STU#####'),
            'password' => 'password',
            'classroom_id' => Classroom::factory(),
        ];
    }
}
