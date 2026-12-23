<?php

/*
|--------------------------------------------------------------------------
| Pesan validasi Bahasa Indonesia
|--------------------------------------------------------------------------
| Aturan yang tidak tercantum di sini memakai bahasa cadangan (en).
*/

return [
    'accepted' => ':Attribute harus disetujui.',
    'after' => ':Attribute harus berupa tanggal setelah :date.',
    'after_or_equal' => ':Attribute harus berupa tanggal yang sama atau setelah :date.',
    'alpha_dash' => ':Attribute hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
    'array' => ':Attribute harus berupa array.',
    'before' => ':Attribute harus berupa tanggal sebelum :date.',
    'before_or_equal' => ':Attribute harus berupa tanggal yang sama atau sebelum :date.',
    'between' => [
        'numeric' => ':Attribute harus bernilai antara :min dan :max.',
        'string' => ':Attribute harus berisi antara :min dan :max karakter.',
    ],
    'boolean' => ':Attribute harus bernilai benar atau salah.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'current_password' => 'Kata sandi salah.',
    'date' => ':Attribute bukan tanggal yang valid.',
    'date_format' => ':Attribute tidak sesuai format :format.',
    'different' => ':Attribute dan :other harus berbeda.',
    'digits' => ':Attribute harus terdiri dari :digits angka.',
    'email' => ':Attribute harus berupa alamat email yang valid.',
    'exists' => ':Attribute yang dipilih tidak valid.',
    'file' => ':Attribute harus berupa berkas.',
    'image' => ':Attribute harus berupa gambar.',
    'in' => ':Attribute yang dipilih tidak valid.',
    'integer' => ':Attribute harus berupa bilangan bulat.',
    'lowercase' => ':Attribute harus huruf kecil.',
    'max' => [
        'file' => ':Attribute tidak boleh lebih dari :max kilobyte.',
        'numeric' => ':Attribute tidak boleh lebih dari :max.',
        'string' => ':Attribute tidak boleh lebih dari :max karakter.',
    ],
    'mimes' => ':Attribute harus berupa berkas berjenis: :values.',
    'min' => [
        'file' => ':Attribute minimal berukuran :min kilobyte.',
        'numeric' => ':Attribute minimal bernilai :min.',
        'string' => ':Attribute minimal berisi :min karakter.',
    ],
    'numeric' => ':Attribute harus berupa angka.',
    'password' => [
        'letters' => ':Attribute harus mengandung minimal satu huruf.',
        'mixed' => ':Attribute harus mengandung minimal satu huruf besar dan satu huruf kecil.',
        'numbers' => ':Attribute harus mengandung minimal satu angka.',
        'symbols' => ':Attribute harus mengandung minimal satu simbol.',
        'uncompromised' => ':Attribute ini pernah bocor di internet. Silakan pilih :attribute lain.',
    ],
    'regex' => 'Format :attribute tidak valid.',
    'required' => ':Attribute wajib diisi.',
    'required_if' => ':Attribute wajib diisi bila :other adalah :value.',
    'same' => ':Attribute dan :other harus sama.',
    'string' => ':Attribute harus berupa teks.',
    'unique' => ':Attribute sudah digunakan.',
    'uploaded' => ':Attribute gagal diunggah.',
    'url' => 'Format :attribute tidak valid.',

    /*
    | Pesan khusus per field.
    */
    'custom' => [
        'academic_year' => [
            'regex' => 'Tahun akademik harus berformat YYYY/YYYY, contoh 2026/2027.',
        ],
    ],

    /*
    | Nama field yang ramah dibaca.
    */
    'attributes' => [
        'title' => 'judul',
        'name' => 'nama',
        'email' => 'email',
        'password' => 'kata sandi',
        'role' => 'peran',
        'category' => 'kategori',
        'semester' => 'semester',
        'academic_year' => 'tahun akademik',
        'start_date' => 'tanggal mulai',
        'end_date' => 'tanggal selesai',
        'location' => 'lokasi',
        'description' => 'deskripsi',
        'excerpt' => 'ringkasan',
        'body' => 'isi',
        'image' => 'gambar',
        'published_at' => 'tanggal terbit',
        'degree' => 'jenjang',
        'faculty' => 'fakultas',
        'accreditation' => 'akreditasi',
        'head_name' => 'nama ketua program studi',
        'sort_order' => 'urutan',
        'site_name' => 'nama institusi',
        'site_short_name' => 'singkatan',
        'hero_title' => 'judul hero',
        'hero_subtitle' => 'subjudul hero',
        'hero_image' => 'gambar hero',
        'rector_name' => 'nama rektor',
        'rector_title' => 'jabatan rektor',
        'rector_photo' => 'foto rektor',
        'rector_message' => 'sambutan rektor',
        'vision' => 'visi',
        'mission' => 'misi',
        'address' => 'alamat',
        'phone' => 'telepon',
    ],
];
