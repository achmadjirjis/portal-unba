<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            ['S1', 'Sistem Informasi', 'Fakultas Teknik dan Ilmu Komputer', 'Unggul', 'Dr. Rina Kartikasari, M.Kom.', 'prodi-teknologi.jpg',
                'Mencetak analis dan pengembang sistem informasi yang mampu merancang layanan digital pemerintahan, bisnis, dan kota cerdas.'],
            ['S1', 'Teknik Sipil', 'Fakultas Teknik dan Ilmu Komputer', 'Baik Sekali', 'Ir. Hendra Saputra, M.T.', 'prodi-teknik.jpg',
                'Fokus pada perencanaan infrastruktur di wilayah lahan basah, jembatan, dan pengendalian banjir perkotaan.'],
            ['D4', 'Teknologi Rekayasa Perangkat Lunak', 'Fakultas Vokasi', 'Baik Sekali', 'Muhammad Rizky Ananda, M.Kom.', null,
                'Program sarjana terapan yang menekankan praktik pengembangan aplikasi web dan mobile bersama mitra industri.'],
            ['S1', 'Manajemen', 'Fakultas Ekonomi dan Bisnis', 'Unggul', 'Dr. Siti Nurhaliza, S.E., M.M.', 'prodi-ekonomi.jpg',
                'Membekali mahasiswa dengan kemampuan manajemen, kewirausahaan, dan pemasaran digital untuk UMKM daerah.'],
            ['S1', 'Ilmu Hukum', 'Fakultas Hukum', 'Baik Sekali', 'Dr. Fahrul Razi, S.H., M.H.', null,
                'Mendalami hukum tata negara, hukum lingkungan, dan hukum adat Banjar dengan klinik bantuan hukum mahasiswa.'],
            ['S1', 'Pendidikan Matematika', 'Fakultas Keguruan dan Ilmu Pendidikan', 'Unggul', 'Dr. Nur Aisyah, M.Pd.', null,
                'Menyiapkan guru matematika profesional yang menguasai pembelajaran berbasis teknologi.'],
            ['S1', 'Agroteknologi', 'Fakultas Pertanian', 'Baik', 'Dr. Ir. Bambang Setiawan, M.P.', 'prodi-pertanian.jpg',
                'Mengembangkan teknologi budidaya tanaman di lahan rawa dan pertanian berkelanjutan.'],
            ['D3', 'Akuntansi', 'Fakultas Vokasi', 'Baik', 'Dewi Lestari, S.E., M.Ak.', null,
                'Program diploma tiga yang menghasilkan tenaga akuntansi terampil untuk sektor publik dan swasta.'],
            ['S2', 'Ilmu Lingkungan', 'Sekolah Pascasarjana', 'Baik Sekali', 'Prof. Dr. Lukman Hakim, M.Sc.', null,
                'Program magister yang mengkaji pengelolaan sumber daya alam, sungai, dan perubahan iklim di Kalimantan.'],
        ];

        foreach ($programs as [$degree, $name, $faculty, $accreditation, $head, $image, $description]) {
            StudyProgram::query()->updateOrCreate(
                ['name' => $name, 'degree' => $degree],
                [
                    'faculty' => $faculty,
                    'accreditation' => $accreditation,
                    'head_name' => $head,
                    'description' => $description,
                    'image_path' => $image ? SeedImage::put($image, 'study-programs') : null,
                ],
            );
        }
    }
}
