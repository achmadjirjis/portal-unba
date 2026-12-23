<?php

namespace Database\Factories;

use App\Models\Announcement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Announcement>
 */
class AnnouncementFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => 'Pengumuman '.fake()->unique()->sentence(4),
            'body' => implode("\n\n", fake()->paragraphs(2)),
            'is_important' => fake()->boolean(25),
            'is_published' => true,
            'published_at' => fake()->dateTimeBetween('-1 month', '-1 day'),
        ];
    }
}
