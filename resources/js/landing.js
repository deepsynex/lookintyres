/*
 * Look In Tyres website motion (home, about) — GSAP + ScrollTrigger ("antigravity": floating, layered, weightless).
 *
 * Markup hooks (any page):
 *   data-hero-line / data-hero-bar  headline lines float up, then the orange bar draws in
 *   data-hero-bg                    hero photo drifts slower than the page (parallax)
 *   data-reveal                     floats up into view; siblings in the same section follow 0.1s apart
 *   data-reveal="tilt"              same, with a soft 3D tilt (cards, glass panels)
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

// ---- tabs (products page): [data-tabs] with [role=tab][aria-controls] + [role=tabpanel] ----
// Without JS every panel shows; with JS only the selected one. Arrow keys / Home / End move between tabs.
$$('[data-tabs]').forEach((root) => {
    const tabs = $$('[role="tab"]', root);
    const select = (tab, focus = false) => {
        tabs.forEach((t) => {
            const on = t === tab;
            t.setAttribute('aria-selected', String(on));
            t.tabIndex = on ? 0 : -1;
            const panel = document.getElementById(t.getAttribute('aria-controls'));
            if (panel) {
                panel.hidden = !on;
            }
        });
        if (focus) {
            tab.focus();
        }
        ScrollTrigger.refresh();
    };
    tabs.forEach((tab, i) => {
        tab.addEventListener('click', () => select(tab));
        tab.addEventListener('keydown', (e) => {
            const next = { ArrowRight: i + 1, ArrowLeft: i - 1, Home: 0, End: tabs.length - 1 }[e.key];
            if (next === undefined) {
                return;
            }
            e.preventDefault();
            select(tabs[(next + tabs.length) % tabs.length], true);
        });
    });
    select(tabs.find((t) => t.getAttribute('aria-selected') === 'true') ?? tabs[0]);
});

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

    // reveals: per section, in document order, dropping in like dominoes
    $$('section, footer').forEach((section) => {
        const items = $$('[data-reveal]', section).filter((el) => el.closest('section, footer') === section);
        if (!items.length) {
            return;
        }
        items.forEach((el, i) => {
            const tilt = el.dataset.reveal === 'tilt';
            gsap.from(el, {
                y: tilt ? 60 : 36,
                rotateX: tilt ? 8 : 0,
                transformPerspective: 1100,
                opacity: 0,
                duration: tilt ? 0.95 : 0.8,
                delay: (i % 6) * 0.1,
                ease: 'power3.out',
                scrollTrigger: { trigger: el, start: 'top 88%', once: true },
            });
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
