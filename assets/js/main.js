/* ==========================================================================
   DIMENSION TATTOO — Core UI Interactions
   Lenis smooth scroll, header scroll state, mobile drawer, lazy video reels
   ========================================================================== */

(function () {
    'use strict';

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // ---- Preloader ----
    const preloader = document.getElementById('dtPreloader');
    if (preloader) {
        const hidePreloader = () => {
            preloader.classList.add('is-hidden');
            document.dispatchEvent(new CustomEvent('dt:ready'));
        };
        if (prefersReducedMotion) {
            hidePreloader();
        } else {
            window.addEventListener('load', () => setTimeout(hidePreloader, 450), { once: true });
            // Safety fallback in case an external CDN font/script stalls
            setTimeout(hidePreloader, 1800);
        }
    } else {
        window.addEventListener('DOMContentLoaded', () => {
            document.dispatchEvent(new CustomEvent('dt:ready'));
        });
    }

    // ---- Lenis Smooth Scroll ----
    if (!prefersReducedMotion && typeof window.Lenis === 'function') {
        const lenis = new window.Lenis({
            duration: 1.05,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            smoothWheel: true,
        });
        window.dtLenis = lenis;

        if (typeof window.gsap !== 'undefined' && typeof window.ScrollTrigger !== 'undefined') {
            lenis.on('scroll', window.ScrollTrigger.update);
            window.gsap.ticker.add((time) => lenis.raf(time * 1000));
            window.gsap.ticker.lagSmoothing(0);
        } else {
            const raf = (time) => {
                lenis.raf(time);
                requestAnimationFrame(raf);
            };
            requestAnimationFrame(raf);
        }
    }

    // ---- Header Scroll State ----
    const header = document.getElementById('dtHeader');
    if (header) {
        const updateHeader = () => {
            header.classList.toggle('is-scrolled', window.scrollY > 36);
        };
        updateHeader();
        window.addEventListener('scroll', updateHeader, { passive: true });
    }

    // ---- Mobile Menu Drawer ----
    const menuToggle = document.getElementById('dtMenuToggle');
    const mobileMenu = document.getElementById('dtMobileMenu');

    if (menuToggle && mobileMenu) {
        const setMenu = (open) => {
            menuToggle.classList.toggle('is-open', open);
            menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            mobileMenu.classList.toggle('is-open', open);
            mobileMenu.setAttribute('aria-hidden', open ? 'false' : 'true');
            document.body.classList.toggle('is-locked', open);
            if (window.dtLenis) {
                open ? window.dtLenis.stop() : window.dtLenis.start();
            }
        };

        menuToggle.addEventListener('click', () => {
            const isOpen = mobileMenu.classList.contains('is-open');
            setMenu(!isOpen);
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setMenu(false));
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && mobileMenu.classList.contains('is-open')) {
                setMenu(false);
            }
        });
    }

    // ---- Lazy-Loaded Muted Video Reels + Play/Sound Controls ----
    const reelVideos = document.querySelectorAll('video[data-lazy-video]');
    if (reelVideos.length > 0) {
        const loadVideo = (video) => {
            if (video.dataset.loaded === 'true') return;
            const src = video.dataset.src;
            if (src) {
                const source = document.createElement('source');
                source.src = src;
                source.type = 'video/mp4';
                video.appendChild(source);
                video.load();
                video.dataset.loaded = 'true';
            }
        };

        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    const video = entry.target;
                    if (entry.isIntersecting) {
                        loadVideo(video);
                        if (!prefersReducedMotion && video.dataset.autoplay === 'true') {
                            video.muted = true;
                            video.play().catch(() => {});
                        }
                    } else if (!video.paused) {
                        video.pause();
                    }
                });
            }, { rootMargin: '200px 0px', threshold: 0.15 });

            reelVideos.forEach((video) => io.observe(video));
        } else {
            reelVideos.forEach((video) => loadVideo(video));
        }

        // Toggle play/pause button overlay
        document.querySelectorAll('[data-video-toggle]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const targetId = btn.getAttribute('data-video-toggle');
                const video = targetId ? document.getElementById(targetId) : null;
                if (!video) return;
                loadVideo(video);
                if (video.paused) {
                    video.muted = true;
                    video.play().then(() => {
                        btn.textContent = 'PAUSE';
                    }).catch(() => {});
                } else {
                    video.pause();
                    btn.textContent = 'PLAY';
                }
            });
        });

        reelVideos.forEach((video) => {
            const btn = document.querySelector(`[data-video-toggle="${video.id}"]`);
            if (!btn) return;
            video.addEventListener('play', () => { btn.textContent = 'PAUSE'; });
            video.addEventListener('pause', () => { btn.textContent = 'PLAY'; });
        });
    }
})();
