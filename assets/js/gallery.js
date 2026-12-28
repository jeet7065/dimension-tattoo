/* ==========================================================================
   DIMENSION TATTOO — Portfolio Filtering & Fullscreen Lightbox
   ========================================================================== */

(function () {
    'use strict';

    // ---- Category Filter Bar (Gallery Page) ----
    const filterButtons = document.querySelectorAll('[data-filter]');
    const galleryItems = document.querySelectorAll('[data-work-card]');
    const activeCountEl = document.getElementById('dtGalleryCount');

    const applyFilter = (category) => {
        if (filterButtons.length === 0) return;
        let visibleCount = 0;

        filterButtons.forEach((btn) => {
            const isMatch = btn.getAttribute('data-filter') === category;
            btn.classList.toggle('is-active', isMatch);
            btn.setAttribute('aria-pressed', isMatch ? 'true' : 'false');
        });

        galleryItems.forEach((card) => {
            const cats = (card.getAttribute('data-categories') || '').split(/\s+/);
            const show = category === 'all' || cats.includes(category);
            card.classList.toggle('is-hidden', !show);
            if (show) visibleCount += 1;
        });

        if (activeCountEl) {
            activeCountEl.textContent = `${String(visibleCount).padStart(2, '0')} WORKS`;
        }
    };

    if (filterButtons.length > 0) {
        filterButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const cat = btn.getAttribute('data-filter') || 'all';
                applyFilter(cat);
                if (window.history && window.history.replaceState) {
                    const url = new URL(window.location.href);
                    if (cat === 'all') {
                        url.searchParams.delete('category');
                    } else {
                        url.searchParams.set('category', cat);
                    }
                    window.history.replaceState({}, '', url.toString());
                }
            });
        });

        // Respect ?category= query param on load
        const params = new URLSearchParams(window.location.search);
        const initialCat = params.get('category');
        if (initialCat && document.querySelector(`[data-filter="${CSS.escape(initialCat)}"]`)) {
            applyFilter(initialCat);
        }
    }

    // ---- Fullscreen Lightbox ----
    const lightbox = document.getElementById('dtLightbox');
    const lbImg = document.getElementById('dtLightboxImg');
    const lbTitle = document.getElementById('dtLightboxTitle');
    const lbLabel = document.getElementById('dtLightboxLabel');
    const lbCounter = document.getElementById('dtLightboxCounter');
    const lbPrev = document.getElementById('dtLightboxPrev');
    const lbNext = document.getElementById('dtLightboxNext');

    if (!lightbox || !lbImg || galleryItems.length === 0) return;

    let visiblePool = [];
    let currentIndex = 0;

    const getVisiblePool = () =>
        Array.from(document.querySelectorAll('[data-work-card]')).filter(
            (card) => !card.classList.contains('is-hidden')
        );

    const renderSlide = (index) => {
        if (visiblePool.length === 0) return;
        currentIndex = (index + visiblePool.length) % visiblePool.length;
        const card = visiblePool[currentIndex];
        lbImg.src = card.getAttribute('data-src') || '';
        lbImg.alt = card.getAttribute('data-alt') || '';
        if (lbTitle) lbTitle.textContent = card.getAttribute('data-title') || '';
        if (lbLabel) lbLabel.textContent = card.getAttribute('data-label') || '';
        if (lbCounter) {
            lbCounter.textContent = `${String(currentIndex + 1).padStart(2, '0')} / ${String(visiblePool.length).padStart(2, '0')}`;
        }
    };

    const openLightbox = (card) => {
        visiblePool = getVisiblePool();
        const idx = Math.max(0, visiblePool.indexOf(card));
        renderSlide(idx);
        lightbox.classList.add('is-open');
        lightbox.setAttribute('aria-hidden', 'false');
        document.body.classList.add('is-locked');
        if (window.dtLenis) window.dtLenis.stop();
        const closeBtn = document.getElementById('dtLightboxClose');
        if (closeBtn) closeBtn.focus();
    };

    const closeLightbox = () => {
        lightbox.classList.remove('is-open');
        lightbox.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('is-locked');
        if (window.dtLenis) window.dtLenis.start();
    };

    galleryItems.forEach((card) => {
        card.addEventListener('click', () => openLightbox(card));
        card.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                openLightbox(card);
            }
        });
    });

    lightbox.querySelectorAll('[data-lightbox-close]').forEach((el) => {
        el.addEventListener('click', closeLightbox);
    });

    if (lbPrev) lbPrev.addEventListener('click', () => renderSlide(currentIndex - 1));
    if (lbNext) lbNext.addEventListener('click', () => renderSlide(currentIndex + 1));

    document.addEventListener('keydown', (e) => {
        if (!lightbox.classList.contains('is-open')) return;
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowLeft') renderSlide(currentIndex - 1);
        if (e.key === 'ArrowRight') renderSlide(currentIndex + 1);
    });
})();
