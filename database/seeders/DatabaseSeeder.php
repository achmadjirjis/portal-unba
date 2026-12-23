<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Menjalankan semua seeder data contoh.
 * Catatan: model events TIDAK dimatikan karena slug dibuat lewat event "saving".
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            SettingSeeder::class,
            StudyProgramSeeder::class,
            FacilitySeeder::class,
            NewsSeeder::class,
            AnnouncementSeeder::class,
            AcademicEventSeeder::class,
        ]);
    }
}
