/**
 * Centralized GSAP Creative Animation System.
 *
 * Separate animation functions per section, driven by FullPage.js callbacks
 * on desktop and IntersectionObserver fallback on mobile normal scrolling.
 *
 * @package TeamPortfolio
 */

import { gsap } from 'gsap';

const REDUCED_MOTION = () =>
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const playedSections = new Set();

function clearHiddenProps(targets) {
    if (!targets || !targets.length) return;
    gsap.set(targets, { clearProps: 'transform,opacity,clipPath' });
}

/**
 * Initial editorial page loader curtain (homepage).
 */
export function initPageLoader(onComplete) {
    const loader = document.querySelector('[data-page-loader]');
    if (!loader || REDUCED_MOTION()) {
        if (loader) loader.classList.add('is-done');
        if (typeof onComplete === 'function') onComplete();
        return;
    }

    const progressBar = loader.querySelector('[data-loader-progress]');
    const countEl = loader.querySelector('[data-loader-count]');
    const state = { value: 0 };

    const tl = gsap.timeline({
        onComplete: () => {
            loader.classList.add('is-done');
            loader.setAttribute('aria-hidden', 'true');
            if (typeof onComplete === 'function') onComplete();
        },
    });

    tl.to(state, {
        value: 100,
        duration: 0.72,
        ease: 'power2.inOut',
        onUpdate: () => {
            const pct = Math.round(state.value);
            if (countEl) countEl.textContent = String(pct).padStart(2, '0');
            if (progressBar) {
                gsap.set(progressBar, { scaleX: state.value / 100 });
            }
        },
    }).to(
        loader,
        {
            clipPath: 'polygon(0% 0%, 100% 0%, 100% 0%, 0% 0%)',
            yPercent: -8,
            duration: 0.76,
            ease: 'power4.inOut',
        },
        '+=0.06'
    );
}

/**
 * Header navigation subtle entrance.
 */
export function initNavigationAnimation() {
    const header = document.querySelector('[data-site-header]');
    const indicator = document.querySelector('[data-fp-indicator]');
    if (!header || REDUCED_MOTION()) return;

    const items = header.querySelectorAll('.site-brand, .site-nav__item, .site-header__actions > *');
    gsap.fromTo(
        items,
        { y: -16, opacity: 0 },
        {
            y: 0,
            opacity: 1,
            duration: 0.65,
            stagger: 0.04,
            ease: 'power3.out',
            clearProps: 'transform,opacity',
        }
    );

    if (indicator) {
        gsap.fromTo(
            indicator,
            { x: 20, opacity: 0 },
            {
                x: 0,
                opacity: 1,
                duration: 0.75,
                delay: 0.25,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
            }
        );
    }
}

/**
 * Section 01 — Experimental Hero entrance + skewed headline snap + parallax.
 */
export function initHeroAnimation() {
    const section = document.querySelector('.section--hero');
    if (!section || playedSections.has('hero')) return;
    playedSections.add('hero');

    const lines = section.querySelectorAll('[data-hero-line]');
    const reveals = section.querySelectorAll('[data-hero-reveal]');
    const badge = section.querySelector('[data-hero-badge]');
    const media = section.querySelector('[data-hero-media]');

    if (REDUCED_MOTION()) {
        clearHiddenProps([...lines, ...reveals, badge, media].filter(Boolean));
        return;
    }

    const tl = gsap.timeline({ defaults: { ease: 'power4.out' } });

    if (media) {
        tl.fromTo(
            media,
            { scale: 1.15, clipPath: 'polygon(0% 100%, 100% 88%, 100% 100%, 0% 100%)' },
            {
                scale: 1,
                clipPath: 'polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)',
                duration: 1.35,
                ease: 'power3.out',
                clearProps: 'clipPath',
            },
            0
        );
    }

    if (lines.length) {
        tl.fromTo(
            lines,
            { yPercent: 120, skewY: 5 },
            {
                yPercent: 0,
                skewY: 0,
                duration: 1.0,
                stagger: 0.1,
                clearProps: 'transform',
            },
            0.14
        );
    }

    if (badge) {
        tl.fromTo(
            badge,
            { scale: 0.72, rotation: -8, opacity: 0 },
            {
                scale: 1,
                rotation: -1.5,
                opacity: 1,
                duration: 0.72,
                ease: 'back.out(1.7)',
                clearProps: 'scale,opacity',
            },
            0.42
        );
    }

    if (reveals.length) {
        tl.fromTo(
            reveals,
            { y: 22, opacity: 0 },
            {
                y: 0,
                opacity: 1,
                duration: 0.75,
                stagger: 0.08,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
            },
            0.34
        );
    }

    if (media && window.matchMedia('(pointer: fine)').matches) {
        const xTo = gsap.quickTo(media, 'x', { duration: 0.9, ease: 'power3.out' });
        const yTo = gsap.quickTo(media, 'y', { duration: 0.9, ease: 'power3.out' });

        section.addEventListener('pointermove', (event) => {
            const rect = section.getBoundingClientRect();
            const relX = (event.clientX - rect.left) / rect.width - 0.5;
            const relY = (event.clientY - rect.top) / rect.height - 0.5;
            xTo(relX * -26);
            yTo(relY * -18);
        });
    }
}

/**
 * Section 02 — About asymmetric reveal + ghost numeral drift + angled float.
 */
export function initAboutAnimation() {
    const section = document.querySelector('.section--about');
    if (!section || playedSections.has('about')) return;
    playedSections.add('about');

    const heading = section.querySelector('[data-about-heading]');
    const reveals = section.querySelectorAll('[data-about-reveal]');
    const ghost = section.querySelector('[data-about-ghost]');
    const mainMask = section.querySelector('[data-about-mask]');
    const floatEl = section.querySelector('[data-about-float]');

    if (REDUCED_MOTION()) return;

    const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

    if (ghost) {
        tl.fromTo(
            ghost,
            { x: 60, opacity: 0 },
            { x: 0, opacity: 1, duration: 1.2, ease: 'power4.out', clearProps: 'transform,opacity' },
            0
        );
    }

    if (heading) {
        tl.fromTo(
            heading,
            { y: 40, skewY: 3, opacity: 0 },
            { y: 0, skewY: 0, opacity: 1, duration: 0.9, ease: 'power4.out', clearProps: 'transform,opacity' },
            0.05
        );
    }

    if (reveals.length) {
        tl.fromTo(
            reveals,
            { y: 24, opacity: 0 },
            { y: 0, opacity: 1, duration: 0.78, stagger: 0.08, clearProps: 'transform,opacity' },
            0.14
        );
    }

    if (mainMask) {
        const img = mainMask.querySelector('img');
        tl.fromTo(
            mainMask,
            { clipPath: 'polygon(0% 100%, 100% 92%, 100% 100%, 0% 100%)' },
            {
                clipPath: 'polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)',
                duration: 1.05,
                ease: 'power4.inOut',
                clearProps: 'clipPath',
            },
            0.08
        );
        if (img) {
            tl.fromTo(
                img,
                { scale: 1.16 },
                { scale: 1, duration: 1.2, ease: 'power3.out', clearProps: 'transform' },
                0.15
            );
        }
    }

    if (floatEl) {
        tl.fromTo(
            floatEl,
            { y: 50, rotation: -8, opacity: 0 },
            { y: 0, rotation: -3, opacity: 1, duration: 0.95, ease: 'back.out(1.2)', clearProps: 'opacity' },
            0.36
        );
    }
}

/**
 * Section 03 — Services kinetic bento cards.
 */
export function initServicesAnimation() {
    const section = document.querySelector('.section--services');
    if (!section || playedSections.has('services')) return;
    playedSections.add('services');

    const reveals = section.querySelectorAll('[data-services-reveal]');
    const cards = section.querySelectorAll('[data-service-card]');

    if (REDUCED_MOTION()) return;

    const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

    if (reveals.length) {
        tl.fromTo(
            reveals,
            { y: 24, opacity: 0 },
            { y: 0, opacity: 1, duration: 0.72, stagger: 0.07, clearProps: 'transform,opacity' },
            0
        );
    }

    if (cards.length) {
        tl.fromTo(
            cards,
            { y: 36, skewX: -2, opacity: 0 },
            {
                y: 0,
                skewX: 0,
                opacity: 1,
                duration: 0.78,
                stagger: { amount: 0.28, from: 'start' },
                ease: 'power4.out',
                clearProps: 'transform,opacity',
            },
            0.16
        );
    }
}

/**
 * Section 04 — Featured Projects bold horizontal wipe reveal.
 */
export function initProjectsAnimation() {
    const section = document.querySelector('.section--projects');
    if (!section || playedSections.has('projects')) return;
    playedSections.add('projects');

    const reveals = section.querySelectorAll('[data-projects-reveal]');
    const activeMask = section.querySelector('.swiper-slide-active [data-project-mask]') ||
        section.querySelector('[data-project-mask]');
    const ghostYear = section.querySelector('.swiper-slide-active .project-slide__ghost-year');

    if (REDUCED_MOTION()) return;

    const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

    if (reveals.length) {
        tl.fromTo(
            reveals,
            { y: 22, opacity: 0 },
            { y: 0, opacity: 1, duration: 0.72, stagger: 0.07, clearProps: 'transform,opacity' },
            0
        );
    }

    if (activeMask) {
        const img = activeMask.querySelector('img');
        tl.fromTo(
            activeMask,
            { clipPath: 'inset(0% 100% 0% 0%)' },
            { clipPath: 'inset(0% 0% 0% 0%)', duration: 0.96, ease: 'power4.inOut', clearProps: 'clipPath' },
            0.1
        );
        if (img) {
            tl.fromTo(
                img,
                { scale: 1.14 },
                { scale: 1, duration: 1.1, ease: 'power3.out', clearProps: 'transform' },
                0.18
            );
        }
    }

    if (ghostYear) {
        tl.fromTo(
            ghostYear,
            { x: 40, opacity: 0 },
            { x: 0, opacity: 1, duration: 0.9, ease: 'power4.out', clearProps: 'transform,opacity' },
            0.22
        );
    }
}

/**
 * Section 05 — Team alternating wave reveal across all 5 members.
 */
export function initTeamAnimation() {
    const section = document.querySelector('.section--team');
    if (!section || playedSections.has('team')) return;
    playedSections.add('team');

    const reveals = section.querySelectorAll('[data-team-reveal]');
    const cards = section.querySelectorAll('[data-team-card]');

    if (REDUCED_MOTION()) return;

    const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

    if (reveals.length) {
        tl.fromTo(
            reveals,
            { y: 22, opacity: 0 },
            { y: 0, opacity: 1, duration: 0.72, stagger: 0.07, clearProps: 'transform,opacity' },
            0
        );
    }

    if (cards.length) {
        tl.fromTo(
            cards,
            {
                y: (i) => (i % 2 === 0 ? 48 : -28),
                opacity: 0,
            },
            {
                y: 0,
                opacity: 1,
                duration: 0.9,
                stagger: 0.08,
                ease: 'power4.out',
                clearProps: 'transform,opacity',
            },
            0.16
        );
    }
}

/**
 * Section 06 — Contact poster closing typography reveal.
 */
export function initContactAnimation() {
    const section = document.querySelector('.section--contact');
    if (!section || playedSections.has('contact')) return;
    playedSections.add('contact');

    const heading = section.querySelector('[data-contact-heading]');
    const reveals = section.querySelectorAll('[data-contact-reveal]');

    if (REDUCED_MOTION()) return;

    const tl = gsap.timeline({ defaults: { ease: 'power4.out' } });

    if (heading) {
        tl.fromTo(
            heading,
            { y: 46, skewY: 3.5, opacity: 0 },
            { y: 0, skewY: 0, opacity: 1, duration: 0.96, clearProps: 'transform,opacity' },
            0
        );
    }

    if (reveals.length) {
        tl.fromTo(
            reveals,
            { y: 22, opacity: 0 },
            { y: 0, opacity: 1, duration: 0.75, stagger: 0.07, ease: 'power3.out', clearProps: 'transform,opacity' },
            0.18
        );
    }
}

/**
 * Dispatch the matching section animation by anchor name.
 */
export function triggerSectionAnimation(anchor) {
    const map = {
        hero: initHeroAnimation,
        about: initAboutAnimation,
        services: initServicesAnimation,
        projects: initProjectsAnimation,
        team: initTeamAnimation,
        contact: initContactAnimation,
    };

    if (typeof map[anchor] === 'function') {
        map[anchor]();
    }
}

/**
 * Magnetic button interaction + subtle vibrant pink cursor dot on fine pointers.
 */
export function initHoverAnimations() {
    if (REDUCED_MOTION() || !window.matchMedia('(pointer: fine)').matches) return;

    document.querySelectorAll('[data-magnetic]').forEach((btn) => {
        const xTo = gsap.quickTo(btn, 'x', { duration: 0.4, ease: 'power3.out' });
        const yTo = gsap.quickTo(btn, 'y', { duration: 0.4, ease: 'power3.out' });

        btn.addEventListener('pointermove', (event) => {
            const rect = btn.getBoundingClientRect();
            const relX = event.clientX - (rect.left + rect.width / 2);
            const relY = event.clientY - (rect.top + rect.height / 2);
            xTo(relX * 0.24);
            yTo(relY * 0.24);
        });

        btn.addEventListener('pointerleave', () => {
            xTo(0);
            yTo(0);
        });
    });

    // Subtle vibrant pink blend-mode cursor follower.
    if (!document.querySelector('.tp-cursor')) {
        const cursor = document.createElement('div');
        cursor.className = 'tp-cursor';
        cursor.setAttribute('aria-hidden', 'true');
        document.body.appendChild(cursor);

        const xTo = gsap.quickTo(cursor, 'left', { duration: 0.24, ease: 'power3.out' });
        const yTo = gsap.quickTo(cursor, 'top', { duration: 0.24, ease: 'power3.out' });

        window.addEventListener('pointermove', (event) => {
            cursor.classList.add('is-visible');
            xTo(event.clientX);
            yTo(event.clientY);
        });

        document.addEventListener('pointerover', (event) => {
            if (event.target.closest('a, button, .service-card, .team-card')) {
                cursor.classList.add('is-hover');
            }
        });

        document.addEventListener('pointerout', (event) => {
            if (event.target.closest('a, button, .service-card, .team-card')) {
                cursor.classList.remove('is-hover');
            }
        });
    }
}
