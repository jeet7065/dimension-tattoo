<?php
declare(strict_types=1);

return [
    'host' => (string) dt_env('MAIL_HOST', 'smtp.gmail.com'),
    'port' => (int) dt_env('MAIL_PORT', '587'),
    'encryption' => (string) dt_env('MAIL_ENCRYPTION', 'tls'),
    'username' => (string) dt_env('MAIL_USERNAME', ''),
    'password' => (string) dt_env('MAIL_PASSWORD', ''),
    'from_address' => (string) dt_env('MAIL_FROM_ADDRESS', (string) dt_env('MAIL_USERNAME', '')),
    'from_name' => (string) dt_env('MAIL_FROM_NAME', 'Dimension Tattoo'),
    'to_address' => (string) dt_env('MAIL_TO_ADDRESS', 'dimensiontattoo2019@gmail.com'),
    'to_name' => (string) dt_env('MAIL_TO_NAME', 'Dimension Tattoo'),
    'subject' => 'New Tattoo Booking Request – Dimension Tattoo',
    'ack_subject' => 'We Received Your Tattoo Request – Dimension Tattoo',
];
