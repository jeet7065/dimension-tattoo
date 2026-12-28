/* ==========================================================================
   DIMENSION TATTOO — GSAP & ScrollTrigger Choreography
   Intentional motion: hero reveals, clip-path frames, staggered grids
   ========================================================================== */

(function () {
    'use strict';

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion || typeof window.gsap === 'undefined') {
        return;
    }

    const gsap = window.gsap;
    const ScrollTrigger = window.ScrollTrigger;
    if (ScrollTrigger) {
        gsap.registerPlugin(ScrollTrigger);
    }

    // Hero entrance once preloader finishes (or immediately on subpages)
    const runHeroEntrance = () => {
        const heroLines = document.querySelectorAll('.dt-hero-headline .line-inner');
        const heroFade = document.querySelectorAll('[data-hero-fade]');
        const heroFrame = document.querySelector('.dt-hero-frame');

        if (heroLines.length > 0) {
            gsap.fromTo(
                heroLines,
                { yPercent: 110, opacity: 0 },
                {
                    yPercent: 0,
                    opacity: 1,
                    duration: 0.95,
                    stagger: 0.09,
                    ease: 'power4.out',
                }
            );
        }

        if (heroFade.length > 0) {
            gsap.fromTo(
                heroFade,
                { y: 22, opacity: 0 },
                {
                    y: 0,
                    opacity: 1,
                    duration: 0.8,
                    stagger: 0.08,
                    delay: 0.25,
                    ease: 'power3.out',
                }
            );
        }

        if (heroFrame) {
            gsap.fromTo(
                heroFrame,
                { clipPath: 'inset(12% 0% 0% 0%)', opacity: 0 },
                {
                    clipPath: 'inset(0% 0% 0% 0%)',
                    opacity: 1,
                    duration: 1.05,
                    delay: 0.18,
                    ease: 'power4.out',
                }
            );
        }
    };

    document.addEventListener('dt:ready', runHeroEntrance, { once: true });

    if (!ScrollTrigger) return;

    // Subtle Scroll-Triggered Section Heading Reveals
    document.querySelectorAll('.dt-reveal-text').forEach((el) => {
        gsap.from(el, {
            y: 38,
            opacity: 0,
            duration: 0.85,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: el,
                start: 'top 86%',
                once: true,
            },
        });
    });

    // Work Cards / Media Frames
    const cardGroups = document.querySelectorAll('.dt-editorial-grid, .dt-preview-grid, .dt-video-grid');
    cardGroups.forEach((group) => {
        const cards = group.querySelectorAll('.dt-work-card, .dt-video-card');
        if (cards.length === 0) return;

        gsap.from(cards, {
            y: 34,
            opacity: 0,
            duration: 0.75,
            stagger: 0.07,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: group,
                start: 'top 84%',
                once: true,
            },
        });
    });

    // Service Rows
    const serviceList = document.querySelector('.dt-services-list');
    if (serviceList) {
        gsap.from(serviceList.querySelectorAll('.dt-service-row'), {
            y: 24,
            opacity: 0,
            duration: 0.65,
            stagger: 0.06,
            ease: 'power2.out',
            scrollTrigger: {
                trigger: serviceList,
                start: 'top 85%',
                once: true,
            },
        });
    }

    // Owner / Editorial Clip-Path Reveal
    document.querySelectorAll('.dt-owner-frame, .dt-service-detail-media').forEach((frame) => {
        gsap.from(frame, {
            clipPath: 'inset(10% 0% 0% 0%)',
            opacity: 0,
            duration: 0.95,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: frame,
                start: 'top 84%',
                once: true,
            },
        });
    });

    // Subtle Hero Background Parallax
    const heroBg = document.querySelector('.dt-hero-bg-img');
    if (heroBg) {
        gsap.to(heroBg, {
            yPercent: 12,
            ease: 'none',
            scrollTrigger: {
                trigger: '.dt-hero',
                start: 'top top',
                end: 'bottom top',
                scrub: true,
            },
        });
    }
})();
