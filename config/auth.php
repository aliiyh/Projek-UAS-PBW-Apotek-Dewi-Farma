
<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Pengaturan Autentikasi Default
    |--------------------------------------------------------------------------
    |
    | Bagian ini mengatur guard autentikasi dan konfigurasi
    | pengaturan ulang password yang digunakan aplikasi.
    |
    */

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    /*
    |--------------------------------------------------------------------------
    | Guard Autentikasi
    |--------------------------------------------------------------------------
    |
    | Guard digunakan untuk menentukan bagaimana pengguna
    | diautentikasi pada setiap permintaan aplikasi.
    | Secara default, aplikasi menggunakan penyimpanan session
    | dan provider pengguna dari Eloquent.
    |
    | Driver yang didukung: "session"
    |
    */

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Provider Pengguna
    |--------------------------------------------------------------------------
    |
    | Provider menentukan bagaimana data pengguna diambil
    | dari database atau sumber penyimpanan lainnya.
    | Jika aplikasi memiliki beberapa tabel pengguna atau model,
    | pengaturannya dapat disesuaikan pada bagian ini.
    |
    | Driver yang didukung: "database", "eloquent"
    |
    */

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],

        // Contoh jika menggunakan driver database:
        // 'users' => [
        //     'driver' => 'database',
        //     'table' => 'users',
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Pengaturan Ulang Password
    |--------------------------------------------------------------------------
    |
    | Bagian ini mengatur proses pengaturan ulang password pengguna.
    | Waktu kedaluwarsa menentukan berapa lama token dapat digunakan.
    | Throttle menentukan jeda waktu sebelum pengguna dapat
    | meminta token pengaturan ulang password kembali.
    |
    */

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Batas Waktu Konfirmasi Password
    |--------------------------------------------------------------------------
    |
    | Bagian ini menentukan berapa lama konfirmasi password
    | dianggap masih berlaku sebelum pengguna diminta
    | memasukkan password kembali.
    |
    */

    'password_timeout' => 10800,

];
