<?php
declare(strict_types=1);

return [
    'name' => 'Dimension Tattoo',
    'tagline' => 'Your Body. Your Canvas. Your Rules.',
    'env' => dt_env('APP_ENV', 'production'),
    'timezone' => dt_env('APP_TIMEZONE', 'Asia/Kolkata'),
    'url' => rtrim((string) dt_env('APP_URL', ''), '/'),
    'phones' => [
        [
            'display' => '+91 96505 52019',
            'tel' => '+919650552019',
            'whatsapp' => '919650552019',
            'primary' => true,
        ],
        [
            'display' => '+91 83091 87196',
            'tel' => '+918309187196',
            'whatsapp' => '918309187196',
            'primary' => false,
        ],
    ],
    'email' => 'dimensiontattoo2019@gmail.com',
    'founder' => 'Karan Singh',
    'about' => 'Welcome to Dimension Tattoo, your destination for professional tattoo artistry specializing in Realistic Tattoos, Fine Line Tattoos, and Line Work. We create custom tattoo designs, realistic portraits, black and grey tattoos, geometric patterns, and minimal artistic designs with precision and creativity. Whether you want a detailed realistic tattoo or elegant fine line artwork, we bring your ideas to life with personalized designs and attention to detail. We prioritize professional hygiene practices, quality, and customer satisfaction to provide a comfortable tattoo experience. Visit Dimension Tattoo to explore creative tattoo designs and turn your imagination into meaningful body art.',
    'whatsapp_default_message' => 'Hi Dimension Tattoo, I would like to enquire about booking a tattoo session.',
    'uploads' => [
        'max_files' => (int) dt_env('UPLOAD_MAX_FILES', '3'),
        'max_file_bytes' => (int) dt_env('UPLOAD_MAX_FILE_BYTES', (string) (3 * 1024 * 1024)),
        'max_total_bytes' => (int) dt_env('UPLOAD_MAX_TOTAL_BYTES', (string) (7 * 1024 * 1024)),
        'allowed_mime' => [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ],
    ],
    'rate_limit' => [
        'max_requests' => 5,
        'window_seconds' => 600,
    ],
];
