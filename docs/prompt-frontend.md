# Prompt Frontend (OpenCode / Antigravity) — Halaman Publik

Prompt untuk agen koding, dijalankan dari root proyek Laravel 13. Agen perlu membaca `AGENTS.md`, `docs/PRD.md`, dan hasil ekspor desain di `design/`. Catat hasil setiap prompt yang sudah dijalankan pada tabel di bagian akhir.

---

## Prompt F-1 — Fondasi tampilan

```
Baca AGENTS.md, docs/PRD.md (bagian 4, 6, 8, 9), dan design/DESIGN.md.
Siapkan fondasi frontend Laravel 13 dengan Tailwind CSS 4 dan Alpine.js:
1. resources/css/app.css: @import "tailwindcss", font Plus Jakarta Sans (@fontsource-variable/plus-jakarta-sans), token warna @theme brand-50..950 (navy, 900 = #142C62) dan gold-300..600 (500 = #F2A900), sumber @source untuk view paginasi.
2. resources/js/app.js: impor Alpine.js + plugin @alpinejs/collapse, jalankan Alpine.start().
3. vite.config.js: input app.css dan app.js (tanpa unduh font dari internet saat build).
4. Layout resources/views/layouts/public.blade.php: header sticky dengan logo, menu desktop, tombol hamburger (Alpine x-data open) untuk < 1024 px, slot konten, footer navy (alamat, kontak, tautan cepat, keterangan "situs fiktif untuk UAS").
5. Komponen Blade: x-icon (ikon SVG garis gaya Lucide), x-section-heading, x-event-card (kartu agenda dengan blok tanggal, badge kategori, badge status), x-news-card, x-empty-state.
Gunakan desain mobile-first. Jangan ubah berkas backend.
```

## Prompt F-2 — Beranda dan halaman konten

```
Bangun halaman publik sesuai desain di design/ dan rute di docs/PRD.md bagian 8:
- Beranda (/): hero dengan gradien navy di atas gambar, statistik, agenda akademik terdekat (4), sambutan rektor, berita terbaru (3), pengumuman (5), visi-misi, program studi (6), fasilitas (4).
- /profil, /berita (grid + cari + paginasi 9), /berita/{slug}, /pengumuman (paginasi 10, badge Penting), /pengumuman/{slug}, /program-studi (filter jenjang), /program-studi/{slug}, /fasilitas (kartu + modal Alpine).
Data diambil dari controller (sudah ada atau buat controller publik di app/Http/Controllers) memakai scope published(). Teks Bahasa Indonesia, tanggal format Indonesia (translatedFormat).
Pastikan rapi di 360 px dan 1366 px, tidak ada gulir horizontal, gambar memakai alt.
```

## Prompt F-3 — Modul khusus Kalender Akademik (publik)

```
Implementasikan halaman /kalender-akademik sesuai docs/PRD.md bagian 6.2:
- Form GET berisi pilihan Tahun Akademik (dari data terbit), tab Semester (ganjil/genap/pendek/semua) sebagai tautan pil, pilihan Kategori. Bawaan = tahun & semester berjalan (Agustus–Januari ganjil, Februari–Juli genap).
- Alpine.js: auto-submit saat pilihan berubah; tombol "Detail" memakai x-collapse.
- Hasil diurutkan start_date, dikelompokkan per bulan (judul bulan sticky), paginasi 12 dengan withQueryString(), ringkasan jumlah per kategori, empty state bila kosong.
- Badge status: Akan datang (biru), Berlangsung (hijau + titik animasi), Selesai (abu).
- Halaman detail /kalender-akademik/{slug} menampilkan agenda lain di semester yang sama.
Tulis feature test untuk filter semester (agenda genap tidak muncul saat memilih ganjil).
```

## Prompt F-4 — Perbaikan responsif

```
Periksa semua halaman publik dan admin pada lebar 360 px dan 1366 px. Perbaiki elemen yang meluber (teks panjang, tabel, tombol), pastikan target sentuh ≥ 44 px, menu mobile tertutup setelah tautan diklik, dan tabel admin tampil sebagai kartu di mobile. Laporkan berkas yang diubah.
```

---

### Catatan hasil (isi setelah menjalankan)
| Prompt | Hasil | Kesalahan agen & perbaikan |
|---|---|---|
| F-1 | | |
| F-2 | | |
| F-3 | | |
| F-4 | | |
