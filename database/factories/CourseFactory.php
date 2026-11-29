<?php

namespace Database\Factories;

use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'code' => fake()->unique()->bothify('CRS-####'),
            'diescription' => fake()->paragraph(),
            'teacher_id' => Teacher::factory(),
        ];
    }
}
