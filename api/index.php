<?php

/*
|--------------------------------------------------------------------------
| Titik masuk Vercel (runtime vercel-php)
|--------------------------------------------------------------------------
|
| Vercel menjalankan file ini sebagai serverless function. Sistem berkasnya
| hanya bisa ditulis di /tmp, jadi cache Laravel dan view hasil kompilasi
| diarahkan ke /tmp. Nilai di bawah hanya bawaan: bila variabel yang sama
| sudah diisi di Vercel (Settings > Environment Variables), nilai Vercel
| yang dipakai. Kredensial (APP_KEY, DB_*, SUPABASE_*) WAJIB diisi di Vercel.
|
*/

$defaults = [
    'APP_CONFIG_CACHE' => '/tmp/config.php',
    'APP_EVENTS_CACHE' => '/tmp/events.php',
    'APP_PACKAGES_CACHE' => '/tmp/packages.php',
    'APP_ROUTES_CACHE' => '/tmp/routes.php',
    'APP_SERVICES_CACHE' => '/tmp/services.php',
    'VIEW_COMPILED_PATH' => '/tmp',
    'LOG_CHANNEL' => 'stderr',
    'SESSION_DRIVER' => 'cookie',
    'CACHE_STORE' => 'database',
    'UPLOAD_DISK' => 'supabase',
];

foreach ($defaults as $key => $value) {
    if (getenv($key) === false && ! isset($_ENV[$key])) {
        putenv("{$key}={$value}");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}

require __DIR__.'/../public/index.php';
