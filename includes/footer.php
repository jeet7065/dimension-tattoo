<?php
declare(strict_types=1);
/** @var array $appConfig */
?>
    </main>

    <!-- Fullscreen Editorial Image Lightbox -->
    <div class="dt-lightbox" id="dtLightbox" role="dialog" aria-modal="true" aria-hidden="true" aria-label="Artwork viewer">
        <div class="dt-lightbox-backdrop" data-lightbox-close></div>
        <div class="dt-lightbox-chrome">
            <span class="dt-lightbox-counter font-mono" id="dtLightboxCounter">01 / 23</span>
            <button type="button" class="dt-lightbox-close" id="dtLightboxClose" aria-label="Close viewer" data-lightbox-close>
                CLOSE <span aria-hidden="true">×</span>
            </button>
        </div>
        <button type="button" class="dt-lightbox-nav dt-lightbox-prev" id="dtLightboxPrev" aria-label="Previous artwork">←</button>
        <figure class="dt-lightbox-stage">
            <img src="" alt="" id="dtLightboxImg" class="dt-lightbox-img">
            <figcaption class="dt-lightbox-caption">
                <span class="dt-lightbox-label font-mono" id="dtLightboxLabel"></span>
                <strong class="dt-lightbox-title font-oswald" id="dtLightboxTitle"></strong>
            </figcaption>
        </figure>
        <button type="button" class="dt-lightbox-nav dt-lightbox-next" id="dtLightboxNext" aria-label="Next artwork">→</button>
    </div>

    <footer class="dt-footer dt-grid-bg" role="contentinfo">
        <div class="dt-container">
            <div class="dt-footer-top">
                <div class="dt-footer-brand">
                    <a href="<?= dt_e(dt_url('index.php')) ?>" class="dt-brand dt-brand-lg">
                        <img src="<?= dt_e(dt_asset('assets/images/logo.png')) ?>" alt="Dimension Tattoo logo" class="dt-brand-logo" width="48" height="42">
                        <span class="dt-brand-wordmark">DIMENSION <span>TATTOO</span></span>
                    </a>
                    <p class="dt-footer-tagline font-mono">REALISTIC / FINE LINE / LINEWORK / CUSTOM BODY ART</p>
                </div>

                <div class="dt-footer-cols">
                    <div class="dt-footer-col">
                        <h3 class="dt-footer-heading font-mono">NAVIGATION</h3>
                        <ul>
                            <li><a href="<?= dt_e(dt_url('index.php')) ?>">Home</a></li>
                            <li><a href="<?= dt_e(dt_url('pages/about.php')) ?>">About</a></li>
                            <li><a href="<?= dt_e(dt_url('pages/services.php')) ?>">Services</a></li>
                            <li><a href="<?= dt_e(dt_url('pages/gallery.php')) ?>">Our Work</a></li>
                            <li><a href="<?= dt_e(dt_url('pages/contact.php')) ?>">Contact / Book</a></li>
                        </ul>
                    </div>

                    <div class="dt-footer-col">
                        <h3 class="dt-footer-heading font-mono">DISCIPLINES</h3>
                        <ul>
                            <li><a href="<?= dt_e(dt_url('pages/gallery.php?category=realism')) ?>">Realistic Tattoos</a></li>
                            <li><a href="<?= dt_e(dt_url('pages/gallery.php?category=black-grey')) ?>">Black &amp; Grey</a></li>
                            <li><a href="<?= dt_e(dt_url('pages/gallery.php?category=fine-line')) ?>">Fine Line</a></li>
                            <li><a href="<?= dt_e(dt_url('pages/gallery.php?category=geometric')) ?>">Geometric &amp; Linework</a></li>
                            <li><a href="<?= dt_e(dt_url('pages/gallery.php?category=religious')) ?>">Religious &amp; Spiritual</a></li>
                        </ul>
                    </div>

                    <div class="dt-footer-col">
                        <h3 class="dt-footer-heading font-mono">DIRECT CONTACT</h3>
                        <ul>
                            <?php foreach ($appConfig['phones'] as $phone): ?>
                            <li>
                                <a href="tel:<?= dt_e($phone['tel']) ?>"><?= dt_e($phone['display']) ?></a>
                                <a href="<?= dt_e(dt_whatsapp_url($phone['whatsapp'])) ?>" target="_blank" rel="noopener noreferrer" class="dt-footer-wa font-mono">[WA]</a>
                            </li>
                            <?php endforeach; ?>
                            <li><a href="mailto:<?= dt_e($appConfig['email']) ?>"><?= dt_e($appConfig['email']) ?></a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="dt-footer-wordmark" aria-hidden="true">DIMENSION</div>

            <div class="dt-footer-bottom font-mono">
                <span>&copy; <?= date('Y') ?> DIMENSION TATTOO. ALL RIGHTS RESERVED.</span>
                <span class="dt-footer-rule">DESIGNED BY <a href="https://clickzain.com" target="_blank" rel="noopener noreferrer" class="dt-accent-text" style="text-decoration: underline;">CLICKZAIN INTELLIGENT SOLUTIONS</a></span>
            </div>
        </div>
    </footer>

    <!-- Motion Libraries: Lenis + GSAP + ScrollTrigger -->
    <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/gsap.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/ScrollTrigger.min.js" defer></script>

    <!-- Application Scripts -->
    <script src="<?= dt_e(dt_asset('assets/js/main.js')) ?>" defer></script>
    <script src="<?= dt_e(dt_asset('assets/js/animations.js')) ?>" defer></script>
    <?php if ($currentPage === 'gallery' || $currentPage === 'home' || $currentPage === 'about'): ?>
    <script src="<?= dt_e(dt_asset('assets/js/gallery.js')) ?>" defer></script>
    <?php endif; ?>
    <?php if ($currentPage === 'contact'): ?>
    <script src="<?= dt_e(dt_asset('assets/js/booking.js')) ?>" defer></script>
    <?php endif; ?>
</body>
</html>
