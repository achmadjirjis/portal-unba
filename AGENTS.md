# AGENTS.md — Panduan untuk agen AI (OpenCode, Antigravity)

Repositori ini adalah **Portal Universitas Negeri Banua (UNBA)**, UAS Praktik Web, Project 1: *Kalender akademik dengan filter semester*.
Sumber kebenaran fitur adalah **`docs/PRD.md`**. Baca PRD sebelum menulis kode. Jika permintaan pengguna bertentangan dengan PRD, tanyakan dulu.

## 1. Stack dan versi (jangan diganti)
- PHP 8.3+, **Laravel 13**, Blade, **Tailwind CSS 4** (via `@tailwindcss/vite`), **Alpine.js 3** (+ plugin `@alpinejs/collapse`), Vite.
- Database: **MySQL** (lokal), **SQLite in-memory** (test), **PostgreSQL Supabase** (online). Tulis migration yang portabel: jangan pakai fitur khusus MySQL (enum native, `unsigned` manual, fungsi tanggal MySQL di query).
- Penyimpanan gambar: disk `uploads` (`config('filesystems.uploads')`) → `public` di lokal, `supabase` (S3-compatible) di online.
- Deployment: Vercel dengan runtime `vercel-php` (`api/index.php`, `vercel.json`).
- Jangan menambah paket Composer/NPM baru tanpa alasan jelas dan izin pengguna.

## 2. Perintah penting
```bash
composer install && npm install
cp .env.example .env && php artisan key:generate
php artisan migrate --seed          # buat tabel + data contoh
php artisan storage:link            # gambar lokal di /storage
npm run dev                         # Vite + hot reload
php artisan serve                   # http://127.0.0.1:8000
php artisan test                    # wajib hijau sebelum selesai
npm run build                       # aset produksi ke public/build
```

## 3. Struktur kode
- Model: `app/Models` — `User` (kolom `role`), `AcademicEvent`, `News`, `Announcement`, `StudyProgram`, `Facility`, `Setting`.
- Slug: trait `App\Models\Concerns\HasUniqueSlug` (slug otomatis dari judul/nama, unik, tambah `-2`, `-3`).
- Gambar: trait `App\Models\Concerns\HasImage` (`image_url`) dan helper `App\Support\Upload`. Pindah unggahan lokal ke Supabase: `php artisan uploads:pindah-ke-supabase`.
- Controller publik: `app/Http/Controllers/*`; controller admin: `app/Http/Controllers/Admin/*`.
- Validasi: **selalu** lewat Form Request di `app/Http/Requests/Admin/*` (validasi di server, pesan Bahasa Indonesia di `lang/id`).
- Hak akses: middleware alias `role` (`role:admin`, `role:admin,editor`) di `routes/web.php`. Editor **hanya** boleh Berita, Pengumuman, Kalender Akademik. Akses lain → `abort(403)`.
- View: layout komponen `resources/views/components/layouts/{public,admin}.blade.php` (dipakai sebagai `<x-layouts.public>`), halaman login `resources/views/auth/login.blade.php`, komponen di `resources/views/components` (`x-icon`, `x-event-item`, `x-admin.input`, dll.), halaman admin di `resources/views/admin/*`.
- Pengaturan situs (nama, hero, sambutan, visi-misi, kontak) dibaca dari tabel `settings` lewat `App\Support\SiteSettings` (variabel `$site` di semua view).

## 4. Konvensi
- Nama kelas, variabel, kolom DB: **bahasa Inggris**. Teks antarmuka, pesan, komentar penjelasan: **Bahasa Indonesia**.
- Rute publik berbahasa Indonesia (`/berita`, `/kalender-akademik`), rute admin berbahasa Inggris (`/admin/news`).
- Daftar wajib berpaginasi (`->paginate()->withQueryString()`), query publik wajib memakai scope `published()`.
- Gunakan route model binding (`{news:slug}` untuk publik, id untuk admin).
- Tailwind: pakai token warna tema di `resources/css/app.css` (`brand-*`, `gold-*`), bukan warna acak. Desktop-first tidak boleh: tulis **mobile-first**, lalu `sm:`, `md:`, `lg:`.
- Pastikan tampilan rapi di **360 px** dan **1366 px**, tanpa gulir horizontal.
- Desain mengikuti hasil Stitch di folder `design/` (warna navy + emas, font Plus Jakarta Sans, sudut membulat `rounded-2xl`).

## 5. Keamanan (wajib)
- **Jangan pernah** menulis atau meng-commit `.env`, `.env.production`, API key Stitch, kunci Supabase, atau password ke Git maupun ke berkas prompt.
- Kredensial hanya lewat variabel lingkungan (`.env` lokal, Environment Variables di Vercel).
- Data API Supabase dinonaktifkan; aplikasi terhubung lewat connection pooler PostgreSQL saja.
- Jangan mematikan CSRF, validasi, atau middleware `auth`/`role` untuk "mempercepat".

## 6. Testing
- Test berada di `tests/Feature`. Setiap fitur baru minimal satu feature test.
- Wajib ada test: editor ditolak **403** pada manajemen pengguna.
- Gunakan `RefreshDatabase` dan factory; untuk unggahan pakai `Storage::fake(...)`.
- Jalankan `php artisan test` dan pastikan semua lulus sebelum menyatakan pekerjaan selesai.

## 7. Cara bekerja sebagai agen
1. Rencanakan dulu (daftar berkas yang akan diubah), lalu kerjakan langkah kecil.
2. Setelah mengubah kode, jalankan test terkait dan laporkan hasilnya apa adanya.
3. Jika menemukan kesalahan buatan agen sebelumnya, perbaiki dan catat di `docs/catatan-perbaikan.md`.
4. Simpan setiap prompt penting ke folder `docs/` (prompt adalah bukti UAS).
5. Jangan menghapus data, migration, atau test yang sudah ada tanpa persetujuan pengguna.
