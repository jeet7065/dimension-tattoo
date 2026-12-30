<?php
declare(strict_types=1);

if (defined('DT_BOOTSTRAPPED')) {
    return;
}
define('DT_BOOTSTRAPPED', true);

define('DT_ROOT', dirname(__DIR__, 2));

/**
 * Lightweight .env loader (no external dependency required on shared hosting).
 */
function dt_load_env(string $path): void
{
    if (!is_file($path) || !is_readable($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        $pos = strpos($line, '=');
        if ($pos === false) {
            continue;
        }
        $key = trim(substr($line, 0, $pos));
        $val = trim(substr($line, $pos + 1));

        if ($val !== '' && (
            ($val[0] === '"' && substr($val, -1) === '"') ||
            ($val[0] === "'" && substr($val, -1) === "'")
        )) {
            $val = substr($val, 1, -1);
        }

        if ($key !== '' && getenv($key) === false && !array_key_exists($key, $_ENV)) {
            putenv("{$key}={$val}");
            $_ENV[$key] = $val;
        }
    }
}

// Check .env inside project root or one level above public_html (Bluehost best practice)
dt_load_env(DT_ROOT . '/.env');
dt_load_env(dirname(DT_ROOT) . '/.env');

function dt_env(string $key, string $default = ''): string
{
    $val = $_ENV[$key] ?? getenv($key);
    if ($val === false || $val === null || $val === '') {
        return $default;
    }
    return (string) $val;
}

function dt_config(string $name): array
{
    static $cache = [];
    if (!isset($cache[$name])) {
        $file = DT_ROOT . '/config/' . $name . '.php';
        $cache[$name] = is_file($file) ? (array) require $file : [];
    }
    return $cache[$name];
}

$dtAppConfig = dt_config('app');
date_default_timezone_set($dtAppConfig['timezone'] ?? 'Asia/Kolkata');

function dt_start_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

function dt_csrf_token(): string
{
    dt_start_session();
    if (empty($_SESSION['dt_csrf_token']) || !is_string($_SESSION['dt_csrf_token'])) {
        $_SESSION['dt_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['dt_csrf_token'];
}

function dt_verify_csrf(string $token): bool
{
    dt_start_session();
    $stored = $_SESSION['dt_csrf_token'] ?? '';
    return is_string($stored) && $stored !== '' && hash_equals($stored, $token);
}

/**
 * Simple session-based rate limiting (zero database, zero persistent booking storage).
 */
function dt_check_rate_limit(int $maxRequests = 5, int $windowSeconds = 600): bool
{
    dt_start_session();
    $now = time();
    $history = $_SESSION['dt_submit_times'] ?? [];
    if (!is_array($history)) {
        $history = [];
    }
    $history = array_values(array_filter($history, static fn($t) => is_int($t) && ($now - $t) < $windowSeconds));
    $_SESSION['dt_submit_times'] = $history;

    return count($history) < $maxRequests;
}

function dt_record_submission(): void
{
    dt_start_session();
    $history = $_SESSION['dt_submit_times'] ?? [];
    if (!is_array($history)) {
        $history = [];
    }
    $history[] = time();
    $_SESSION['dt_submit_times'] = $history;
}

function dt_e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Compute root-relative app base path (e.g. '' on Render root, '/dimension-tattoo' on XAMPP).
 * Works cleanly for rewritten URLs like /about, /gallery, /about/, etc.
 */
function dt_base_path(): string
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $dir = str_replace('\\', '/', dirname($script));
    $dir = preg_replace('#/(pages|public)$#', '', $dir) ?? '';
    $dir = rtrim($dir, '/');
    return ($dir === '' || $dir === '.') ? '' : $dir;
}

function dt_asset(string $path): string
{
    return dt_base_path() . '/' . ltrim($path, '/');
}

function dt_url(string $path = ''): string
{
    $base = dt_base_path();
    $path = ltrim($path, '/');
    if ($path === '') {
        return $base === '' ? '/' : $base . '/';
    }
    return $base . '/' . $path;
}

function dt_canonical_url(string $pagePath = ''): string
{
    $cfg = dt_config('app');
    $base = $cfg['url'] ?? '';
    if ($base === '') {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
        $scriptDir = preg_replace('#/(pages|public)$#', '', $scriptDir) ?? '';
        $base = rtrim($scheme . '://' . $host . $scriptDir, '/');
    }
    $pagePath = ltrim($pagePath, '/');
    return $pagePath === '' ? $base . '/' : $base . '/' . $pagePath;
}

function dt_whatsapp_url(string $number = '919650552019', ?string $message = null): string
{
    $cfg = dt_config('app');
    $text = $message ?? ($cfg['whatsapp_default_message'] ?? 'Hi Dimension Tattoo, I would like to book a tattoo session.');
    $clean = preg_replace('/\D+/', '', $number) ?? '';
    return 'https://wa.me/' . $clean . '?text=' . rawurlencode($text);
}

function dt_is_active(string $page, string $current): string
{
    return $page === $current ? ' is-active' : '';
}
