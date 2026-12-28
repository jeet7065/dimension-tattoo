<?php
declare(strict_types=1);
$studioIndex = $studioIndex ?? '06';
$studioTheme = $studioTheme ?? 'dark'; // 'dark' or 'light'
$sectionClass = $studioTheme === 'light' ? 'dt-section-light' : 'dt-section-dark';
$studioPhotos = [
    [
        'id' => '01',
        'src' => 'assets/images/studio/studio-2.jpg',
        'title' => 'Dual Ink Stations',
        'label' => 'SPACE / 01',
        'alt' => 'Dimension Tattoo dual black tattoo chairs with warm ring lights and privacy screens',
        'position' => 'center 62%',
        'slot' => 'dt-studio-lead',
    ],
    [
        'id' => '02',
        'src' => 'assets/images/studio/studio-4.jpg',
        'title' => 'Lighting & Setup',
        'label' => 'SPACE / 02',
        'alt' => 'Close-up of Dimension Tattoo workstations, ring lights, and framed tattoo art',
        'position' => 'center 58%',
        'slot' => 'dt-studio-wide',
    ],
    [
        'id' => '03',
        'src' => 'assets/images/studio/studio-1.jpg',
        'title' => 'Lounge & Reception',
        'label' => 'SPACE / 03',
        'alt' => 'Dimension Tattoo reception desk, seating lounge, and interior view',
        'position' => 'center 55%',
        'slot' => 'dt-studio-sub',
    ],
    [
        'id' => '04',
        'src' => 'assets/images/studio/studio-3.jpg',
        'title' => 'Private Session Floor',
        'label' => 'SPACE / 04',
        'alt' => 'Dimension Tattoo chairs viewed past carved white privacy screens',
        'position' => 'center 58%',
        'slot' => 'dt-studio-sub',
    ],
];
?>
<section class="dt-section <?= dt_e($sectionClass) ?> dt-studio-section" aria-labelledby="studio-space-heading">
    <div class="dt-container">
        <div class="dt-section-head">
            <div class="dt-section-head-left">
                <span class="dt-eyebrow"><span class="dt-accent-dot"></span><?= dt_e($studioIndex) ?> / THE SPACE</span>
                <h2 id="studio-space-heading" class="dt-display-xl dt-reveal-text">INSIDE THE<br>STUDIO.</h2>
            </div>
            <p class="dt-studio-intro-copy">
                Bright, clean, and built for focus — private workstations, dedicated lighting, and a comfortable lounge designed for long sessions.
            </p>
        </div>

        <div class="dt-studio-grid">
            <?php foreach ($studioPhotos as $photo): ?>
            <article
                class="dt-studio-card <?= dt_e($photo['slot']) ?>"
                tabindex="0"
                role="button"
                aria-label="View <?= dt_e($photo['title']) ?>"
                data-work-card
                data-src="<?= dt_e(dt_asset($photo['src'])) ?>"
                data-title="<?= dt_e($photo['title']) ?>"
                data-label="<?= dt_e($photo['label']) ?>"
                data-alt="<?= dt_e($photo['alt']) ?>"
            >
                <div class="dt-studio-media">
                    <span class="dt-studio-idx font-mono"><?= dt_e($photo['id']) ?></span>
                    <img
                        src="<?= dt_e(dt_asset($photo['src'])) ?>"
                        alt="<?= dt_e($photo['alt']) ?>"
                        width="780"
                        height="1040"
                        loading="lazy"
                        style="object-position: <?= dt_e($photo['position']) ?>;"
                    >
                    <span class="dt-studio-zoom font-mono">EXPAND +</span>
                </div>
                <div class="dt-studio-caption">
                    <span class="dt-studio-title font-oswald"><?= dt_e($photo['title']) ?></span>
                    <span class="dt-studio-meta font-mono"><?= dt_e($photo['label']) ?></span>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
