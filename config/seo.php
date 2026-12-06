<?php

declare(strict_types=1);

return [
    'description' => env(
        'SEO_DESCRIPTION',
        'PT Putra Setia Sukses Bersama adalah stockist dan distributor aneka jenis material besi dan baja untuk kebutuhan konstruksi, manufaktur, dan proyek industri.'
    ),

    'image' => env('SEO_IMAGE', rtrim(env('APP_URL', 'https://putrasetiasukses.test'), '/').'/assets/og-default.jpg'),

    'keywords' => [
        'material besi',
        'material baja',
        'plat hitam',
        'plat putih',
        'plat galvanil',
        'stockist baja',
        'distributor baja',
    ],
];
