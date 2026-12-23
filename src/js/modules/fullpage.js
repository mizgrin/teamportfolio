/**
 * FullPage.js v4 Controller (Homepage only).
 *
 * Uses native normal scrolling on mobile/tablet (< 1024px) via responsiveWidth
 * and triggers centralized GSAP section animations through callbacks.
 *
 * @package TeamPortfolio
 */

import fullpage from 'fullpage.js';
import 'fullpage.js/dist/fullpage.css';
import { triggerSectionAnimation } from './animations.js';
import { updateActiveNav, updateHeaderTheme } from './navigation.js';

let fpInstance = null;
let mobileObserver = null;

function bindAnchorLinks() {
    document.querySelectorAll('[data-fp-link]').forEach((link) => {
        link.addEventListener('click', (event) => {
            const anchor = link.getAttribute('data-fp-link');
            if (!anchor) return;

            if (fpInstance && window.innerWidth >= 1024) {
                event.preventDefault();
                fpInstance.moveTo(anchor);
            } else {
                const target = document.querySelector(`[data-anchor="${anchor}"]`);
                if (target) {
                    event.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        });
    });
}

function initMobileScrollObserver() {
    if (mobileObserver) mobileObserver.disconnect();

    const sections = document.querySelectorAll('[data-fullpage-root] .section');
    const header = document.querySelector('[data-site-header]');

    mobileObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const anchor = entry.target.getAttribute('data-anchor');
                    const theme = entry.target.getAttribute('data-theme') || 'dark';
                    const index = Number(entry.target.getAttribute('data-section-index') || 0);

                    if (anchor) {
                        updateActiveNav(anchor, index);
                        updateHeaderTheme(theme);
                        triggerSectionAnimation(anchor);
                        if (header) {
                            header.classList.toggle('is-scrolled', index > 0);
                        }
                    }
                }
            });
        },
        { threshold: 0.25 }
    );

    sections.forEach((section) => mobileObserver.observe(section));
}

export function initFullPage() {
    const root = document.querySelector('[data-fullpage-root]');
    if (!root || fpInstance) return null;

    const config = window.teamPortfolioConfig || {};
    const anchors = Array.isArray(config.sectionAnchors) && config.sectionAnchors.length
        ? config.sectionAnchors
        : ['hero', 'about', 'services', 'projects', 'team', 'contact'];

    const header = document.querySelector('[data-site-header]');

    fpInstance = new fullpage(root, {
        licenseKey: 'gplv3-license',
        anchors,
        autoScrolling: true,
        fitToSection: true,
        scrollingSpeed: 880,
        easingcss3: 'cubic-bezier(0.76, 0, 0.24, 1)',
        keyboardScrolling: true,
        animateAnchor: true,
        recordHistory: false,
        responsiveWidth: 1024,
        scrollOverflow: false,
        normalScrollElements: '.mobile-drawer',
        credits: { enabled: false },

        onLeave(origin, destination) {
            const destAnchor = destination.anchor || anchors[destination.index] || 'hero';
            const destEl = destination.item;
            const theme = destEl ? destEl.getAttribute('data-theme') || 'dark' : 'dark';

            updateHeaderTheme(theme);
            updateActiveNav(destAnchor, destination.index);

            if (header) {
                header.classList.toggle('is-scrolled', destination.index > 0);
            }
        },

        afterLoad(origin, destination) {
            const anchor = destination.anchor || anchors[destination.index] || 'hero';
            const theme = destination.item ? destination.item.getAttribute('data-theme') || 'dark' : 'dark';

            updateHeaderTheme(theme);
            updateActiveNav(anchor, destination.index);
            // Hero is triggered by loader completion to stay tightly choreographed.
            if (anchor !== 'hero') {
                triggerSectionAnimation(anchor);
            }
        },

        afterResponsive(isResponsive) {
            if (isResponsive) {
                initMobileScrollObserver();
            } else if (mobileObserver) {
                mobileObserver.disconnect();
                mobileObserver = null;
            }
        },
    });

    bindAnchorLinks();

    if (window.innerWidth < 1024) {
        initMobileScrollObserver();
    }

    window.addEventListener('beforeunload', destroyFullPage);
    return fpInstance;
}

export function destroyFullPage() {
    if (mobileObserver) {
        mobileObserver.disconnect();
        mobileObserver = null;
    }
    if (fpInstance && typeof fpInstance.destroy === 'function') {
        fpInstance.destroy('all');
        fpInstance = null;
    }
}
