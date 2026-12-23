# Catatan Perbaikan Kesalahan Agen

Tabel ini mencatat masalah nyata yang ditemukan pada kode buatan agen AI (Claude) selama pengembangan beserta perbaikannya.

| No | Temuan | Penyebab | Perbaikan | Berkas |
|---|---|---|---|---|
| 1 | Slug berita/agenda kosong setelah `migrate --seed` | `DatabaseSeeder` bawaan memakai trait `WithoutModelEvents`, sehingga event `saving` (pembuat slug) tidak jalan | Trait dihapus dari `DatabaseSeeder` | `database/seeders/DatabaseSeeder.php` |
| 2 | Build CSS gagal: kelas `btn-primary` memakai `@apply btn` | Tailwind CSS 4 tidak mengizinkan `@apply` kelas komponen kustom | Varian tombol tidak lagi meng-`@apply` `btn`; HTML memakai dua kelas `btn btn-primary` | `resources/css/app.css` |
| 3 | Dasbor admin meluber 288 px di layar 360 px | Grid tanpa `grid-cols-*` di mobile membuat kolom mengikuti lebar teks `truncate` | Tambah `grid-cols-1` (= `minmax(0,1fr)`) pada semua grid responsif | `resources/views/admin/dashboard.blade.php` dan view lain |
| 4 | Teks "(110 hari)" terpisah ke kolom sendiri di mobile | Ikon, tanggal, dan durasi menjadi item flex terpisah | Tanggal + durasi disatukan dalam satu `<span>` | `resources/views/components/event-item.blade.php` |
| 5 | Ikon kutip menutupi nama rektor di mobile | Ikon `absolute` di kanan atas kartu sempit | Ikon disembunyikan di < 640 px (`hidden sm:block`) | `resources/views/home.blade.php` |
| 6 | Build gagal tanpa internet | Plugin font bawaan Vite mengunduh font saat build | Font Plus Jakarta Sans dari paket npm `@fontsource-variable` | `vite.config.js`, `resources/css/app.css` |
| 7 | Label filter kalender tidak sejajar | Tab semester lebih tinggi daripada select | Tinggi tab di desktop `lg:min-h-9` | `resources/views/calendar/index.blade.php` |
| 8 | Variabel `env` di `vercel.json` diabaikan | Properti `env` di `vercel.json` sudah *legacy* | Nilai bawaan serverless dipindah ke `api/index.php`; kredensial lewat Environment Variables Vercel | `api/index.php`, `vercel.json` |
| 9 | Pembatasan login tidak berlaku di Vercel | `CACHE_STORE=array` hilang tiap request | Gunakan `CACHE_STORE=database` (tabel `cache` sudah ada) | `.env.production.example`, `api/index.php` |
| 10 | Kata sandi contoh tertulis di README, `.env.example`, dan nilai bawaan `config/portal.php` | Nilai bawaan `'password'` ikut terbawa ke repositori dan bisa terpakai di production | Nilai bawaan dihapus; seeder membuat kata sandi acak di lokal dan berhenti di production bila belum diisi | `database/seeders/UserSeeder.php`, `config/portal.php`, `.env.example` |

## Catatan sesi agen saya (isi sendiri)
| Tanggal | Alat | Prompt | Kesalahan agen | Cara saya memperbaiki |
|---|---|---|---|---|
| | | | | |
