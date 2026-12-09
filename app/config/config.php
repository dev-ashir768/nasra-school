<?php
/**
 * Application configuration
 */

$env = static function (string $key, $default = null) {
    $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
    if ($value === false || $value === null || $value === '') {
        return $default;
    }
    return $value;
};

$envBool = static function (string $key, bool $default) use ($env): bool {
    $value = $env($key);
    if ($value === null) {
        return $default;
    }
    return filter_var($value, FILTER_VALIDATE_BOOLEAN);
};

return [
    'app' => [
        'name'     => 'Nasra School',
        'env'      => $env('APP_ENV', 'development'), // development | production
        'debug'    => $envBool('APP_DEBUG', true),    // set APP_DEBUG=false in production
        'timezone' => 'Asia/Karachi',
        // Leave empty to auto-detect. Set APP_URL in .env for production.
        'url'      => $env('APP_URL', ''),
    ],

    // Defaults for <meta> tags and structured data (pages can override title/description/image)
    'seo' => [
        'title_suffix' => 'Nasra School | Karachi',
        'description'  => 'Nasra School, founded in 1949 by Nasra Wazir Ali (S.I.), provides affordable high-quality English-medium education across five campuses in Karachi bridging education and gender gaps.',
        'image'        => 'images/branding/logo-512.png',
        'locale'       => 'en_PK',
    ],

    'contact' => [
        'phone'   => '(92-21) 32361313-18',
        'tel'     => '+922132361313',
        'email'   => 'info@nasraschool.edu.pk',
        'street'  => '13, Modern Cooperative Housing Society, Block 7/8, Tipu Sultan Road',
        'city'    => 'Karachi',
        'country' => 'PK',
    ],

    'social' => [
        'facebook'  => 'https://www.facebook.com/people/ETNS-Education-Trust-Nasra-School/100063850159981/',
        'instagram' => 'https://www.instagram.com/nasraschools/',
        'youtube'   => 'https://www.youtube.com/channel/UCxLEtU78o1nbuMguIKi9pPg/featured',
        'whatsapp'  => 'https://wa.me/922132361313',
    ],

    // Homepage campus videos (YouTube); first entry is the default
    'video' => [
        'poster'   => 'home/hero-banner.jpg',
        'campuses' => [
            ['name' => 'Malir', 'youtube_id' => '3G0XLEaSd2o'],
            ['name' => 'Korangi', 'youtube_id' => '9TaZqh2KUR0'],
            ['name' => 'Saddar', 'youtube_id' => 'W4bmDweDJaU'],
            ['name' => 'North Karachi', 'youtube_id' => 'GUWVagFGqnk'],
        ],
    ],

    // Homepage Instagram embeds paste post permalinks (Share → Embed / Copy link)
    'instagram_feed' => [
        'handle' => 'nasraschools',
        'posts'  => [
            'https://www.instagram.com/p/DgFU0XKFs2x/',
            'https://www.instagram.com/p/Dfok-oxnGqu/',
            'https://www.instagram.com/p/DeHLsQwlg1D/',
            'https://www.instagram.com/reel/Df4b8kCjr1n/',
            'https://www.instagram.com/p/De1TtdLCXBR/',
            'https://www.instagram.com/p/DeOa26FFp2E/',
        ],
    ],

    'db' => [
        'host'    => $env('DB_HOST', '127.0.0.1'),
        'port'    => $env('DB_PORT', '3307'),
        'name'    => $env('DB_NAME', 'nasraschool'),
        'user'    => $env('DB_USER', 'nasra'),
        // Hostinger panels often use DB_PASSWORD; Docker uses DB_PASS.
        'pass'    => $env('DB_PASS', $env('DB_PASSWORD', 'nasra_secret')),
        'charset' => 'utf8mb4',
    ],
];
