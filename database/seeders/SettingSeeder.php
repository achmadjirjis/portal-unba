<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Support\SiteSettings;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $values = array_merge(SiteSettings::DEFAULTS, [
            'hero_image' => SeedImage::put('hero-kampus.jpg', 'settings'),
            'rector_message' => implode("\n\n", [
                "Assalamu'alaikum warahmatullahi wabarakatuh, salam sejahtera bagi kita semua.",
                'Selamat datang di portal resmi Universitas Negeri Banua. Portal ini kami hadirkan sebagai pintu informasi yang terbuka bagi calon mahasiswa, mahasiswa, orang tua, mitra, dan masyarakat luas.',
                'Sebagai universitas negeri di jantung Kalimantan Selatan, UNBA berkomitmen menghadirkan pendidikan tinggi yang bermutu, riset yang menjawab persoalan daerah seperti pengelolaan sungai dan lahan basah, serta pengabdian yang menguatkan ekonomi masyarakat Banua.',
                'Kami mengajak seluruh civitas academica untuk memanfaatkan kalender akademik, berita, dan pengumuman di portal ini agar setiap kegiatan perkuliahan berjalan tertib dan tepat waktu.',
                'Mari bersama membangun generasi cerdas untuk Banua dan Indonesia.',
            ]),
            'mission' => implode("\n", [
                'Menyelenggarakan pendidikan tinggi yang bermutu, inklusif, dan relevan dengan kebutuhan pembangunan daerah.',
                'Mengembangkan penelitian inovatif di bidang sains, teknologi, dan sosial berbasis kearifan lokal lahan basah.',
                'Melaksanakan pengabdian kepada masyarakat yang berdampak pada kesejahteraan warga Banua.',
                'Membangun tata kelola universitas yang transparan, akuntabel, dan berbasis teknologi informasi.',
                'Memperluas kerja sama dengan pemerintah, industri, dan perguruan tinggi di dalam dan luar negeri.',
            ]),
        ]);

        Setting::putMany($values);
    }
}
