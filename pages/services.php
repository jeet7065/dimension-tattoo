<?php
declare(strict_types=1);

$currentPage = 'services';
$pageTitle = 'Services & Tattoo Styles — Dimension Tattoo';
$pageDescription = 'Explore tattoo styles supported by real portfolio work at Dimension Tattoo: Realistic, Black & Grey, Fine Line, Religious, Geometric, Minimal, and Custom designs.';
$canonicalPath = 'pages/services.php';

include dirname(__DIR__) . '/includes/header.php';
$services = $portfolioConfig['services'];
?>

<section class="dt-page-hero dt-page-hero-light">
    <div class="dt-container">
        <div class="dt-page-hero-grid">
            <div>
                <span class="dt-eyebrow"><span class="dt-accent-dot"></span>01 / SERVICES</span>
                <h1 class="dt-display-hero" style="margin-top: 1rem;">
                    STYLES &amp;<br><span class="dt-accent-text">CRAFT.</span>
                </h1>
            </div>
            <p class="dt-page-hero-note">
                Every discipline below is backed by real portfolio work photographed in our studio. Select a style to browse matching pieces or request a custom session.
            </p>
        </div>
    </div>
</section>

<section class="dt-section dt-section-dark" style="padding-top: 0;">
    <div class="dt-container">
        <div class="dt-service-detail-grid">
            <?php foreach ($services as $service): ?>
            <article class="dt-service-detail" id="<?= dt_e($service['slug']) ?>">
                <div class="dt-service-detail-media">
                    <img src="<?= dt_e(dt_asset($service['image'])) ?>" alt="<?= dt_e($service['title']) ?> tattoo artwork by Dimension Tattoo" loading="lazy">
                </div>

                <div class="dt-service-detail-body">
                    <span class="dt-eyebrow"><span class="dt-accent-dot"></span><?= dt_e($service['number']) ?> / DISCIPLINE</span>
                    <h2 class="dt-display-lg dt-reveal-text"><?= dt_e($service['title']) ?></h2>
                    <p><?= dt_e($service['description']) ?></p>

                    <div class="dt-service-detail-actions">
                        <a href="<?= dt_e(dt_url('pages/contact.php?service=' . urlencode($service['title']) . '#booking')) ?>" class="dt-btn dt-btn-accent">
                            BOOK THIS STYLE
                        </a>
                        <a href="<?= dt_e(dt_url('pages/gallery.php?category=' . urlencode($service['filter']))) ?>" class="dt-btn dt-btn-outline-light">
                            SEE PORTFOLIO ↗
                        </a>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
$ctaIndex = '08';
$ctaEyebrow = 'CUSTOM CONCEPT?';
include dirname(__DIR__) . '/includes/booking-cta.php';
include dirname(__DIR__) . '/includes/footer.php';
?>
