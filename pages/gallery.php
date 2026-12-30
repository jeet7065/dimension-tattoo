<?php
declare(strict_types=1);

$currentPage = 'gallery';
$pageTitle = 'Our Work — Dimension Tattoo Portfolio';
$pageDescription = 'Browse Dimension Tattoo’s full portfolio of realistic, black & grey, fine line, geometric, linework, religious, and minimal tattoos.';
$canonicalPath = 'pages/gallery.php';

include dirname(__DIR__) . '/includes/header.php';

$categories = $portfolioConfig['categories'];
$works = $portfolioConfig['works'];

// Pre-compute category counts from real portfolio data
$counts = ['all' => count($works)];
foreach ($categories as $slug => $label) {
    if ($slug === 'all') continue;
    $counts[$slug] = count(array_filter($works, static fn($w) => in_array($slug, $w['categories'], true)));
}
?>

<section class="dt-page-hero">
    <div class="dt-container">
        <div class="dt-page-hero-grid">
            <div>
                <span class="dt-eyebrow"><span class="dt-accent-dot"></span>01 / OUR WORK</span>
                <h1 class="dt-display-hero" style="margin-top: 1rem;">
                    THE<br><span class="dt-accent-text">ARCHIVE.</span>
                </h1>
            </div>
            <div>
                <p class="dt-page-hero-note">
                    <?= count($works) ?> real tattoo photographs from Dimension Tattoo. Filter by style or click any piece to inspect it full-screen.
                </p>
                <div class="font-mono" id="dtGalleryCount" style="margin-top:1rem; font-size:0.72rem; letter-spacing:0.14em; color:var(--accent);">
                    <?= sprintf('%02d WORKS', count($works)) ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="dt-section dt-section-dark" style="padding-top: clamp(2rem, 4vw, 3.5rem);">
    <div class="dt-container">
        <div class="dt-filter-bar" role="toolbar" aria-label="Filter portfolio by tattoo style">
            <?php foreach ($categories as $slug => $label): if (($counts[$slug] ?? 0) === 0) continue; ?>
            <button
                type="button"
                class="dt-filter-btn<?= $slug === 'all' ? ' is-active' : '' ?>"
                data-filter="<?= dt_e($slug) ?>"
                aria-pressed="<?= $slug === 'all' ? 'true' : 'false' ?>"
            >
                <?= dt_e($label) ?><span class="dt-filter-count"><?= sprintf('%02d', $counts[$slug]) ?></span>
            </button>
            <?php endforeach; ?>
        </div>

        <div class="dt-gallery-grid" id="dtGalleryGrid">
            <?php foreach ($works as $work): ?>
            <article
                class="dt-work-card"
                tabindex="0"
                role="button"
                aria-label="View <?= dt_e($work['title']) ?>"
                data-work-card
                data-src="<?= dt_e(dt_asset($work['src'])) ?>"
                data-title="<?= dt_e($work['title']) ?>"
                data-label="<?= dt_e($work['label']) ?>"
                data-alt="<?= dt_e($work['alt']) ?>"
                data-categories="<?= dt_e(implode(' ', $work['categories'])) ?>"
            >
                <div class="dt-work-media">
                    <span class="dt-work-index"><?= dt_e($work['id']) ?></span>
                    <img
                        src="<?= dt_e(dt_asset($work['src'])) ?>"
                        alt="<?= dt_e($work['alt']) ?>"
                        loading="lazy"
                        style="object-position: <?= dt_e($work['position']) ?>;"
                    >
                    <span class="dt-work-hover-badge">ZOOM +</span>
                </div>
                <div class="dt-work-meta">
                    <h2 class="dt-work-title"><?= dt_e($work['title']) ?></h2>
                    <span class="dt-work-cat"><?= dt_e($work['label']) ?></span>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
$ctaIndex = '02';
$ctaEyebrow = 'INSPIRED?';
$ctaHeadline = 'MAKE IT<br>YOURS.';
include dirname(__DIR__) . '/includes/booking-cta.php';
include dirname(__DIR__) . '/includes/footer.php';
?>
