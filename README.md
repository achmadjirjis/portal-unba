# Portal Universitas Negeri Banua (UNBA)

**UAS Praktik Web — Project 1: Universitas negeri · Kalender akademik dengan filter semester**

| | |
|---|---|
| Mahasiswa | Achmad Jirjis Aftirilla — NIM C050425001 — Absen 1 — SIKC-3A |
| Program studi | D4 Sistem Informasi Kota Cerdas, Politeknik Negeri Banjarmasin |
| Dosen | Arifin Noor Asyikin |
| Stack | Laravel 13 · Blade · Tailwind CSS 4 · Alpine.js 3 · MySQL → PostgreSQL Supabase · Vercel |

> Universitas Negeri Banua adalah institusi **fiktif**; semua data adalah data contoh.

## Fitur
- **Publik:** beranda (hero, statistik, agenda terdekat, sambutan rektor, berita, pengumuman, visi-misi, program studi, fasilitas, footer), profil, berita (cari + paginasi), pengumuman, program studi (filter jenjang), fasilitas (modal).
- **Modul khusus — Kalender Akademik:** filter **tahun akademik**, **semester** (ganjil/genap/pendek/semua), dan **kategori**; bawaan = semester berjalan; dikelompokkan per bulan; status *akan datang / berlangsung / selesai*; paginasi yang membawa filter; detail agenda.
- **Admin:** login dengan pembatasan percobaan, dasbor, CRUD Kalender Akademik, Berita (gambar), Pengumuman, Program Studi, Fasilitas, Pengaturan Situs, Manajemen Pengguna.
- **Peran:** `admin` (semua modul) dan `editor` (Kalender Akademik, Berita, Pengumuman). Editor yang membuka modul lain → **403**.
- Validasi server (Form Request, pesan Bahasa Indonesia), slug unik otomatis, tampilan rapi di 360 px dan 1366 px.

## Menjalankan di lokal
```bash
composer install
npm install
cp .env.example .env            # Windows: copy .env.example .env
php artisan key:generate
# buat database MySQL kosong bernama portal_unba
php artisan migrate --seed
php artisan storage:link
npm run build                   # atau npm run dev
php artisan serve
```
Akun awal dibuat seeder dari `.env` (`ADMIN_EMAIL`, `ADMIN_PASSWORD`, `EDITOR_EMAIL`, `EDITOR_PASSWORD`). Bila kata sandi dikosongkan, seeder membuat kata sandi acak dan menampilkannya di terminal. Kata sandi tidak disimpan di repositori.

## Test
```bash
php artisan test     # 27 test, termasuk editor ditolak 403 di /admin/users
```

## Online (Supabase + Vercel)
1. Salin `.env.production.example` → `.env.production`, isi kredensial Supabase (Session pooler + S3 Storage).
2. `php artisan migrate:fresh --seed --env=production --force` lalu `php artisan uploads:pindah-ke-supabase --env=production`.
3. Impor repositori di Vercel (preset **Other**), isi Environment Variables sesuai `.env.production.example`, deploy.

## Dokumen
| Berkas | Isi |
|---|---|
| [`docs/PRD.md`](docs/PRD.md) | Product Requirements Document |
| [`AGENTS.md`](AGENTS.md) | Aturan untuk agen AI (OpenCode/Antigravity) |
| [`docs/prompt-desain.md`](docs/prompt-desain.md) | Prompt desain untuk Google Stitch, revisi, dan ekspor MCP |
| [`docs/prompt-frontend.md`](docs/prompt-frontend.md), [`docs/prompt-backend.md`](docs/prompt-backend.md) | Prompt pengembangan |
| [`docs/diagram.md`](docs/diagram.md) | Arsitektur, ERD, alur filter, hak akses |
| [`docs/catatan-perbaikan.md`](docs/catatan-perbaikan.md) | Catatan perbaikan kesalahan agen |
| [`libraries.txt`](libraries.txt) | Daftar pustaka |
| `docs/screenshots/` | Tangkapan layar desktop (1366 px) & mobile (360 px) |

## Struktur singkat
```
app/Http/Controllers/          publik + Admin/ + Auth/
app/Http/Middleware/           EnsureUserHasRole (alias "role")
app/Http/Requests/             validasi Admin/ dan Auth/
app/Models/                    AcademicEvent, News, Announcement, StudyProgram, Facility, Setting, User
app/Support/                   SiteSettings, Upload
database/migrations|seeders    skema portabel + data contoh (+ gambar ilustrasi)
resources/views/               components/, calendar/, news/, admin/, ...
api/index.php, vercel.json     deployment Vercel
tests/Feature/                 27 feature test
```
