<?php

$brand = env('SEO_BRAND', env('APP_NAME', 'Лоза'));

return [
    'brand' => $brand,

    'locale' => 'ru_RU',
    'language' => 'ru-RU',

    'defaults' => [
        'title' => ':brand — саженцы и черенки винограда в Минске и Беларуси',
        'description' => 'Саженцы и черенки винограда из собственного маточника: проверенные сорта, фото и цены, бережная упаковка и доставка по Минску и всей Беларуси.',
        'image' => 'images/brand/logo-vinograd-v-minske.png',
        'logo' => 'images/brand/logo-full.png',
        'tail' => 'Доставка по Минску и всей Беларуси.',
    ],

    'organization' => [
        'name' => env('SEO_ORG_NAME', $brand),
        'phone' => '+375 29 123-45-67',
        'area_served' => 'BY',
    ],
];
