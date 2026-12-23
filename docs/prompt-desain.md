# Prompt Desain (Google Stitch) — Portal UNBA

Prompt ini disusun dari `docs/PRD.md` untuk **Google Stitch** (mode *Web*). Urutannya: prompt utama, minimal dua revisi, lalu ekspor ke folder `design/` lewat MCP Stitch di Antigravity IDE.

---

## Prompt utama (tempel ke Stitch)

```
Rancang UI web responsif untuk "Portal Universitas Negeri Banua (UNBA)", situs resmi universitas negeri fiktif di Banjarmasin, Indonesia. Bahasa antarmuka: Bahasa Indonesia.

Tujuan: pengunjung (calon mahasiswa, mahasiswa, masyarakat) cepat menemukan informasi kampus, terutama KALENDER AKADEMIK yang bisa difilter per tahun akademik dan semester. Ada panel admin untuk mengelola konten.

Sistem desain:
- Warna utama navy #142C62 (gelap #0C1B3D), biru aksi #1C4FC4, aksen emas #F2A900, latar #F8FAFC, teks #0F172A, abu #64748B.
- Warna kategori kalender: Perkuliahan biru langit, Ujian merah mawar, Registrasi ungu, Libur hijau zamrud, Wisuda emas, Kegiatan toska.
- Font: Plus Jakarta Sans (judul tebal 700–800, isi 400–500).
- Kartu putih sudut membulat besar (16–24 px), bayangan halus, tombol berbentuk pil.
- Ikon garis sederhana (gaya Lucide). Kesan: modern, tepercaya, bersih, tidak ramai.

Halaman publik (buat versi desktop 1366 px dan mobile 360 px):
1. Beranda: header dengan logo + menu (Beranda, Profil, Berita, Pengumuman, Kalender Akademik, Program Studi, Fasilitas) dan tombol "Masuk"; hero besar dengan judul "Membangun Generasi Cerdas untuk Banua", subjudul, dua tombol ("Lihat Kalender Akademik", "Program Studi"); strip statistik (program studi, mahasiswa, dosen, mitra); sambutan rektor (foto/inisial, kutipan); "Agenda Akademik Terdekat" (4 kartu dengan tanggal besar, kategori berwarna, status); berita terbaru (3 kartu bergambar); pengumuman (daftar, label "Penting"); visi & misi; program studi (6 kartu dengan jenjang & akreditasi); fasilitas (4 kartu); footer navy berisi alamat, kontak, tautan cepat.
2. Kalender Akademik: judul halaman, kotak filter (pilihan Tahun Akademik, tab Semester: Ganjil / Genap / Pendek / Semua, pilihan Kategori), ringkasan jumlah per kategori, daftar agenda dikelompokkan per bulan; tiap agenda: blok tanggal, judul, rentang tanggal, lokasi, badge kategori, badge status (Akan datang / Berlangsung / Selesai), tombol "Detail" yang membuka keterangan; paginasi.
3. Daftar Berita (grid kartu + kotak pencarian + paginasi) dan Detail Berita.
4. Pengumuman (daftar + paginasi) dan Detail Pengumuman.
5. Program Studi (filter jenjang D3/D4/S1/S2/S3, kartu prodi) dan Detail Program Studi.
6. Fasilitas (kartu bergambar, klik membuka modal detail).
7. Profil (sambutan lengkap rektor, visi, misi bernomor, kontak).
8. Login (kartu di tengah, email, kata sandi, "Ingat saya").

Halaman admin (desktop + mobile):
9. Dasbor: sidebar navy (Dasbor, Kalender Akademik, Berita, Pengumuman, Program Studi, Fasilitas, Pengaturan, Pengguna), kartu ringkasan jumlah, tabel agenda terdekat, berita terbaru, nama pengguna + peran di topbar.
10. Kelola Kalender Akademik: tabel (judul, kategori, semester, tahun, tanggal, status terbit, aksi ubah/hapus), filter tahun & semester, pencarian, tombol "Tambah Agenda", paginasi.
11. Form Agenda: judul, kategori, semester, tahun akademik, tanggal mulai, tanggal selesai, lokasi, deskripsi, sakelar "Terbitkan", tombol Simpan/Batal, contoh pesan error validasi di bawah field.
```

---

## Revisi 1 (tempel setelah hasil pertama keluar)

```
Revisi 1:
1. Hero: tambahkan lapisan gradien navy di atas gambar agar teks putih kontras (rasio ≥ 4.5:1), dan perkecil tinggi hero di mobile menjadi ±70% layar.
2. Kalender Akademik: ubah filter semester menjadi tab berbentuk pil yang jelas status aktifnya; kelompokkan agenda per bulan dengan judul bulan yang menempel (sticky) saat digulir; blok tanggal di kiri menampilkan tanggal besar + nama bulan singkat.
3. Tambahkan badge status berwarna: Akan datang (biru), Berlangsung (hijau, dengan titik berkedip), Selesai (abu).
4. Beranda: pindahkan "Agenda Akademik Terdekat" tepat di bawah hero karena itu fitur utama.
5. Gunakan warna kategori yang konsisten di beranda, halaman kalender, dan panel admin.
```

## Revisi 2

```
Revisi 2 (fokus mobile 360 px dan panel admin):
1. Header mobile: logo + tombol hamburger; menu terbuka sebagai panel penuh dengan tautan berukuran sentuh ≥ 44 px.
2. Semua grid kartu menjadi satu kolom di 360 px; tidak boleh ada gulir horizontal; tabel admin berubah menjadi daftar kartu di mobile.
3. Sidebar admin di mobile menjadi drawer yang bisa dibuka-tutup; tambahkan breadcrumb di topbar.
4. Tambahkan empty state (ilustrasi ikon + teks "Belum ada agenda untuk filter ini") dan pesan sukses (toast hijau) setelah menyimpan data.
5. Form: tandai field wajib dengan *, tampilkan pesan error merah di bawah field, tombol utama lebar penuh di mobile.
```

---

## Daftar revisi (isi setelah menjalankan di Stitch)

| No | Prompt | Perubahan yang terlihat | Tangkapan layar |
|---|---|---|---|
| 0 | Prompt utama | (tulis ringkas hasil awal) | `docs/screenshots/stitch-awal-*.png` |
| 1 | Revisi 1 | (tulis ringkas perubahan) | `docs/screenshots/stitch-revisi1-*.png` |
| 2 | Revisi 2 | (tulis ringkas perubahan) | `docs/screenshots/stitch-revisi2-*.png` |

## Prompt ekspor via MCP (di Agent Antigravity)

```
List my Stitch projects.
```
```
Ambil semua layar dari proyek Stitch "Portal UNBA". Untuk setiap layar, simpan HTML ke folder design/ dengan nama berkas sesuai halaman (mis. design/beranda-desktop.html, design/kalender-akademik-mobile.html) dan simpan juga gambar pratinjaunya (.png) bila tersedia. Lalu buat design/DESIGN.md yang merangkum token warna, font, radius, dan komponen dari desain tersebut. Jangan ubah berkas lain di luar folder design/.
```
