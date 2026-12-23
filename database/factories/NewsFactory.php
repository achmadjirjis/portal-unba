<?php

namespace Database\Factories;

use App\Models\News;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<News>
 */
class NewsFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => 'Berita '.fake()->unique()->sentence(5),
            'excerpt' => fake()->sentence(15),
            'body' => implode("\n\n", fake()->paragraphs(3)),
            'is_published' => true,
            'published_at' => fake()->dateTimeBetween('-2 months', '-1 day'),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }
}
