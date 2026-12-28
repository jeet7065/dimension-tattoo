<?php
declare(strict_types=1);

$currentPage = 'about';
$pageTitle = 'About — Dimension Tattoo';
$pageDescription = 'Learn about Dimension Tattoo and founder Karan Singh — custom realistic, fine line, and linework tattoos crafted with precision and clean hygiene practices.';
$canonicalPath = 'pages/about.php';

include dirname(__DIR__) . '/includes/header.php';
?>

<section class="dt-page-hero">
    <div class="dt-container">
        <div class="dt-page-hero-grid">
            <div>
                <span class="dt-eyebrow"><span class="dt-accent-dot"></span>01 / ABOUT</span>
                <h1 class="dt-display-hero" style="margin-top: 1rem;">
                    THE ART.<br>THE <span class="dt-accent-text">INK.</span>
                </h1>
            </div>
            <p class="dt-page-hero-note">
                Custom tattoo artistry built on monochrome precision, realistic contrast, delicate fine linework, and strict hygiene discipline.
            </p>
        </div>
    </div>
</section>

<section class="dt-section dt-section-light">
    <div class="dt-container">
        <div class="dt-intro-grid">
            <div class="dt-intro-left">
                <span class="dt-eyebrow"><span class="dt-accent-dot"></span>02 / WHO WE ARE</span>
                <h2 class="dt-display-lg dt-reveal-text">DIMENSION<br>TATTOO.</h2>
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
            </div>
        </div>
    </div>
</section>

<section class="dt-section dt-section-dark dt-grid-bg">
    <div class="dt-container">
        <div class="dt-owner-grid">
            <div class="dt-owner-frame">
                <img src="<?= dt_e(dt_asset('assets/images/about-owner.jpg')) ?>" alt="Karan Singh, Tattoo Artist and Founder of Dimension Tattoo" width="1600" height="1600" loading="lazy">
                <span class="dt-owner-tag">KARAN SINGH &mdash; ARTIST &amp; FOUNDER</span>
            </div>

            <div class="dt-owner-content">
                <span class="dt-eyebrow"><span class="dt-accent-dot"></span>03 / FOUNDER</span>
                <h2 class="dt-display-xl dt-reveal-text">KARAN<br>SINGH.</h2>
                <p>
                    Every piece leaving Dimension Tattoo reflects direct artistic attention — from rough concept discussion to placement sizing, shading balance, and aftercare guidance.
                </p>
                <p>
                    Our focus stays grounded in what actually matters on skin: clean needlework, readable contrast, personal meaning, and a studio experience built around hygiene and comfort.
                </p>

                <div class="dt-owner-pillars">
                    <div class="dt-pillar">
                        <span>01 / HYGIENE</span>
                        <strong>Clean Studio Practices</strong>
                    </div>
                    <div class="dt-pillar">
                        <span>02 / ARTWORK</span>
                        <strong>Personalized Designs</strong>
                    </div>
                    <div class="dt-pillar">
                        <span>03 / PRECISION</span>
                        <strong>Realism &amp; Fine Line</strong>
                    </div>
                    <div class="dt-pillar">
                        <span>04 / EXPERIENCE</span>
                        <strong>Calm, Focused Sessions</strong>
                    </div>
                </div>

                <div style="display:flex; flex-wrap:wrap; gap:1rem; padding-top:0.5rem;">
                    <a href="<?= dt_e(dt_url('pages/gallery.php')) ?>" class="dt-btn dt-btn-light">VIEW OUR WORK</a>
                    <a href="<?= dt_e(dt_url('pages/contact.php#booking')) ?>" class="dt-btn dt-btn-accent">BOOK A SESSION</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$studioIndex = '04';
$studioTheme = 'light';
include dirname(__DIR__) . '/includes/studio-showcase.php';

$ctaIndex = '05';
$ctaEyebrow = 'START A CONVERSATION';
include dirname(__DIR__) . '/includes/booking-cta.php';
include dirname(__DIR__) . '/includes/footer.php';
?>
