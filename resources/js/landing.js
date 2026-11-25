/*
 * Look In Tyres home page motion — GSAP + ScrollTrigger ("antigravity": floating, layered, weightless).
 *
 * Rules:
 *  - The page is complete without JS: animations only set START states (gsap.from), so no-JS and
 *    reduced-motion visitors get the full static page.
 *  - prefers-reduced-motion: reduce => no animation at all (gsap.matchMedia).
 *  - Never animate an element that has a CSS `transition` (they fight); animate a wrapper instead
 *    (data-card, data-footer-col).
 *  - Only transform / opacity are animated.
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const $ = (sel, root = document) => root.querySelector(sel);
const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

// ---- mobile menu (works with or without motion) ----
const toggle = $('[data-menu-toggle]');
const menu = $('#mobile-menu');
if (toggle && menu) {
    toggle.addEventListener('click', () => {
        const open = menu.classList.toggle('hidden') === false;
        toggle.setAttribute('aria-expanded', String(open));
    });
    $$('a', menu).forEach((a) => a.addEventListener('click', () => {
        menu.classList.add('hidden');
        toggle.setAttribute('aria-expanded', 'false');
    }));
}

// ---- motion ----
const mm = gsap.matchMedia();

mm.add('(prefers-reduced-motion: no-preference)', () => {
    // hero: lines float up one after another, then the orange bar draws in
    gsap.timeline({ defaults: { ease: 'power3.out' } })
        .from('[data-hero-line]', { y: 36, opacity: 0, duration: 0.9, stagger: 0.12 })
        .from('[data-hero-bar]', { scaleX: 0, duration: 0.7 }, '-=0.4');

    // hero photo drifts slower than the page (parallax depth)
    gsap.fromTo('[data-hero-bg]', { yPercent: -4 }, {
        yPercent: 10,
        ease: 'none',
        scrollTrigger: { trigger: '[data-hero-bg]', start: 'top top', end: 'bottom top', scrub: true },
    });

    // who we are: heading + paragraphs drop in like dominoes
    gsap.from('[data-about-item]', {
        y: 40, opacity: 0, duration: 0.8, stagger: 0.1, ease: 'power3.out',
        scrollTrigger: { trigger: '#about', start: 'top 80%' },
    });

    // glass card floats in with a soft 3D tilt; brand chips follow like dominoes
    gsap.from('[data-glass]', {
        y: 50, rotateX: 8, opacity: 0, duration: 1, ease: 'power3.out', transformPerspective: 1000,
        scrollTrigger: { trigger: '#about', start: 'top 80%' },
    });
    gsap.from('[data-brand]', {
        y: 16, opacity: 0, duration: 0.5, stagger: 0.05, ease: 'power2.out',
        scrollTrigger: { trigger: '[data-brand]', start: 'top 95%' },
    });

    // the phone mockup and its swoosh stay still. Only the glass badges in front of it and the soft
    // glows behind move: badges pop in, then every [data-depth] layer drifts at its own speed while
    // scrolling (positive = towards the viewer, negative = deep background) for the 3D feel.
    gsap.from('[data-badge]', {
        y: 30, scale: 0.92, opacity: 0, duration: 0.8, stagger: 0.15, ease: 'back.out(1.6)',
        scrollTrigger: { trigger: '#about', start: 'top 70%' },
    });
    $$('[data-depth]').forEach((el) => {
        const depth = Number(el.dataset.depth) || 0;
        gsap.fromTo(el, { y: depth * 0.6 }, {
            y: -depth * 0.6,
            ease: 'none',
            scrollTrigger: { trigger: '#about', start: 'top bottom', end: 'bottom top', scrub: true },
        });
    });

    // cards: float up with a soft tilt, staggered
    gsap.from('[data-card]', {
        y: 70, rotateX: 10, opacity: 0, duration: 0.9, stagger: 0.12, ease: 'power3.out',
        transformPerspective: 1200,
        scrollTrigger: { trigger: '#services', start: 'top 85%' },
    });

    // footer columns
    gsap.from('[data-footer-col]', {
        y: 30, opacity: 0, duration: 0.7, stagger: 0.1, ease: 'power2.out',
        scrollTrigger: { trigger: '#contact', start: 'top 90%' },
    });
});
