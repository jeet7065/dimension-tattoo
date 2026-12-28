<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Helpers/helpers.php';
$appConfig = dt_config('app');
$portfolioConfig = dt_config('portfolio');

$pageTitle = $pageTitle ?? 'Dimension Tattoo — Realistic, Fine Line & Custom Tattoo Studio';
$pageDescription = $pageDescription ?? 'Dimension Tattoo specializes in realistic tattoos, black & grey, fine line, linework, geometric, religious, and minimal custom body art.';
$currentPage = $currentPage ?? 'home';
$canonicalPath = $canonicalPath ?? '';
$ogImage = $ogImage ?? dt_canonical_url('assets/images/work/5.jpg');
$bodyClass = $bodyClass ?? 'page-' . $currentPage;

$canonical = dt_canonical_url($canonicalPath);

$structuredData = [
    '@context' => 'https://schema.org',
    '@type' => 'TattooParlor',
    'name' => $appConfig['name'],
    'description' => $appConfig['about'],
    'email' => $appConfig['email'],
    'telephone' => array_map(static fn($p) => $p['tel'], $appConfig['phones']),
    'url' => dt_canonical_url(''),
    'image' => dt_canonical_url('assets/images/work/5.jpg'),
    'founder' => [
        '@type' => 'Person',
        'name' => $appConfig['founder'],
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= dt_e($pageTitle) ?></title>
    <meta name="description" content="<?= dt_e($pageDescription) ?>">
    <link rel="canonical" href="<?= dt_e($canonical) ?>">
    <meta name="theme-color" content="#080808">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= dt_e($pageTitle) ?>">
    <meta property="og:description" content="<?= dt_e($pageDescription) ?>">
    <meta property="og:url" content="<?= dt_e($canonical) ?>">
    <meta property="og:image" content="<?= dt_e($ogImage) ?>">
    <meta property="og:site_name" content="<?= dt_e($appConfig['name']) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= dt_e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= dt_e($pageDescription) ?>">
    <meta name="twitter:image" content="<?= dt_e($ogImage) ?>">

    <link rel="icon" type="image/png" href="<?= dt_e(dt_asset('assets/images/logo.png')) ?>">

    <!-- Typography: Anton, Oswald, Inter, Space Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@300;400;500;600&family=Oswald:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

    <!-- Stylesheets (cache-busted by file modification time) -->
    <link rel="stylesheet" href="<?= dt_e(dt_asset('assets/css/main.css')) ?>?v=<?= (int) @filemtime(DT_ROOT . '/assets/css/main.css') ?>">
    <link rel="stylesheet" href="<?= dt_e(dt_asset('assets/css/components.css')) ?>?v=<?= (int) @filemtime(DT_ROOT . '/assets/css/components.css') ?>">
    <link rel="stylesheet" href="<?= dt_e(dt_asset('assets/css/animations.css')) ?>?v=<?= (int) @filemtime(DT_ROOT . '/assets/css/animations.css') ?>">
    <link rel="stylesheet" href="<?= dt_e(dt_asset('assets/css/responsive.css')) ?>?v=<?= (int) @filemtime(DT_ROOT . '/assets/css/responsive.css') ?>">

    <!-- Structured Data (Verified Info Only — No Invented Address/Geo) -->
    <script type="application/ld+json"><?= json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</head>
<body class="<?= dt_e($bodyClass) ?>">
    <a class="skip-link" href="#main-content">Skip to main content</a>

    <?php if ($currentPage === 'home'): ?>
    <!-- Minimal Brutalist Entrance Preloader -->
    <div class="dt-preloader" id="dtPreloader" aria-hidden="true">
        <div class="dt-preloader-inner">
            <img src="<?= dt_e(dt_asset('assets/images/logo.png')) ?>" alt="" class="dt-preloader-logo" width="64" height="57">
            <span class="dt-preloader-label">DIMENSION TATTOO</span>
            <div class="dt-preloader-bar"><span></span></div>
        </div>
    </div>
    <?php endif; ?>

    <?php include __DIR__ . '/navigation.php'; ?>

    <main id="main-content" class="dt-main">
