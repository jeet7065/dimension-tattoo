<?php
declare(strict_types=1);
/** @var string $currentPage */
/** @var array $appConfig */
?>
<header class="dt-header" id="dtHeader" role="banner">
    <div class="dt-header-inner">
        <a href="<?= dt_e(dt_url('index.php')) ?>" class="dt-brand" aria-label="Dimension Tattoo Home">
            <img src="<?= dt_e(dt_asset('assets/images/logo.png')) ?>" alt="Dimension Tattoo logo" class="dt-brand-logo" width="38" height="34">
            <span class="dt-brand-wordmark">DIMENSION <span>TATTOO</span></span>
        </a>

        <nav class="dt-nav" aria-label="Primary navigation">
            <ul class="dt-nav-list">
                <li><a href="<?= dt_e(dt_url('index.php')) ?>" class="dt-nav-link<?= dt_is_active('home', $currentPage) ?>">HOME</a></li>
                <li><a href="<?= dt_e(dt_url('pages/about.php')) ?>" class="dt-nav-link<?= dt_is_active('about', $currentPage) ?>">ABOUT</a></li>
                <li><a href="<?= dt_e(dt_url('pages/services.php')) ?>" class="dt-nav-link<?= dt_is_active('services', $currentPage) ?>">SERVICES</a></li>
                <li><a href="<?= dt_e(dt_url('pages/gallery.php')) ?>" class="dt-nav-link<?= dt_is_active('gallery', $currentPage) ?>">OUR WORK</a></li>
                <li><a href="<?= dt_e(dt_url('pages/contact.php')) ?>" class="dt-nav-link<?= dt_is_active('contact', $currentPage) ?>">CONTACT</a></li>
            </ul>
        </nav>

        <div class="dt-header-actions">
            <a href="<?= dt_e(dt_url('pages/contact.php#booking')) ?>" class="dt-btn dt-btn-sm dt-btn-header">
                <span>BOOK A SESSION</span>
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true">
                    <path d="M1 13L13 1M13 1H4M13 1V10" stroke="currentColor" stroke-width="1.6"/>
                </svg>
            </a>

            <button type="button" class="dt-menu-toggle" id="dtMenuToggle" aria-expanded="false" aria-controls="dtMobileMenu" aria-label="Toggle navigation menu">
                <span class="dt-menu-line"></span>
                <span class="dt-menu-line"></span>
            </button>
        </div>
    </div>
</header>

<!-- Fullscreen Mobile Navigation Drawer -->
<div class="dt-mobile-menu" id="dtMobileMenu" aria-hidden="true">
    <div class="dt-mobile-menu-inner">
        <div class="dt-mobile-meta font-mono">
            <span>MENU / 05</span>
            <span>EST. 2019</span>
        </div>

        <nav class="dt-mobile-nav" aria-label="Mobile navigation">
            <a href="<?= dt_e(dt_url('index.php')) ?>" class="dt-mobile-link<?= dt_is_active('home', $currentPage) ?>" data-index="01">HOME</a>
            <a href="<?= dt_e(dt_url('pages/about.php')) ?>" class="dt-mobile-link<?= dt_is_active('about', $currentPage) ?>" data-index="02">ABOUT</a>
            <a href="<?= dt_e(dt_url('pages/services.php')) ?>" class="dt-mobile-link<?= dt_is_active('services', $currentPage) ?>" data-index="03">SERVICES</a>
            <a href="<?= dt_e(dt_url('pages/gallery.php')) ?>" class="dt-mobile-link<?= dt_is_active('gallery', $currentPage) ?>" data-index="04">OUR WORK</a>
            <a href="<?= dt_e(dt_url('pages/contact.php')) ?>" class="dt-mobile-link<?= dt_is_active('contact', $currentPage) ?>" data-index="05">CONTACT</a>
        </nav>

        <div class="dt-mobile-footer">
            <a href="<?= dt_e(dt_url('pages/contact.php#booking')) ?>" class="dt-btn dt-btn-accent dt-btn-block">
                BOOK A SESSION
            </a>
            <div class="dt-mobile-contact font-mono">
                <a href="tel:<?= dt_e($appConfig['phones'][0]['tel']) ?>"><?= dt_e($appConfig['phones'][0]['display']) ?></a>
                <a href="tel:<?= dt_e($appConfig['phones'][1]['tel']) ?>"><?= dt_e($appConfig['phones'][1]['display']) ?></a>
                <a href="mailto:<?= dt_e($appConfig['email']) ?>"><?= dt_e($appConfig['email']) ?></a>
            </div>
        </div>
    </div>
</div>
