<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Örnek hesap parolaları
    |--------------------------------------------------------------------------
    |
    | Seeder'ların oluşturduğu örnek hesapların parolası. Yalnızca yerel
    | kurulum içindir; README.md dosyasındaki giriş bilgileriyle eşleşir.
    |
    */

    'seed_password' => env('FRESHBLOGS_SEED_PASSWORD') ?: 'FreshBlogs2026!',
    'demo_password' => env('FRESHBLOGS_DEMO_PASSWORD') ?: env('FRESHBLOGS_SEED_PASSWORD') ?: 'FreshBlogs2026!',

];
