<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Program Studi '.fake()->unique()->words(2, true),
            'degree' => fake()->randomElement(StudyProgram::DEGREES),
            'faculty' => 'Fakultas '.fake()->word(),
            'accreditation' => fake()->randomElement(['Unggul', 'Baik Sekali', 'Baik']),
            'head_name' => fake()->name(),
            'description' => fake()->paragraph(),
        ];
    }
}
