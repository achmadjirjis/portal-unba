<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Fasilitas '.fake()->unique()->words(2, true),
            'description' => fake()->paragraph(),
            'sort_order' => fake()->numberBetween(1, 20),
        ];
    }
}
