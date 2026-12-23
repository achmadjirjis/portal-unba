# Prompt Backend (OpenCode / Antigravity) — Migration, Login, Role, CRUD, Modul Khusus

Prompt untuk agen koding, dijalankan dari root proyek Laravel 13. Agen wajib membaca `AGENTS.md` dan `docs/PRD.md` (bagian 3, 5, 6, 7, 11). Catat hasil setiap prompt yang sudah dijalankan pada tabel di bagian akhir.

---

## Prompt B-1 — Migration, model, seeder

```
Berdasarkan docs/PRD.md bagian 6.3 dan 7, buat:
1. Migration portabel (MySQL/PostgreSQL/SQLite): tambah kolom role (string, default 'editor') ke users; tabel academic_events, news, announcements, study_programs, facilities, settings. Slug unik, foreign key user_id nullOnDelete, index (academic_year, semester) dan start_date.
2. Model dengan $fillable, casts (date/boolean/datetime), relasi author(), scope published(); trait HasUniqueSlug (slug otomatis dari title/name, unik dengan akhiran -2, -3) dan trait HasImage (accessor image_url dari disk config('filesystems.uploads')).
3. AcademicEvent: konstanta CATEGORIES & SEMESTERS, accessor status (upcoming/ongoing/finished), date_range, scope forFilter(tahun, semester, kategori), helper currentPeriod().
4. Factory untuk semua model dan seeder data contoh Bahasa Indonesia: pengaturan situs, 8 prodi, 6 fasilitas, 12 berita, 8 pengumuman, ±35 agenda (2025/2026 dan 2026/2027, ganjil/genap/pendek). Akun admin & editor dibaca dari env ADMIN_EMAIL, ADMIN_PASSWORD, EDITOR_EMAIL, EDITOR_PASSWORD.
Jalankan php artisan migrate:fresh --seed dan laporkan hasilnya.
```

## Prompt B-2 — Login dan role

```
Buat autentikasi sederhana tanpa starter kit:
- LoginController (GET/POST /login, POST /logout), validasi email & password, Auth::attempt dengan "ingat saya", regenerasi session, RateLimiter 5 percobaan per menit per email+IP, pesan Bahasa Indonesia.
- Middleware EnsureUserHasRole dengan alias 'role' di bootstrap/app.php; pemakaian role:admin dan role:admin,editor.
- Grup rute /admin dengan middleware auth. Editor hanya boleh academic-events, news, announcements; admin semua modul. Akses lain abort(403).
- Halaman 403 kustom yang ramah.
```

## Prompt B-3 — CRUD admin + modul khusus

```
Buat panel admin (layout admin dengan sidebar responsif Alpine) dan CRUD resource:
academic-events, news, announcements (admin & editor); study-programs, facilities, users (admin saja); settings edit/update (admin saja).
Aturan:
- Validasi lewat Form Request di app/Http/Requests/Admin (tanggal selesai ≥ tanggal mulai, format tahun akademik YYYY/YYYY dengan tahun kedua = tahun pertama + 1, gambar jpg/png/webp maks 2 MB, email unik, password min 8 + konfirmasi).
- Index: pencarian, filter (kalender: tahun & semester), paginasi 10 withQueryString.
- Upload gambar ke disk config('filesystems.uploads'); hapus gambar lama saat diganti/dihapus.
- Admin tidak boleh menghapus akun sendiri atau mengubah perannya sendiri.
- Flash message sukses, konfirmasi sebelum hapus.
- Dasbor: kartu jumlah konten, 5 agenda terdekat, 5 berita terbaru.
```

## Prompt B-4 — Feature test

```
Tulis feature test di tests/Feature (RefreshDatabase), minimal:
1. Beranda dan halaman publik utama tampil 200.
2. Filter kalender: memilih semester ganjil tidak menampilkan agenda genap.
3. Tamu diarahkan ke /login saat membuka /admin.
4. Login valid berhasil, login salah ditolak, percobaan ke-6 diblokir.
5. Admin dapat membuat agenda (slug terbentuk), validasi menolak tanggal selesai < mulai.
6. Editor DITOLAK 403 pada /admin/users (dan /admin/settings).
7. Slug unik: dua berita berjudul sama → judul dan judul-2.
8. Unggah gambar berita tersimpan di disk uploads (Storage::fake).
9. Admin tidak bisa menghapus akunnya sendiri.
Jalankan php artisan test dan tampilkan ringkasannya.
```

## Prompt B-5 — Siap online (Supabase + Vercel)

```
Siapkan aplikasi untuk PostgreSQL Supabase dan Vercel:
1. config/filesystems.php: disk 'supabase' (driver s3, path-style, endpoint & url dari env SUPABASE_STORAGE_*), key 'uploads' => env('UPLOAD_DISK', 'public'). Tambahkan league/flysystem-aws-s3-v3.
2. Perintah artisan uploads:pindah-ke-supabase untuk menyalin semua berkas dari disk public ke disk supabase.
3. api/index.php, vercel.json (runtime vercel-php@0.8.0, rute statis /build /images /favicon.ico /robots.txt, sisanya ke api/index.php, env cache/view ke /tmp, SESSION_DRIVER=cookie, LOG_CHANNEL=stderr), .vercelignore.
4. bootstrap/app.php trustProxies('*'); AppServiceProvider memaksa https di production.
5. .env.example berisi semua variabel tanpa nilai rahasia. Pastikan .env* (kecuali .env.example) ada di .gitignore.
```

---

### Catatan hasil (isi setelah menjalankan)
| Prompt | Hasil | Kesalahan agen & perbaikan |
|---|---|---|
| B-1 | | |
| B-2 | | |
| B-3 | | |
| B-4 | | |
| B-5 | | |
