<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Jenis inventori katalog
    |--------------------------------------------------------------------------
    |
    | Item_type hanya menentukan ikon dan perilaku umum (fisik vs layanan).
    | Pengelompokan katalog seperti Pakaian Adat, Pakaian Karnaval,
    | Pakaian Pernikahan, Aksesoris, Jasa Rias, dan Jasa Lainnya
    | dikelola melalui tabel categories.
    */
    'item_types' => [
        'pakaian' => 'Pakaian',
        'aksesoris' => 'Aksesoris',
        'jasa_rias' => 'Jasa Rias',
        'jasa_lainnya' => 'Jasa Lainnya',
    ],

    'price_units' => [
        'per 3 hari',
        'per hari',
        'per orang',
        'per sesi',
        'per paket',
        'per botol',
        'per tube',
    ],

    'seed_admin_password' => env('SEED_ADMIN_PASSWORD'),
];
