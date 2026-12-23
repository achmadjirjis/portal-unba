<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            ['Perpustakaan Pusat', 'fasilitas-perpustakaan.jpg', 'Koleksi lebih dari 85.000 judul buku, jurnal elektronik, ruang diskusi, dan area baca 24 jam pada masa ujian.'],
            ['Laboratorium Komputer Terpadu', 'fasilitas-laboratorium.jpg', 'Enam ruang laboratorium dengan 240 komputer, jaringan serat optik, dan perangkat IoT untuk praktikum kota cerdas.'],
            ['Auditorium Utama', 'fasilitas-auditorium.jpg', 'Gedung serbaguna berkapasitas 1.500 orang untuk wisuda, seminar nasional, dan pertunjukan seni.'],
            ['Gelanggang Olahraga', 'fasilitas-olahraga.jpg', 'Lapangan futsal, bulu tangkis, basket, dan lintasan lari yang terbuka bagi mahasiswa dan masyarakat.'],
            ['Masjid Kampus Al-Ilmu', null, 'Masjid berkapasitas 2.000 jemaah yang juga menjadi pusat kajian dan kegiatan sosial mahasiswa.'],
            ['Klinik Kesehatan Kampus', null, 'Layanan pemeriksaan kesehatan umum, konseling, dan pertolongan pertama bagi civitas academica.'],
        ];

        foreach ($facilities as $index => [$name, $image, $description]) {
            Facility::query()->updateOrCreate(
                ['name' => $name],
                [
                    'description' => $description,
                    'sort_order' => $index + 1,
                    'image_path' => $image ? SeedImage::put($image, 'facilities') : null,
                ],
            );
        }
    }
}
