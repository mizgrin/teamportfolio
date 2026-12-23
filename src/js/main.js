/**
 * Global entry bundle loaded on all pages.
 *
 * Initializes SCSS design system, header navigation, hover interactions,
 * and Lenis + ScrollTrigger ONLY on standard (non-homepage) pages so it never
 * competes with FullPage.js on the homepage.
 *
 * @package TeamPortfolio
 */

import '../scss/main.scss';

import Lenis from 'lenis';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { initNavigation } from './modules/navigation.js';
import { initHoverAnimations } from './modules/animations.js';
import { initStyleguide } from './modules/styleguide.js';

function initStandardPageMotion() {
    if (document.body.classList.contains('is-fullpage-home')) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    gsap.registerPlugin(ScrollTrigger);

    const lenis = new Lenis({
        duration: 1.05,
        smoothWheel: true,
    });

    lenis.on('scroll', ScrollTrigger.update);

    gsap.ticker.add((time) => {
        lenis.raf(time * 1000);
    });
    gsap.ticker.lagSmoothing(0);

    document.querySelectorAll('[data-scroll-reveal]').forEach((el) => {
        gsap.fromTo(
            el,
            { y: 32, opacity: 0 },
            {
                y: 0,
                opacity: 1,
                duration: 0.85,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
                scrollTrigger: {
                    trigger: el,
                    start: 'top 84%',
                    once: true,
                },
            }
        );
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initNavigation();
    initHoverAnimations();
    initStandardPageMotion();
    initStyleguide();
});
