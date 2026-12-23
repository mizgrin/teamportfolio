/**
 * Homepage-only entry bundle.
 *
 * Coordinates FullPage.js, centralized GSAP section timelines, page loader,
 * and the Swiper featured projects showcase.
 *
 * @package TeamPortfolio
 */

import { initFullPage } from './modules/fullpage.js';
import { initProjectsSlider } from './modules/projects-slider.js';
import {
    initPageLoader,
    initNavigationAnimation,
    initHeroAnimation,
} from './modules/animations.js';

document.addEventListener('DOMContentLoaded', () => {
    if (!document.body.classList.contains('is-fullpage-home')) return;

    initFullPage();
    initProjectsSlider();

    initPageLoader(() => {
        initNavigationAnimation();
        initHeroAnimation();
    });
});
