<?php
declare(strict_types=1);

$currentPage = 'home';
$pageTitle = 'Dimension Tattoo — Realistic, Fine Line & Custom Tattoo Studio';
$pageDescription = 'Dimension Tattoo specializes in realistic tattoos, black & grey, fine line, linework, geometric patterns, and custom body art crafted with precision and hygiene.';
$canonicalPath = '';

include __DIR__ . '/includes/header.php';

$works = $portfolioConfig['works'];
$featuredWorks = array_slice(array_values(array_filter($works, static fn($w) => !empty($w['featured']))), 0, 7);
$previewWorks = array_slice($works, 7, 4);
$services = $portfolioConfig['services'];
$videos = $portfolioConfig['videos'];
?>

<!-- SECTION 01 — HERO -->
<section class="dt-hero dt-grain" aria-label="Hero">
    <div class="dt-hero-bg" aria-hidden="true">
        <img src="<?= dt_e(dt_asset('assets/images/work/5.jpg')) ?>" alt="" class="dt-hero-bg-img" fetchpriority="high">
        <div class="dt-hero-scrim"></div>
    </div>

    <div class="dt-hero-inner">
        <div class="dt-hero-copy">
            <div class="dt-hero-meta-top" data-hero-fade>
                <span class="dt-eyebrow"><span class="dt-accent-dot"></span>01 / DIMENSION TATTOO</span>
                <span>REALISM &bull; FINE LINE &bull; LINEWORK</span>
            </div>

            <h1 class="dt-display-hero dt-hero-headline">
                <span class="line-mask"><span class="line-inner">YOUR BODY.</span></span>
                <span class="line-mask"><span class="line-inner">YOUR CANVAS.</span></span>
                <span class="line-mask"><span class="line-inner">YOUR <span class="dt-accent-text">RULES.</span></span></span>
            </h1>

            <p class="dt-hero-sub" data-hero-fade>
                Custom realistic portraits, black &amp; grey sleeves, geometric linework, and refined fine line tattoos — built with discipline, contrast, and clean studio hygiene.
            </p>

            <div class="dt-hero-actions" data-hero-fade>
                <a href="<?= dt_e(dt_url('pages/contact.php#booking')) ?>" class="dt-btn dt-btn-accent dt-btn-lg">
                    <span>BOOK A SESSION</span>
                    <svg width="15" height="15" viewBox="0 0 14 14" fill="none" aria-hidden="true">
                        <path d="M1 13L13 1M13 1H4M13 1V10" stroke="currentColor" stroke-width="1.6"/>
                    </svg>
                </a>
                <a href="<?= dt_e(dt_url('pages/gallery.php')) ?>" class="dt-btn dt-btn-outline-light dt-btn-lg">
                    EXPLORE WORK
                </a>
            </div>
        </div>

        <div class="dt-hero-visual">
            <div class="dt-hero-frame">
                <img src="<?= dt_e(dt_asset('assets/images/hero-banner.jpg')) ?>" alt="Black and grey realistic warrior and skull full sleeve tattoo by Dimension Tattoo" width="1654" height="2000" fetchpriority="high" style="object-position: center 15%;">
            </div>
            <div class="dt-hero-caption">
                <span>FEATURED / 05</span>
                <span>VALKYRIE &amp; SKULL SLEEVE</span>
            </div>
        </div>
    </div>

    <div class="dt-hero-bottom">
        <span>BOOKINGS VIA EMAIL &amp; WHATSAPP</span>
        <a href="#intro" class="dt-scroll-cue">
            <span class="dt-scroll-cue-line"></span>
            SCROLL TO EXPLORE
        </a>
        <span><?= dt_e($appConfig['phones'][0]['display']) ?></span>
    </div>
</section>

<!-- EDITORIAL MARQUEE -->
<div class="dt-marquee" aria-hidden="true">
    <div class="dt-marquee-track">
        <?php for ($i = 0; $i < 2; $i++): ?>
        <span class="dt-marquee-item">REALISTIC TATTOOS <span class="dt-marquee-sep"></span></span>
        <span class="dt-marquee-item">FINE LINE <span class="dt-marquee-sep"></span></span>
        <span class="dt-marquee-item">BLACK &amp; GREY <span class="dt-marquee-sep"></span></span>
        <span class="dt-marquee-item">GEOMETRIC LINEWORK <span class="dt-marquee-sep"></span></span>
        <span class="dt-marquee-item">CUSTOM ARTWORK <span class="dt-marquee-sep"></span></span>
        <?php endfor; ?>
    </div>
</div>

<!-- SECTION 02 — BRAND INTRODUCTION -->
<section class="dt-section dt-section-light" id="intro" aria-labelledby="intro-heading">
    <div class="dt-container">
        <div class="dt-intro-grid">
            <div class="dt-intro-left">
                <span class="dt-eyebrow"><span class="dt-accent-dot"></span>02 / THE STUDIO</span>
                <h2 id="intro-heading" class="dt-display-lg dt-reveal-text">
                    PRECISION.<br>CONTRAST.<br>PERMANENCE.
                </h2>

                <div class="dt-intro-stat-row">
                    <div class="dt-intro-stat">
                        <strong><?= sprintf('%02d', count($works)) ?></strong>
                        <span>CURATED PIECES</span>
                    </div>
                    <div class="dt-intro-stat">
                        <strong>07</strong>
                        <span>CORE STYLES</span>
                    </div>
                </div>
            </div>

            <div class="dt-intro-body">
                <p class="dt-lead" style="font-weight: 400; color: #080808;">
                    Welcome to Dimension Tattoo, your destination for professional tattoo artistry specializing in Realistic Tattoos, Fine Line Tattoos, and Line Work.
                </p>
                <p>
                    We create custom tattoo designs, realistic portraits, black and grey tattoos, geometric patterns, and minimal artistic designs with precision and creativity. Whether you want a detailed realistic tattoo or elegant fine line artwork, we bring your ideas to life with personalized designs and attention to detail.
                </p>
                <p>
                    We prioritize professional hygiene practices, quality, and customer satisfaction to provide a comfortable tattoo experience. Visit Dimension Tattoo to explore creative tattoo designs and turn your imagination into meaningful body art.
                </p>

                <div class="dt-intro-highlights">
                    <div class="dt-intro-pill">Custom One-of-One Concepts</div>
                    <div class="dt-intro-pill">Clean Hygiene Standards</div>
                    <div class="dt-intro-pill">Monochrome &amp; Fine Detail</div>
                </div>

                <div>
                    <a href="<?= dt_e(dt_url('pages/about.php')) ?>" class="dt-inline-link">READ MORE ABOUT DIMENSION TATTOO ↗</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 03 — FEATURED TATTOO WORK (ASYMMETRIC EDITORIAL GRID) -->
<section class="dt-section dt-section-dark" aria-labelledby="featured-heading">
    <div class="dt-container">
        <div class="dt-section-head">
            <div class="dt-section-head-left">
                <span class="dt-eyebrow"><span class="dt-accent-dot"></span>03 / SELECTED WORKS</span>
                <h2 id="featured-heading" class="dt-display-xl dt-reveal-text">INK THAT<br>SPEAKS LOUD.</h2>
            </div>
            <a href="<?= dt_e(dt_url('pages/gallery.php')) ?>" class="dt-btn dt-btn-outline-light">
                VIEW ALL <?= count($works) ?> WORKS
            </a>
        </div>

        <div class="dt-editorial-grid">
            <?php foreach ($featuredWorks as $work): ?>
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
                    <span class="dt-work-hover-badge">VIEW PIECE +</span>
                </div>
                <div class="dt-work-meta">
                    <h3 class="dt-work-title"><?= dt_e($work['title']) ?></h3>
                    <span class="dt-work-cat"><?= dt_e($work['label']) ?></span>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- SECTION 04 — TATTOO SERVICES -->
<section class="dt-section dt-section-light" aria-labelledby="services-heading">
    <div class="dt-container">
        <div class="dt-section-head">
            <div class="dt-section-head-left">
                <span class="dt-eyebrow"><span class="dt-accent-dot"></span>04 / DISCIPLINES</span>
                <h2 id="services-heading" class="dt-display-xl dt-reveal-text">SERVICES &amp;<br>STYLES.</h2>
            </div>
            <a href="<?= dt_e(dt_url('pages/services.php')) ?>" class="dt-btn dt-btn-dark">
                EXPLORE SERVICES
            </a>
        </div>

        <div class="dt-services-list">
            <?php foreach ($services as $service): ?>
            <a href="<?= dt_e(dt_url('pages/gallery.php?category=' . urlencode($service['filter']))) ?>" class="dt-service-row">
                <span class="dt-service-num"><?= dt_e($service['number']) ?></span>
                <h3 class="dt-service-title"><?= dt_e($service['title']) ?></h3>
                <p class="dt-service-desc"><?= dt_e($service['description']) ?></p>
                <div class="dt-service-thumb">
                    <img src="<?= dt_e(dt_asset($service['image'])) ?>" alt="<?= dt_e($service['title']) ?> tattoo example" loading="lazy">
                </div>
                <span class="dt-service-action dt-inline-link">VIEW ↗</span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- SECTION 05 — STUDIO IDENTITY / FOUNDER -->
<section class="dt-section dt-section-dark dt-grid-bg" aria-labelledby="owner-heading">
    <div class="dt-container">
        <div class="dt-owner-grid">
            <div class="dt-owner-frame">
                <img src="<?= dt_e(dt_asset('assets/images/about-owner.jpg')) ?>" alt="Karan Singh, Tattoo Artist and Founder of Dimension Tattoo" width="1600" height="1600" loading="lazy">
                <span class="dt-owner-tag">KARAN SINGH &mdash; FOUNDER</span>
            </div>

            <div class="dt-owner-content">
                <span class="dt-eyebrow"><span class="dt-accent-dot"></span>05 / STUDIO IDENTITY</span>
                <h2 id="owner-heading" class="dt-display-xl dt-reveal-text">
                    BUILT BY<br>THE ARTIST<br>BEHIND THE INK.
                </h2>
                <p>
                    Led by tattoo artist and founder <strong>Karan Singh</strong>, Dimension Tattoo focuses on intentional custom artwork — pairing sharp linework, high-contrast shading, and personal storytelling on every canvas.
                </p>
                <p>
                    From large-scale black &amp; grey sleeves and realistic portraits to minimal fine line pieces, every session is approached with patience, clean hygiene practices, and respect for your skin.
                </p>

                <div class="dt-owner-pillars">
                    <div class="dt-pillar">
                        <span>01 / CRAFT</span>
                        <strong>Custom Design First</strong>
                    </div>
                    <div class="dt-pillar">
                        <span>02 / STANDARD</span>
                        <strong>Strict Hygiene Focus</strong>
                    </div>
                    <div class="dt-pillar">
                        <span>03 / STYLE</span>
                        <strong>Monochrome &amp; Detail</strong>
                    </div>
                    <div class="dt-pillar">
                        <span>04 / PROCESS</span>
                        <strong>Direct Artist Dialogue</strong>
                    </div>
                </div>

                <div>
                    <a href="<?= dt_e(dt_url('pages/about.php')) ?>" class="dt-btn dt-btn-light">ABOUT THE STUDIO</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 06 — INSIDE THE STUDIO -->
<?php
$studioIndex = '06';
$studioTheme = 'light';
include __DIR__ . '/includes/studio-showcase.php';
?>

<!-- SECTION 07 — CINEMATIC VIDEO SHOWCASE -->
<section class="dt-section dt-section-dark" aria-labelledby="video-heading">
    <div class="dt-container">
        <div class="dt-section-head">
            <div class="dt-section-head-left">
                <span class="dt-eyebrow"><span class="dt-accent-dot"></span>07 / IN MOTION</span>
                <h2 id="video-heading" class="dt-display-xl dt-reveal-text">WATCH THE<br>PROCESS.</h2>
            </div>
            <p style="max-width: 34ch; margin: 0; font-size: 0.94rem; color: var(--ink-muted-dark);">
                Real studio reels — muted autoplay on scroll, lazy-loaded for fast mobile performance.
            </p>
        </div>

        <div class="dt-video-grid">
            <?php $vIdx = 0; foreach ($videos as $key => $video): $vIdx++; $vidId = 'dtVideo' . $vIdx; ?>
            <article class="dt-video-card">
                <div class="dt-video-frame">
                    <video
                        id="<?= dt_e($vidId) ?>"
                        data-lazy-video
                        data-autoplay="true"
                        data-src="<?= dt_e(dt_asset($video['src'])) ?>"
                        poster="<?= dt_e(dt_asset($video['poster'])) ?>"
                        muted
                        loop
                        playsinline
                        preload="none"
                    ></video>
                    <button type="button" class="dt-video-toggle" data-video-toggle="<?= dt_e($vidId) ?>">PLAY</button>
                </div>
                <div class="dt-video-meta">
                    <span><?= dt_e($video['caption']) ?></span>
                    <strong><?= dt_e($video['title']) ?></strong>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- SECTION 08 — GALLERY PREVIEW -->
<section class="dt-section dt-section-light" aria-labelledby="preview-heading">
    <div class="dt-container">
        <div class="dt-section-head">
            <div class="dt-section-head-left">
                <span class="dt-eyebrow"><span class="dt-accent-dot"></span>08 / ARCHIVE PREVIEW</span>
                <h2 id="preview-heading" class="dt-display-lg dt-reveal-text">MORE FROM THE PORTFOLIO.</h2>
            </div>
            <a href="<?= dt_e(dt_url('pages/gallery.php')) ?>" class="dt-btn dt-btn-dark">
                OPEN FULL GALLERY
            </a>
        </div>

        <div class="dt-preview-grid">
            <?php foreach ($previewWorks as $work): ?>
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
                    <h3 class="dt-work-title"><?= dt_e($work['title']) ?></h3>
                    <span class="dt-work-cat"><?= dt_e($work['label']) ?></span>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- SECTION 09 — BOOKING CTA -->
<?php $ctaIndex = '09'; include __DIR__ . '/includes/booking-cta.php'; ?>

<!-- SECTION 10 — FOOTER -->
<?php include __DIR__ . '/includes/footer.php'; ?>
