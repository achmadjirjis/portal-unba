<?php

namespace Database\Seeders;

use App\Models\AcademicEvent;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Data contoh modul khusus: kalender akademik dua tahun akademik
 * (2025/2026 dan 2026/2027) untuk semester ganjil, genap, dan pendek.
 */
class AcademicEventSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::query()->where('role', User::ROLE_ADMIN)->value('id');

        // [judul, kategori, semester, tahun akademik, mulai, selesai, lokasi, deskripsi, terbit]
        $events = [
            // ===== 2026/2027 Ganjil =====
            ['Registrasi dan Pembayaran UKT Semester Ganjil', 'registrasi', 'ganjil', '2026/2027', '2026-08-03', '2026-08-14', 'Daring (SIAKAD) dan bank mitra', 'Mahasiswa lama melakukan pembayaran UKT dan registrasi ulang sebelum pengisian KRS.'],
            ['Pengisian Kartu Rencana Studi (KRS) Ganjil', 'registrasi', 'ganjil', '2026/2027', '2026-08-10', '2026-08-21', 'Daring (SIAKAD)', 'KRS diisi setelah berkonsultasi dengan dosen pembimbing akademik.'],
            ['Pengenalan Kehidupan Kampus Mahasiswa Baru (PKKMB)', 'kegiatan', 'ganjil', '2026/2027', '2026-08-24', '2026-08-27', 'Auditorium Utama', 'Orientasi akademik, budaya kampus, dan layanan kemahasiswaan bagi mahasiswa baru.'],
            ['Masa Perkuliahan Semester Ganjil', 'perkuliahan', 'ganjil', '2026/2027', '2026-08-31', '2026-12-18', 'Seluruh fakultas', 'Perkuliahan tatap muka dan daring berlangsung selama 16 pertemuan.'],
            ['Batas Akhir Perubahan KRS Ganjil', 'registrasi', 'ganjil', '2026/2027', '2026-09-11', null, 'Daring (SIAKAD)', 'Hari terakhir menambah atau membatalkan mata kuliah.'],
            ['Ujian Tengah Semester (UTS) Ganjil', 'ujian', 'ganjil', '2026/2027', '2026-10-19', '2026-10-30', 'Gedung Kuliah Bersama', 'Jadwal ujian per mata kuliah diumumkan oleh masing-masing program studi.'],
            ['Dies Natalis ke-45 Universitas Negeri Banua', 'kegiatan', 'ganjil', '2026/2027', '2026-11-16', '2026-11-21', 'Kampus Utama UNBA', 'Rangkaian festival budaya Banjar, seminar nasional, dan bakti sosial.'],
            ['Wisuda Periode I Tahun Akademik 2026/2027', 'wisuda', 'ganjil', '2026/2027', '2026-11-28', null, 'Auditorium Utama', 'Sidang terbuka senat untuk wisudawan diploma, sarjana, magister, dan doktor.'],
            ['Minggu Tenang Menjelang UAS', 'perkuliahan', 'ganjil', '2026/2027', '2026-12-21', '2026-12-23', 'Seluruh fakultas', 'Tidak ada perkuliahan; mahasiswa mempersiapkan ujian akhir semester.'],
            ['Libur Hari Natal dan Cuti Bersama', 'libur', 'ganjil', '2026/2027', '2026-12-24', '2026-12-26', null, 'Kegiatan akademik dan layanan administrasi diliburkan.'],
            ['Libur Tahun Baru 2027', 'libur', 'ganjil', '2026/2027', '2027-01-01', null, null, 'Hari libur nasional.'],
            ['Ujian Akhir Semester (UAS) Ganjil', 'ujian', 'ganjil', '2026/2027', '2027-01-04', '2027-01-15', 'Gedung Kuliah Bersama', 'Mahasiswa wajib membawa kartu ujian dan hadir 15 menit sebelum ujian.'],
            ['Batas Akhir Pengisian Nilai Semester Ganjil', 'kegiatan', 'ganjil', '2026/2027', '2027-01-22', null, 'Daring (SIAKAD)', 'Dosen mengunggah nilai akhir paling lambat pukul 23.59 WITA.'],
            ['Libur Antarsemester Ganjil', 'libur', 'ganjil', '2026/2027', '2027-01-25', '2027-02-05', null, 'Masa libur sebelum semester genap dimulai.'],
            ['Rapat Persiapan Akreditasi Program Studi (internal)', 'kegiatan', 'ganjil', '2026/2027', '2026-12-28', null, 'Ruang Rapat Rektorat', 'Agenda internal, belum diterbitkan.', false],

            // ===== 2026/2027 Genap =====
            ['Registrasi dan Pembayaran UKT Semester Genap', 'registrasi', 'genap', '2026/2027', '2027-01-25', '2027-02-05', 'Daring (SIAKAD) dan bank mitra', 'Pembayaran UKT dan registrasi ulang semester genap.'],
            ['Pengisian Kartu Rencana Studi (KRS) Genap', 'registrasi', 'genap', '2026/2027', '2027-02-01', '2027-02-12', 'Daring (SIAKAD)', 'KRS diisi setelah persetujuan dosen pembimbing akademik.'],
            ['Masa Perkuliahan Semester Genap', 'perkuliahan', 'genap', '2026/2027', '2027-02-15', '2027-06-04', 'Seluruh fakultas', 'Perkuliahan semester genap selama 16 pertemuan.'],
            ['Libur Hari Raya Idulfitri 1448 H', 'libur', 'genap', '2026/2027', '2027-03-08', '2027-03-12', null, 'Libur dan cuti bersama Idulfitri (tanggal mengikuti ketetapan pemerintah).'],
            ['Ujian Tengah Semester (UTS) Genap', 'ujian', 'genap', '2026/2027', '2027-04-05', '2027-04-16', 'Gedung Kuliah Bersama', 'Pelaksanaan UTS semester genap.'],
            ['Pekan Ilmiah Mahasiswa', 'kegiatan', 'genap', '2026/2027', '2027-05-03', '2027-05-07', 'Kampus Utama UNBA', 'Lomba karya tulis, poster ilmiah, dan pameran inovasi mahasiswa.'],
            ['Libur Hari Raya Iduladha 1448 H', 'libur', 'genap', '2026/2027', '2027-05-17', null, null, 'Tanggal mengikuti ketetapan pemerintah.'],
            ['Ujian Akhir Semester (UAS) Genap', 'ujian', 'genap', '2026/2027', '2027-06-07', '2027-06-18', 'Gedung Kuliah Bersama', 'Pelaksanaan UAS semester genap.'],
            ['Wisuda Periode II Tahun Akademik 2026/2027', 'wisuda', 'genap', '2026/2027', '2027-07-10', null, 'Auditorium Utama', 'Sidang terbuka senat wisuda periode II.'],

            // ===== 2026/2027 Pendek =====
            ['Pendaftaran Semester Pendek', 'registrasi', 'pendek', '2026/2027', '2027-06-28', '2027-07-02', 'Daring (SIAKAD)', 'Untuk perbaikan nilai atau percepatan studi, maksimal 9 SKS.'],
            ['Perkuliahan Semester Pendek', 'perkuliahan', 'pendek', '2026/2027', '2027-07-05', '2027-08-06', 'Seluruh fakultas', 'Perkuliahan intensif selama lima minggu.'],
            ['Ujian Semester Pendek', 'ujian', 'pendek', '2026/2027', '2027-08-09', '2027-08-13', 'Gedung Kuliah Bersama', 'Ujian akhir mata kuliah semester pendek.'],

            // ===== 2025/2026 (arsip) =====
            ['Masa Perkuliahan Semester Ganjil', 'perkuliahan', 'ganjil', '2025/2026', '2025-09-01', '2025-12-19', 'Seluruh fakultas', 'Perkuliahan semester ganjil 2025/2026.'],
            ['Ujian Tengah Semester (UTS) Ganjil', 'ujian', 'ganjil', '2025/2026', '2025-10-20', '2025-10-31', 'Gedung Kuliah Bersama', 'UTS semester ganjil 2025/2026.'],
            ['Wisuda Periode I Tahun Akademik 2025/2026', 'wisuda', 'ganjil', '2025/2026', '2025-11-29', null, 'Auditorium Utama', 'Wisuda periode I.'],
            ['Ujian Akhir Semester (UAS) Ganjil', 'ujian', 'ganjil', '2025/2026', '2026-01-05', '2026-01-16', 'Gedung Kuliah Bersama', 'UAS semester ganjil 2025/2026.'],
            ['Masa Perkuliahan Semester Genap', 'perkuliahan', 'genap', '2025/2026', '2026-02-16', '2026-06-05', 'Seluruh fakultas', 'Perkuliahan semester genap 2025/2026.'],
            ['Libur Hari Raya Idulfitri 1447 H', 'libur', 'genap', '2025/2026', '2026-03-18', '2026-03-24', null, 'Libur dan cuti bersama Idulfitri.'],
            ['Ujian Tengah Semester (UTS) Genap', 'ujian', 'genap', '2025/2026', '2026-04-06', '2026-04-17', 'Gedung Kuliah Bersama', 'UTS semester genap 2025/2026.'],
            ['Ujian Akhir Semester (UAS) Genap', 'ujian', 'genap', '2025/2026', '2026-06-08', '2026-06-19', 'Gedung Kuliah Bersama', 'UAS semester genap 2025/2026.'],
            ['Wisuda Periode II Tahun Akademik 2025/2026', 'wisuda', 'genap', '2025/2026', '2026-07-11', null, 'Auditorium Utama', 'Wisuda periode II.'],
            ['Perkuliahan Semester Pendek', 'perkuliahan', 'pendek', '2025/2026', '2026-07-06', '2026-08-07', 'Seluruh fakultas', 'Semester pendek 2025/2026.'],
        ];

        foreach ($events as $row) {
            [$title, $category, $semester, $year, $start, $end, $location, $description] = $row;
            $published = $row[8] ?? true;

            AcademicEvent::query()->updateOrCreate(
                ['title' => $title, 'academic_year' => $year, 'semester' => $semester],
                [
                    'category' => $category,
                    'start_date' => $start,
                    'end_date' => $end,
                    'location' => $location,
                    'description' => $description,
                    'is_published' => $published,
                    'user_id' => $authorId,
                ],
            );
        }
    }
}
