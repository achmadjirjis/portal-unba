<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::query()->where('role', User::ROLE_EDITOR)->value('id')
            ?? User::query()->value('id');

        $items = [
            ['Jadwal Ujian Akhir Semester Ganjil 2026/2027', true, 1,
                'Ujian Akhir Semester (UAS) Ganjil dilaksanakan pada 4–15 Januari 2027. Jadwal per mata kuliah dapat dilihat di SIAKAD dan kalender akademik. Mahasiswa wajib membawa kartu ujian dan hadir 15 menit sebelum ujian dimulai.'],
            ['Batas Akhir Pembayaran UKT Semester Genap 2026/2027', true, 3,
                'Pembayaran Uang Kuliah Tunggal (UKT) semester genap dibuka 25 Januari sampai 5 Februari 2027 melalui bank mitra. Mahasiswa yang terlambat membayar tidak dapat mengisi KRS.'],
            ['Libur Hari Natal dan Tahun Baru 2027', false, 4,
                'Kegiatan akademik dan layanan administrasi diliburkan pada 24–26 Desember 2026 dan 1 Januari 2027. Layanan kembali normal pada 28 Desember 2026 dan 4 Januari 2027.'],
            ['Pendaftaran Beasiswa Prestasi Banua 2027', true, 6,
                'Beasiswa Prestasi Banua dibuka bagi mahasiswa aktif dengan IPK minimal 3,50. Berkas diunggah melalui laman kemahasiswaan paling lambat 15 Januari 2027.'],
            ['Pemeliharaan Sistem Informasi Akademik 27 Desember 2026', false, 7,
                'SIAKAD tidak dapat diakses pada Minggu, 27 Desember 2026 pukul 00.00–06.00 WITA karena pemeliharaan server. Mohon maaf atas ketidaknyamanannya.'],
            ['Pengisian Kartu Rencana Studi (KRS) Semester Genap', false, 10,
                'Pengisian KRS semester genap dilakukan pada 1–12 Februari 2027 setelah berkonsultasi dengan dosen pembimbing akademik.'],
            ['Pendaftaran Wisuda Periode II Tahun Akademik 2026/2027', false, 14,
                'Mahasiswa yang telah dinyatakan lulus sidang dapat mendaftar wisuda periode II hingga 30 Mei 2027 melalui bagian akademik fakultas.'],
            ['Survei Kepuasan Layanan Akademik', false, 20,
                'Mahasiswa diminta mengisi survei kepuasan layanan akademik semester ganjil. Masukan Anda membantu peningkatan mutu layanan kampus.'],
        ];

        foreach ($items as [$title, $important, $daysAgo, $body]) {
            Announcement::query()->updateOrCreate(
                ['title' => $title],
                [
                    'body' => $body,
                    'is_important' => $important,
                    'is_published' => true,
                    'published_at' => now()->subDays($daysAgo)->setTime(8, 0),
                    'user_id' => $authorId,
                ],
            );
        }
    }
}
