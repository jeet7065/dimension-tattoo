<?php
declare(strict_types=1);
/** @var array $appConfig */
$ctaIndex = $ctaIndex ?? '08';
$ctaEyebrow = $ctaEyebrow ?? 'BOOKING OPEN';
$ctaHeadline = $ctaHeadline ?? 'READY TO<br>WEAR YOUR<br>STORY?';
$ctaSubcopy = $ctaSubcopy ?? 'Send your concept, placement, and reference images directly to our studio. Every request is reviewed personally before confirming your session.';
?>
<section class="dt-section dt-cta-band" aria-labelledby="cta-heading">
    <div class="dt-container">
        <div class="dt-cta-grid">
            <div class="dt-cta-meta">
                <span class="dt-eyebrow font-mono"><span class="dt-accent-dot"></span><?= dt_e($ctaIndex) ?> / <?= dt_e($ctaEyebrow) ?></span>
                <p class="dt-cta-copy"><?= dt_e($ctaSubcopy) ?></p>
                <div class="dt-cta-direct font-mono">
                    <a href="<?= dt_e(dt_whatsapp_url($appConfig['phones'][0]['whatsapp'])) ?>" target="_blank" rel="noopener noreferrer" class="dt-inline-link">WHATSAPP +91 96505 52019 ↗</a>
                    <a href="mailto:<?= dt_e($appConfig['email']) ?>" class="dt-inline-link"><?= dt_e(strtoupper($appConfig['email'])) ?> ↗</a>
                </div>
            </div>

            <div class="dt-cta-display">
                <h2 id="cta-heading" class="dt-display-xl dt-reveal-text"><?= $ctaHeadline ?></h2>
                <div class="dt-cta-buttons">
                    <a href="<?= dt_e(dt_url('pages/contact.php#booking')) ?>" class="dt-btn dt-btn-accent dt-btn-lg">
                        <span>BOOK A SESSION</span>
                        <svg width="16" height="16" viewBox="0 0 14 14" fill="none" aria-hidden="true">
                            <path d="M1 13L13 1M13 1H4M13 1V10" stroke="currentColor" stroke-width="1.6"/>
                        </svg>
                    </a>
                    <a href="<?= dt_e(dt_whatsapp_url($appConfig['phones'][0]['whatsapp'])) ?>" target="_blank" rel="noopener noreferrer" class="dt-btn dt-btn-outline-light dt-btn-lg">
                        <span>CHAT ON WHATSAPP</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
