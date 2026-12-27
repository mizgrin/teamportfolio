/**
 * Persistent Header, Adaptive Contrast, Mobile Drawer & Active Link Sync.
 *
 * @package TeamPortfolio
 */

import { gsap } from 'gsap';

const REDUCED_MOTION = () =>
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

let drawerOpen = false;

export function updateHeaderTheme(theme = 'dark') {
    const header = document.querySelector('[data-site-header]');
    const indicator = document.querySelector('[data-fp-indicator]');

    if (header) header.setAttribute('data-theme', theme);
    if (indicator) indicator.setAttribute('data-theme', theme);
}

export function updateActiveNav(anchor, index) {
    const links = document.querySelectorAll('[data-fp-link]');
    links.forEach((link) => {
        if (link.closest('.site-nav')) {
            link.classList.toggle('is-active', link.getAttribute('data-fp-link') === anchor);
        }
    });

    const indicators = document.querySelectorAll('[data-indicator-item]');
    indicators.forEach((item) => {
        item.classList.toggle('is-active', item.getAttribute('data-indicator-item') === anchor);
    });

    const counter = document.querySelector('[data-section-current]');
    if (counter && typeof index === 'number') {
        counter.textContent = String(index + 1).padStart(2, '0');
    }
}

export function initNavigation() {
    const toggle = document.querySelector('[data-menu-toggle]');
    const drawer = document.querySelector('[data-mobile-drawer]');
    const header = document.querySelector('[data-site-header]');

    if (header && !document.body.classList.contains('is-fullpage-home')) {
        window.addEventListener(
            'scroll',
            () => {
                header.classList.toggle('is-scrolled', window.scrollY > 40);
            },
            { passive: true }
        );
    }

    if (!toggle || !drawer) return;

    const backdrop = drawer.querySelector('.mobile-drawer__backdrop');
    const panel = drawer.querySelector('.mobile-drawer__panel');
    const items = drawer.querySelectorAll('.mobile-drawer__item');
    const closeTriggers = drawer.querySelectorAll('[data-menu-close], [data-drawer-link]');

    const setDrawerState = (open) => {
        drawerOpen = open;
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        drawer.setAttribute('aria-hidden', String(!open));
        if (header) header.classList.toggle('is-menu-open', open);
        document.body.style.overflow = open ? 'hidden' : '';

        if (open) {
            drawer.classList.add('is-open');
            if (REDUCED_MOTION()) {
                gsap.set(backdrop, { opacity: 1 });
                gsap.set(panel, { yPercent: 0, y: 0 });
                return;
            }
            const tl = gsap.timeline();
            tl.to(backdrop, { opacity: 1, duration: 0.35, ease: 'power2.out' }, 0)
                .to(panel, { y: '0%', duration: 0.6, ease: 'power4.out' }, 0)
                .fromTo(
                    items,
                    { y: 24, opacity: 0 },
                    { y: 0, opacity: 1, duration: 0.5, stagger: 0.05, ease: 'power3.out' },
                    0.2
                );
        } else {
            if (REDUCED_MOTION()) {
                drawer.classList.remove('is-open');
                return;
            }
            const tl = gsap.timeline({
                onComplete: () => drawer.classList.remove('is-open'),
            });
            tl.to(panel, { y: '-100%', duration: 0.45, ease: 'power3.in' }, 0).to(
                backdrop,
                { opacity: 0, duration: 0.3, ease: 'power2.in' },
                0
            );
        }
    };

    toggle.addEventListener('click', () => setDrawerState(!drawerOpen));

    closeTriggers.forEach((el) => {
        el.addEventListener('click', () => {
            if (drawerOpen) setDrawerState(false);
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && drawerOpen) {
            setDrawerState(false);
            toggle.focus();
        }
    });
}
