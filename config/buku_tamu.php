<?php

return [
    'nama_sekolah' => env('SCHOOL_NAME', 'Sekolah Kita'),

    // Daftar tujuan kunjungan. Isi telepon (format 628xxx) / email agar staf dinotifikasi saat tamu check-in.
    'tujuan' => [
        'Kepala Sekolah'       => ['telepon' => null, 'email' => null],
        'Wakil Kepala Sekolah' => ['telepon' => null, 'email' => null],
        'Tata Usaha'           => ['telepon' => null, 'email' => null],
        'Bagian Kurikulum'     => ['telepon' => null, 'email' => null],
        'Bagian Kesiswaan'     => ['telepon' => null, 'email' => null],
        'Guru / Wali Kelas'    => ['telepon' => null, 'email' => null],
        'Perpustakaan'         => ['telepon' => null, 'email' => null],
        'Lainnya'              => ['telepon' => null, 'email' => null],
    ],

    'fonnte_token'     => env('FONNTE_TOKEN'),
    'recaptcha_site'   => env('RECAPTCHA_SITE_KEY'),
    'recaptcha_secret' => env('RECAPTCHA_SECRET_KEY'),
];
