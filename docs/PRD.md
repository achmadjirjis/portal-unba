# PRD — Portal Universitas Negeri Banua (UNBA)

| Atribut | Keterangan |
|---|---|
| Dokumen | Product Requirements Document (PRD) |
| Proyek | Project 1 — Universitas negeri: **Kalender akademik dengan filter semester** |
| Mata kuliah | WEB (UAS praktik berbasis project) — Dosen: Arifin Noor Asyikin |
| Penyusun | Achmad Jirjis Aftirilla — NIM C050425001 — Absen 1 — SIKC-3A |
| Program studi | D4 Sistem Informasi Kota Cerdas, Politeknik Negeri Banjarmasin |
| Versi | 1.0 (21 Desember 2026) |
| Stack | Laravel 13, Blade, Tailwind CSS 4, Alpine.js 3, MySQL (lokal) → PostgreSQL Supabase + Vercel (online) |

> Universitas Negeri Banua adalah **institusi fiktif** untuk keperluan ujian. Seluruh nama, alamat, dan data di portal adalah data contoh.

---

## 1. Ringkasan produk

Portal resmi Universitas Negeri Banua (UNBA) adalah situs web institusi yang menjadi pintu informasi bagi calon mahasiswa, mahasiswa, dosen, dan masyarakat. Portal memuat profil kampus (sambutan rektor, visi-misi), berita, pengumuman, program studi, fasilitas, dan **kalender akademik yang dapat difilter per tahun akademik dan semester** sebagai modul khusus. Konten dikelola melalui panel admin dengan dua peran: **admin** dan **editor**.

## 2. Latar belakang dan tujuan

**Masalah.** Informasi jadwal akademik (registrasi, perkuliahan, UTS/UAS, libur, wisuda) biasanya tersebar di berkas PDF dan media sosial sehingga sulit dicari, cepat usang, dan tidak bisa difilter.

**Tujuan.**
1. Menyediakan satu portal publik yang rapi dan responsif (360 px s.d. 1366 px).
2. Menyajikan kalender akademik terstruktur yang bisa difilter **tahun akademik**, **semester** (ganjil/genap/pendek), dan **kategori kegiatan**.
3. Memudahkan staf humas/akademik memperbarui konten tanpa menyentuh kode.
4. Berjalan online (Vercel + Supabase) dengan basis data PostgreSQL dan penyimpanan gambar di Supabase Storage.

**Indikator keberhasilan.** Pengunjung dapat menemukan jadwal UAS semester berjalan dalam ≤ 2 klik dari beranda; editor dapat menambah agenda baru dalam < 1 menit; seluruh halaman lolos uji tampilan pada 360 px dan 1366 px.

## 3. Pengguna dan peran

| Peran | Deskripsi | Akses |
|---|---|---|
| Pengunjung (guest) | Calon mahasiswa, mahasiswa, orang tua, masyarakat | Semua halaman publik, tanpa login |
| Editor | Staf humas/akademik | Login; kelola **Berita, Pengumuman, Kalender Akademik** |
| Admin | Pengelola sistem | Login; **semua modul**, termasuk Program Studi, Fasilitas, Pengaturan Situs, dan Manajemen Pengguna |

## 4. Fitur publik

| Kode | Fitur | Deskripsi | Prioritas |
|---|---|---|---|
| P-01 | Hero | Judul, subjudul, gambar latar, tombol "Lihat Kalender Akademik" dan "Program Studi" | Wajib |
| P-02 | Sambutan rektor | Foto/inisial, nama, jabatan, kutipan sambutan; versi lengkap di halaman Profil | Wajib |
| P-03 | Statistik singkat | Jumlah program studi (dari data), mahasiswa, dosen, mitra (dari pengaturan) | Wajib |
| P-04 | Agenda akademik terdekat | 4 agenda yang sedang/akan berlangsung pada beranda | Wajib |
| P-05 | Berita | Daftar berpaginasi (9/halaman) + pencarian judul; detail berita via slug | Wajib |
| P-06 | Pengumuman | Daftar berpaginasi (10/halaman), penanda "Penting"; detail via slug | Wajib |
| P-07 | Visi-misi | Ringkas di beranda, lengkap di halaman Profil | Wajib |
| P-08 | Program studi | Daftar dengan filter jenjang (D3/D4/S1/S2/S3); detail via slug | Wajib |
| P-09 | Fasilitas | Kartu fasilitas dengan detail (modal Alpine.js) | Wajib |
| P-10 | Footer | Alamat, kontak, tautan cepat, keterangan situs fiktif | Wajib |
| **P-11** | **Kalender akademik (modul khusus)** | Lihat bagian 6 | **Wajib — pembeda** |
| P-12 | Navigasi responsif | Menu hamburger (Alpine.js) di layar < 1024 px | Wajib |

## 5. Fitur admin

| Kode | Fitur | Admin | Editor |
|---|---|:---:|:---:|
| A-01 | Login, logout, pembatasan percobaan login (5×/menit) | ✓ | ✓ |
| A-02 | Dasbor: ringkasan jumlah konten, agenda terdekat, berita terbaru | ✓ | ✓ |
| A-03 | CRUD Kalender Akademik (cari, filter tahun & semester, paginasi) | ✓ | ✓ |
| A-04 | CRUD Berita (unggah gambar, terbit/draf, tanggal terbit) | ✓ | ✓ |
| A-05 | CRUD Pengumuman (penanda penting, terbit/draf) | ✓ | ✓ |
| A-06 | CRUD Program Studi (unggah gambar) | ✓ | ✗ (403) |
| A-07 | CRUD Fasilitas (unggah gambar, urutan tampil) | ✓ | ✗ (403) |
| A-08 | Pengaturan situs: identitas, hero, sambutan, visi-misi, kontak, statistik | ✓ | ✗ (403) |
| A-09 | Manajemen pengguna: tambah/ubah/hapus akun, atur peran | ✓ | ✗ (403) |

Aturan tambahan: admin tidak dapat menghapus akunnya sendiri dan tidak dapat mengubah perannya sendiri (mencegah sistem tanpa admin).

## 6. Modul khusus: Kalender Akademik dengan filter semester

### 6.1 Cerita pengguna
1. *Sebagai mahasiswa*, saya ingin memilih tahun akademik dan semester agar hanya melihat jadwal yang relevan.
2. *Sebagai mahasiswa*, saya ingin menyaring kategori (mis. Ujian) agar cepat menemukan jadwal UAS.
3. *Sebagai pengunjung*, saya ingin tahu status agenda (akan datang, berlangsung, selesai).
4. *Sebagai editor*, saya ingin menambah, mengubah, dan menghapus agenda dengan validasi tanggal.

### 6.2 Perilaku halaman publik `/kalender-akademik`
- **Filter tahun akademik** (`?tahun=2026/2027`): pilihan diambil dari data agenda yang terbit; bawaan = tahun akademik berjalan.
- **Filter semester** (`?semester=ganjil|genap|pendek|semua`): tampil sebagai tab; bawaan = semester berjalan.
  Aturan semester berjalan: Agustus–Januari = Ganjil, Februari–Juli = Genap; tahun akademik dimulai Agustus.
- **Filter kategori** (`?kategori=`): Perkuliahan, Ujian, Registrasi, Libur, Wisuda, Kegiatan.
- Hasil diurutkan menurut tanggal mulai, **dikelompokkan per bulan**, berpaginasi 12 agenda/halaman, filter tetap terbawa saat pindah halaman.
- Tiap agenda menampilkan tanggal (rentang), kategori (warna berbeda), lokasi, status (Akan datang / Berlangsung / Selesai), dan tombol detail (Alpine.js `x-collapse`).
- Ringkasan jumlah agenda per kategori untuk filter aktif.
- Filter tetap berfungsi tanpa JavaScript (form GET); Alpine.js hanya mempercepat (auto-submit saat pilihan berubah).
- Detail agenda: `/kalender-akademik/{slug}`.

### 6.3 Data `academic_events`
| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint PK | — |
| title | varchar(150) | wajib |
| slug | varchar unik | dibuat otomatis dari judul, unik |
| category | varchar(30) | wajib; salah satu kategori di atas |
| semester | varchar(10) | wajib; `ganjil`, `genap`, `pendek` |
| academic_year | varchar(9) | wajib; format `YYYY/YYYY`, tahun kedua = tahun pertama + 1 |
| start_date | date | wajib |
| end_date | date null | ≥ start_date; kosong = satu hari |
| location | varchar(150) null | — |
| description | text null | — |
| is_published | boolean | bawaan `true` |
| user_id | FK users null | pembuat; `null` bila pengguna dihapus |

## 7. Data dan relasi

Tabel utama (selain `users`): **academic_events, news, announcements, study_programs, facilities, settings** (6 tabel).

| Tabel | Kolom penting | Relasi |
|---|---|---|
| users | name, email (unik), password, role (`admin`/`editor`) | 1–N ke news, announcements, academic_events |
| news | title, slug (unik), excerpt, body, image_path, is_published, published_at | N–1 users |
| announcements | title, slug (unik), body, is_important, is_published, published_at | N–1 users |
| study_programs | name, slug (unik), degree, faculty, accreditation, head_name, description, image_path | — |
| facilities | name, slug (unik), description, image_path, sort_order | — |
| settings | key (unik), value | — (pasangan kunci–nilai pengaturan situs) |

Gambar disimpan di disk `uploads` yang dapat diganti lewat `.env`: `public` (lokal) atau `supabase` (Supabase Storage, S3-compatible).

## 8. Halaman dan rute

| Rute | Halaman |
|---|---|
| `/` | Beranda |
| `/profil` | Sambutan lengkap, visi-misi, kontak |
| `/berita`, `/berita/{slug}` | Daftar & detail berita |
| `/pengumuman`, `/pengumuman/{slug}` | Daftar & detail pengumuman |
| `/kalender-akademik`, `/kalender-akademik/{slug}` | Modul khusus |
| `/program-studi`, `/program-studi/{slug}` | Daftar & detail prodi |
| `/fasilitas` | Fasilitas kampus |
| `/login` | Login admin/editor |
| `/admin/...` | Panel admin (dasbor dan CRUD) |

## 9. Kebutuhan non-fungsional
1. **Responsif**: rapi pada lebar 360 px (ponsel) dan 1366 px (laptop); tidak ada gulir horizontal.
2. **Keamanan**: validasi di server (Form Request), CSRF, password di-hash (bcrypt), pembatasan login, otorisasi peran via middleware, `.env`/API key tidak masuk Git, Data API Supabase dinonaktifkan.
3. **Kinerja**: daftar memakai paginasi; gambar dibatasi 2 MB (jpg/png/webp).
4. **Aksesibilitas**: kontras warna memadai, label form, teks alternatif gambar, navigasi keyboard.
5. **Bahasa**: antarmuka dan pesan validasi berbahasa Indonesia; tanggal format Indonesia.
6. **Portabilitas DB**: migration berjalan di MySQL, SQLite (test), dan PostgreSQL.

## 10. Teknologi dan alur kerja
- Desain: Google Stitch (prompt di `docs/prompt-desain.md`, hasil ekspor di `design/` via MCP Stitch di Antigravity IDE).
- Pengembangan: OpenCode + Antigravity IDE dengan aturan agen di `AGENTS.md`; prompt di `docs/prompt-frontend.md` dan `docs/prompt-backend.md`.
- Lokal: Laravel 13 + MySQL; test: PHPUnit (SQLite in-memory).
- Online: PostgreSQL Supabase (connection pooler), Supabase Storage (bucket `uploads`), Vercel (runtime `vercel-php`).

## 11. Kriteria selesai (Definition of Done)
- [ ] Semua halaman publik pada bagian 8 tampil dengan data seeder, tanpa error.
- [ ] Kalender akademik dapat difilter tahun, semester, dan kategori; filter terbawa saat paginasi.
- [ ] Login berfungsi; percobaan gagal ke-6 dalam 1 menit ditolak.
- [ ] Admin dapat CRUD semua modul; editor hanya Berita, Pengumuman, Kalender Akademik.
- [ ] Editor menerima **403** pada `/admin/users`, `/admin/settings`, `/admin/study-programs`, `/admin/facilities`.
- [ ] Validasi server menolak data tidak valid (mis. tanggal selesai < tanggal mulai) dengan pesan berbahasa Indonesia.
- [ ] Slug unik pada konten publik (judul sama → `judul-2`).
- [ ] Minimal 5 feature test lulus (`php artisan test`), termasuk uji 403 editor.
- [ ] Tampilan rapi pada 360 px dan 1366 px.
- [ ] Migration + seeder berjalan di PostgreSQL Supabase; tabel terlihat di Table Editor; Data API nonaktif.
- [ ] Gambar unggahan tersimpan di Supabase Storage.
- [ ] Aplikasi online di Vercel; fitur publik dan admin dapat diuji dari internet.

## 12. Di luar cakupan
Pendaftaran mahasiswa baru, SIAKAD/KRS, multi-bahasa, komentar publik, notifikasi email.

## 13. Akun uji
Akun dibuat oleh seeder dari variabel `.env` (`ADMIN_EMAIL`, `ADMIN_PASSWORD`, `EDITOR_EMAIL`, `EDITOR_PASSWORD`). Untuk versi online, kata sandi diganti dan **dikirim terpisah** ke dosen, tidak ditulis di repositori.
