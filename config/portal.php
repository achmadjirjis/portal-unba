<?php

/*
|--------------------------------------------------------------------------
| Konfigurasi Portal UNBA
|--------------------------------------------------------------------------
|
| Akun awal dibuat oleh seeder dari variabel .env. Tidak ada kata sandi
| bawaan di sini: di lokal seeder membuat kata sandi acak bila kosong, dan
| di production seeder berhenti sampai ADMIN_PASSWORD & EDITOR_PASSWORD diisi.
|
*/

return [

    'seed' => [
        'admin_name' => env('ADMIN_NAME', 'Administrator UNBA'),
        'admin_email' => env('ADMIN_EMAIL', 'admin@unba.test'),
        'admin_password' => env('ADMIN_PASSWORD'),
        'editor_name' => env('EDITOR_NAME', 'Editor Humas UNBA'),
        'editor_email' => env('EDITOR_EMAIL', 'editor@unba.test'),
        'editor_password' => env('EDITOR_PASSWORD'),
    ],

    // Jumlah data per halaman.
    'per_page' => [
        'news' => 9,
        'announcements' => 10,
        'calendar' => 12,
        'admin' => 10,
    ],

];
