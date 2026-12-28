<?php
declare(strict_types=1);

/**
 * Dimension Tattoo — Database-free Booking Submission Endpoint
 * Validates input, checks CSRF/honeypot/rate-limit, validates temp uploads,
 * dispatches email via PHPMailer Gmail SMTP, then immediately deletes temp files.
 */

require_once dirname(__DIR__) . '/app/Helpers/helpers.php';
$autoload = DT_ROOT . '/vendor/autoload.php';
if (is_file($autoload)) {
    require_once $autoload;
}

use App\Services\MailService;
use App\Services\UploadService;

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function dt_json(int $status, array $payload): never
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    dt_json(405, ['ok' => false, 'message' => 'Method not allowed.']);
}

dt_start_session();

// Honeypot anti-spam check — silently pretend success to bots
$honeypot = trim((string) ($_POST['website_url'] ?? ''));
if ($honeypot !== '') {
    dt_json(200, ['ok' => true, 'message' => 'Your booking request has been received.']);
}

// CSRF validation
$csrf = (string) ($_POST['csrf_token'] ?? '');
if (!dt_verify_csrf($csrf)) {
    dt_json(403, [
        'ok' => false,
        'message' => 'Your session expired for security reasons. Please refresh the page and try again.',
    ]);
}

$appConfig = dt_config('app');
$mailConfig = dt_config('mail');
$rateCfg = $appConfig['rate_limit'] ?? ['max_requests' => 5, 'window_seconds' => 600];

if (!dt_check_rate_limit((int) $rateCfg['max_requests'], (int) $rateCfg['window_seconds'])) {
    dt_json(429, [
        'ok' => false,
        'message' => 'Too many booking requests sent recently. Please wait a few minutes or message us on WhatsApp.',
    ]);
}

// Sanitize text fields
$field = static fn(string $key): string => trim(strip_tags((string) ($_POST[$key] ?? '')));

$data = [
    'full_name' => $field('full_name'),
    'phone' => $field('phone'),
    'email' => $field('email'),
    'category' => $field('category'),
    'preferred_artist' => $field('preferred_artist'),
    'placement' => $field('placement'),
    'size' => $field('size'),
    'description' => $field('description'),
    'preferred_date' => $field('preferred_date'),
    'preferred_time' => $field('preferred_time'),
    'notes' => $field('notes'),
];
$consent = isset($_POST['consent']) && $_POST['consent'] === '1';

$errors = [];

if (mb_strlen($data['full_name']) < 2 || mb_strlen($data['full_name']) > 120) {
    $errors['full_name'] = 'Please enter your full name.';
}

$digitsOnly = preg_replace('/\D+/', '', $data['phone']) ?? '';
if (strlen($digitsOnly) < 7 || strlen($digitsOnly) > 15) {
    $errors['phone'] = 'Please enter a valid phone number.';
}

if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
}

$allowedCategories = [
    'Realistic Tattoos',
    'Black & Grey Tattoos',
    'Fine Line Tattoos',
    'Religious & Spiritual',
    'Geometric & Linework',
    'Small & Minimal',
    'Custom & Illustrative',
    'Not Sure Yet / Consultation',
];
if (!in_array($data['category'], $allowedCategories, true)) {
    $errors['category'] = 'Please select a tattoo category.';
}

if (mb_strlen($data['placement']) < 2 || mb_strlen($data['placement']) > 100) {
    $errors['placement'] = 'Please specify the body placement.';
}

if (mb_strlen($data['size']) < 2 || mb_strlen($data['size']) > 80) {
    $errors['size'] = 'Please specify an approximate tattoo size.';
}

if (mb_strlen($data['description']) < 10 || mb_strlen($data['description']) > 3000) {
    $errors['description'] = 'Please describe your tattoo idea (at least 10 characters).';
}

if ($data['preferred_date'] === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['preferred_date'])) {
    $errors['preferred_date'] = 'Please select a preferred appointment date.';
} else {
    $dateObj = \DateTimeImmutable::createFromFormat('Y-m-d', $data['preferred_date']);
    $today = new \DateTimeImmutable('today');
    if (!$dateObj || $dateObj < $today) {
        $errors['preferred_date'] = 'Please choose today or a future date.';
    }
}

if ($data['preferred_time'] === '' || mb_strlen($data['preferred_time']) > 40) {
    $errors['preferred_time'] = 'Please select a preferred appointment time.';
}

if (!$consent) {
    $errors['consent'] = 'Please agree to the booking request policy to continue.';
}

if ($errors !== []) {
    dt_json(422, [
        'ok' => false,
        'message' => 'Please review the highlighted fields and try again.',
        'errors' => $errors,
    ]);
}

// Validate & stage temporary uploads
$uploadService = new UploadService($appConfig['uploads'] ?? []);
$uploadResult = $uploadService->process($_FILES['reference_images'] ?? null);
if ($uploadResult['errors'] !== []) {
    dt_json(422, [
        'ok' => false,
        'message' => implode(' ', $uploadResult['errors']),
        'errors' => ['reference_images' => implode(' ', $uploadResult['errors'])],
    ]);
}

$attachments = $uploadResult['attachments'];

try {
    if (!class_exists(\PHPMailer\PHPMailer\PHPMailer::class)) {
        error_log('[Dimension Tattoo] PHPMailer autoload missing. Run composer install.');
        dt_json(500, [
            'ok' => false,
            'message' => 'Mail service is currently unavailable. Please contact us via WhatsApp.',
        ]);
    }

    $mailService = new MailService($mailConfig, $appConfig);
    $result = $mailService->sendBookingRequest($data, $attachments);

    if (!$result['ok']) {
        dt_json(502, [
            'ok' => false,
            'message' => $result['error'],
        ]);
    }

    dt_record_submission();
    // Rotate CSRF token after successful submit
    $_SESSION['dt_csrf_token'] = bin2hex(random_bytes(32));

    dt_json(200, [
        'ok' => true,
        'message' => 'Your tattoo booking REQUEST has been sent to Dimension Tattoo. Please check your email for our acknowledgement — we will follow up to confirm availability.',
        'csrf_token' => $_SESSION['dt_csrf_token'],
    ]);
} finally {
    // ALWAYS delete temporary reference images immediately after processing
    $uploadService->cleanup($attachments);
}
