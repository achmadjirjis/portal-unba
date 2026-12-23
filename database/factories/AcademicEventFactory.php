<?php

namespace Database\Factories;

use App\Models\AcademicEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AcademicEvent>
 */
class AcademicEventFactory extends Factory
{
    public function definition(): array
    {
        $start = fake()->dateTimeBetween('-2 months', '+4 months');

        return [
            'title' => 'Agenda '.fake()->unique()->words(3, true),
            'category' => fake()->randomElement(array_keys(AcademicEvent::CATEGORIES)),
            'semester' => 'ganjil',
            'academic_year' => '2026/2027',
            'start_date' => $start,
            'end_date' => (clone $start)->modify('+'.fake()->numberBetween(0, 10).' days'),
            'location' => 'Kampus Utama',
            'description' => fake()->paragraph(),
            'is_published' => true,
        ];
    }

    public function semester(string $semester, string $year = '2026/2027'): static
    {
        return $this->state(fn () => ['semester' => $semester, 'academic_year' => $year]);
    }

    public function draft(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }
}
