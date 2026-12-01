/*
 * Look In Tyres website motion (home, about) — GSAP + ScrollTrigger ("antigravity": floating, layered, weightless).
 *
 * Markup hooks (any page):
 *   data-hero-line / data-hero-bar  headline lines float up, then the orange bar draws in
 *   data-hero-bg                    hero photo drifts slower than the page (parallax)
 *   data-reveal                     no effect any more: every section shows at page load, nothing appears on scroll
 *   data-depth="-50"                background layer drifting on scroll (negative = deeper / slower)
 *
 * Rules:
 *  - The page is complete without JS: animations only set START states (gsap.from), so no-JS and
 *    reduced-motion visitors get the full static page.
 *  - prefers-reduced-motion: reduce => no animation at all (gsap.matchMedia).
 *  - Never animate an element that has a CSS `transition` (they fight); put data-reveal on a wrapper.
 *  - Only transform / opacity are animated. Images and the phone mockup never move on their own.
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

// ---- hero video: no autoplay for "reduce motion" visitors (they see the poster photo) ----
if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    $$('video[data-hero-video]').forEach((v) => {
        v.removeAttribute('autoplay');
        v.pause();
    });
}

// ---- motion ----
const mm = gsap.matchMedia();

mm.add('(prefers-reduced-motion: no-preference)', () => {
    // hero
    if ($('[data-hero-line]')) {
        gsap.timeline({ defaults: { ease: 'power3.out' } })
            .from('[data-hero-line]', { y: 36, opacity: 0, duration: 0.9, stagger: 0.12 })
            .from('[data-hero-bar]', { scaleX: 0, duration: 0.7 }, '-=0.4');
    }
    $$('[data-hero-bg]').forEach((bg) => {
        gsap.fromTo(bg, { yPercent: -4 }, {
            yPercent: 10,
            ease: 'none',
            scrollTrigger: { trigger: bg, start: 'top top', end: 'bottom top', scrub: true },
        });
    });

    // depth layers (soft glows) drift at their own speed while scrolling
    $$('[data-depth]').forEach((el) => {
        const depth = Number(el.dataset.depth) || 0;
        const section = el.closest('section, footer') ?? el;
        gsap.fromTo(el, { y: depth * 0.6 }, {
            y: -depth * 0.6,
            ease: 'none',
            scrollTrigger: { trigger: section, start: 'top bottom', end: 'bottom top', scrub: true },
        });
    });
});
