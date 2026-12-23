/**
 * Featured Projects Swiper Showcase with interactive project tabs.
 *
 * @package TeamPortfolio
 */

import Swiper from 'swiper';
import { Navigation, Keyboard, EffectFade, A11y } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/effect-fade';
import { gsap } from 'gsap';

export function initProjectsSlider() {
    const sliderEl = document.querySelector('[data-projects-swiper]');
    if (!sliderEl) return null;

    const prevBtn = document.querySelector('[data-projects-prev]');
    const nextBtn = document.querySelector('[data-projects-next]');
    const currentEl = document.querySelector('[data-project-current]');
    const tabs = document.querySelectorAll('[data-project-tab]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const totalSlides = sliderEl.querySelectorAll('.swiper-slide').length;

    const syncTabs = (activeIndex) => {
        tabs.forEach((tab, idx) => {
            const isActive = idx === activeIndex;
            tab.classList.toggle('is-active', isActive);
            tab.setAttribute('aria-selected', String(isActive));
        });
    };

    const swiper = new Swiper(sliderEl, {
        modules: [Navigation, Keyboard, EffectFade, A11y],
        effect: 'fade',
        fadeEffect: { crossFade: true },
        speed: reducedMotion ? 10 : 720,
        slidesPerView: 1,
        loop: totalSlides > 1,
        keyboard: {
            enabled: true,
            onlyInViewport: true,
        },
        navigation: {
            prevEl: prevBtn,
            nextEl: nextBtn,
        },
        on: {
            slideChange(instance) {
                if (currentEl) {
                    currentEl.textContent = String(instance.realIndex + 1).padStart(2, '0');
                }
                syncTabs(instance.realIndex);

                if (reducedMotion) return;
                const activeSlide = instance.slides[instance.activeIndex];
                if (!activeSlide) return;

                const img = activeSlide.querySelector('.project-slide__img');
                const info = activeSlide.querySelectorAll('.project-slide__info > *:not(.project-slide__ghost-year)');
                const ghostYear = activeSlide.querySelector('.project-slide__ghost-year');

                if (img) {
                    gsap.fromTo(
                        img,
                        { scale: 1.1, xPercent: 3 },
                        { scale: 1, xPercent: 0, duration: 0.9, ease: 'power3.out', clearProps: 'transform' }
                    );
                }

                if (ghostYear) {
                    gsap.fromTo(
                        ghostYear,
                        { x: 28, opacity: 0 },
                        { x: 0, opacity: 1, duration: 0.7, ease: 'power3.out', clearProps: 'transform,opacity' }
                    );
                }

                if (info.length) {
                    gsap.fromTo(
                        info,
                        { y: 18, skewY: 1.8, opacity: 0 },
                        {
                            y: 0,
                            skewY: 0,
                            opacity: 1,
                            duration: 0.6,
                            stagger: 0.05,
                            ease: 'power4.out',
                            clearProps: 'transform,opacity',
                        }
                    );
                }
            },
        },
    });

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const targetIndex = Number(tab.getAttribute('data-project-tab'));
            if (Number.isNaN(targetIndex)) return;
            if (totalSlides > 1) {
                swiper.slideToLoop(targetIndex);
            } else {
                swiper.slideTo(targetIndex);
            }
        });
    });

    return swiper;
}
