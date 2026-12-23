<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\User;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::query()->where('role', User::ROLE_EDITOR)->value('id')
            ?? User::query()->value('id');

        $items = [
            ['UNBA Raih Akreditasi Institusi Unggul untuk Kedua Kalinya', 'berita-akreditasi.jpg', 2,
                'Badan akreditasi menetapkan Universitas Negeri Banua kembali meraih peringkat Unggul untuk periode lima tahun ke depan.',
                'Penilaian mencakup tata kelola, mutu lulusan, penelitian, dan kerja sama. Tim asesor menyoroti sistem penjaminan mutu internal yang berjalan konsisten di seluruh fakultas.'],
            ['Mahasiswa Sistem Informasi Juara Hackathon Kota Cerdas Kalimantan 2026', 'berita-hackathon.jpg', 5,
                'Tim mahasiswa Sistem Informasi UNBA meraih juara pertama dengan aplikasi pemantau genangan air berbasis laporan warga.',
                'Aplikasi tersebut menggabungkan peta interaktif, notifikasi, dan dasbor untuk pemerintah kota. Juri menilai solusi ini siap diuji coba di tingkat kelurahan.'],
            ['Wisuda Periode I Tahun Akademik 2026/2027 Lepas 1.280 Lulusan', 'berita-wisuda.jpg', 23,
                'Sebanyak 1.280 lulusan dari diploma hingga doktor resmi dikukuhkan dalam sidang terbuka senat di Auditorium Utama.',
                'Rektor berpesan agar para lulusan terus belajar dan membawa nama baik almamater. Wisudawan terbaik berasal dari Program Studi Pendidikan Matematika dengan IPK 3,97.'],
            ['UNBA Teken Kerja Sama Riset Sungai dan Lahan Basah dengan Pemerintah Kota', 'berita-kerjasama.jpg', 9,
                'Kerja sama ini mencakup pemetaan kualitas air sungai, pengelolaan sampah, dan pengembangan wisata sungai berkelanjutan.',
                'Para peneliti lintas fakultas akan melibatkan mahasiswa melalui program magang dan kuliah kerja nyata tematik selama tiga tahun.'],
            ['Pelatihan Literasi Digital untuk Pelaku UMKM Pasar Terapung', 'berita-umkm.jpg', 12,
                'Dosen dan mahasiswa Manajemen mendampingi 60 pelaku UMKM untuk memasarkan produk secara daring.',
                'Materi pelatihan meliputi foto produk, pembayaran digital, dan pencatatan keuangan sederhana menggunakan aplikasi gratis.'],
            ['Dosen Teknik Sipil Kembangkan Sensor Banjir Berbasis IoT', 'berita-riset.jpg', 15,
                'Sensor murah berbasis mikrokontroler mampu mengirim data ketinggian air setiap lima menit ke server kampus.',
                'Purwarupa sudah dipasang di tiga titik bantaran sungai dan datanya dapat dipantau publik melalui dasbor terbuka.'],
            ['Program Pertukaran Mahasiswa Merdeka Dibuka untuk Semester Genap', null, 18,
                'Mahasiswa aktif semester tiga hingga enam dapat mendaftar program pertukaran ke perguruan tinggi mitra.',
                'Pendaftaran dilakukan melalui fakultas masing-masing dengan melampirkan transkrip nilai dan surat rekomendasi dosen wali.'],
            ['Perpustakaan Pusat Kini Buka hingga Pukul 21.00', null, 21,
                'Mulai bulan ini, layanan Perpustakaan Pusat diperpanjang untuk mendukung persiapan ujian akhir semester.',
                'Mahasiswa cukup menunjukkan kartu mahasiswa digital. Ruang diskusi dapat dipesan melalui laman layanan perpustakaan.'],
            ['Tim Debat Hukum UNBA Melaju ke Tingkat Nasional', null, 27,
                'Tim debat Fakultas Hukum lolos ke babak nasional setelah menjuarai tingkat regional Kalimantan.',
                'Mosi yang diperdebatkan meliputi perlindungan data pribadi dan hukum lingkungan, dua isu yang relevan dengan pembangunan daerah.'],
            ['Festival Budaya Banjar Meriahkan Dies Natalis ke-45', null, 33,
                'Rangkaian dies natalis diisi pameran kain sasirangan, lomba madihin, dan bazar kuliner khas Banjar.',
                'Kegiatan ini terbuka untuk umum dan melibatkan lebih dari 40 unit kegiatan mahasiswa.'],
            ['Mahasiswa Agroteknologi Kembangkan Pupuk Organik dari Eceng Gondok', null, 40,
                'Eceng gondok yang selama ini dianggap gulma sungai diolah menjadi pupuk kompos bernilai jual.',
                'Inovasi ini meraih pendanaan program kreativitas mahasiswa dan mulai diproduksi bersama kelompok tani setempat.'],
            ['UNBA Gelar Seminar Nasional Transformasi Digital Pelayanan Publik', null, 46,
                'Seminar menghadirkan akademisi dan praktisi pemerintahan untuk membahas layanan publik berbasis data.',
                'Peserta juga mengikuti lokakarya perancangan layanan digital yang ramah bagi warga lanjut usia.'],
        ];

        foreach ($items as [$title, $image, $daysAgo, $excerpt, $paragraph]) {
            News::query()->updateOrCreate(
                ['title' => $title],
                [
                    'excerpt' => $excerpt,
                    'body' => implode("\n\n", [
                        $excerpt,
                        $paragraph,
                        'Universitas Negeri Banua akan terus mendorong kegiatan akademik yang berdampak langsung bagi masyarakat. Informasi lebih lanjut dapat diperoleh melalui Humas UNBA.',
                    ]),
                    'image_path' => $image ? SeedImage::put($image, 'news') : null,
                    'is_published' => true,
                    'published_at' => now()->subDays($daysAgo)->setTime(9, 0),
                    'user_id' => $authorId,
                ],
            );
        }
    }
}
