/*
 * Klever landing page motion — GSAP + ScrollTrigger ("antigravity": floating, layered, weightless).
 *
 * Rules:
 *  - Never animate an element that has a CSS `transition` (GSAP and CSS transitions fight and the
 *    tween stalls). Animate a wrapper (data-card / data-cta-item) and keep hover transitions inside.
 *  - Every element is fully visible in the HTML; animations only set START states via gsap.from(),
 *    so no-JS and reduced-motion users get a complete, static page.
 *  - prefers-reduced-motion: reduce  => no animation at all (gsap.matchMedia condition).
 *  - Only transform / opacity / clip-path are animated (no box-shadow or filter tweening).
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const $ = (sel, root = document) => root.querySelector(sel);
const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
const fmt = new Intl.NumberFormat('en-US');

/* --- nav background once the page scrolls (not an animation, always on) ----------------- */
function initNav() {
    const nav = $('[data-nav]');
    if (!nav) return;
    const scrolled = ['border-white/10', 'bg-abyss/80', 'backdrop-blur-md']; // Tailwind classes, no custom CSS
    const update = () => scrolled.forEach((c) => nav.classList.toggle(c, window.scrollY > 24));
    update();
    window.addEventListener('scroll', update, { passive: true });
}

/* --- hero: intro timeline, isometric stack, floating chips, scroll + pointer depth ----- */
function hero({ desktop }) {
    const heroEl = $('[data-hero]');
    if (!heroEl) return;
    const stack = $('[data-iso]');
    const layers = $$('[data-layer]');
    const chips = $$('[data-chip]');

    // explicit 3D start so GSAP owns the transform (Tailwind's centring uses the `translate` property)
    gsap.set(stack, { rotationX: 54, rotationZ: -38, transformPerspective: 0 });
    layers.forEach((l) => gsap.set(l, { z: Number(l.dataset.depth || 0) }));

    const intro = gsap.timeline({ defaults: { ease: 'power3.out' } });
    intro
        .from('[data-hero-kicker]', { y: 16, opacity: 0, duration: 0.6 })
        .from('[data-hero-title] > span', { yPercent: 60, rotationX: -35, opacity: 0, duration: 0.9, stagger: 0.12, transformOrigin: '50% 100%' }, '-=0.3')
        .from('[data-hero-sub]', { y: 20, opacity: 0, duration: 0.7 }, '-=0.5')
        .from('[data-cta-item]', { y: 18, opacity: 0, duration: 0.6, stagger: 0.1 }, '-=0.45')
        .from('[data-hero-points] > *', { y: 14, opacity: 0, duration: 0.5, stagger: 0.08 }, '-=0.4')
        // the stack assembles: layers drop in from above, one by one (dominoes)
        .from(layers, { z: (i, el) => Number(el.dataset.depth || 0) + 260, opacity: 0, duration: 1.1, stagger: 0.14, ease: 'expo.out' }, 0.25)
        .from(stack, { rotationZ: -70, rotationX: 70, scale: 0.85, duration: 1.4, ease: 'expo.out' }, 0.2)
        .from(chips, { y: 30, opacity: 0, scale: 0.9, duration: 0.7, stagger: 0.12 }, 0.9)
        .from('[data-hero] [data-bar]', { scaleY: 0, transformOrigin: '50% 100%', duration: 0.8, stagger: 0.05 }, 1.0);

    // weightless idle float
    chips.forEach((chip, i) => {
        gsap.to(chip, { y: -10 - i * 4, duration: 2.6 + i * 0.4, ease: 'sine.inOut', repeat: -1, yoyo: true, delay: 1.6 + i * 0.2 });
    });
    gsap.to(stack, { y: -12, duration: 3.4, ease: 'sine.inOut', repeat: -1, yoyo: true, delay: 1.6 });

    // scrolling past the hero: layers spread apart in Z and the stack opens up
    const spread = gsap.timeline({
        scrollTrigger: { trigger: heroEl, start: 'top top', end: 'bottom top', scrub: 1 },
    });
    spread.to(stack, { rotationX: 38, rotationZ: -24, scale: 0.92, ease: 'none' }, 0);
    layers.forEach((l) => spread.to(l, { z: Number(l.dataset.depth || 0) * 2.2, ease: 'none' }, 0));
    spread.to(chips, { yPercent: (i) => -60 - i * 40, opacity: 0, ease: 'none' }, 0);

    // pointer depth (desktop only): foreground follows the cursor more than the background
    if (desktop) {
        const movers = [
            ...chips.map((el) => ({ el, k: Number(el.dataset.depth || 0.5) * 28 })),
            { el: stack, k: 10 },
        ].map(({ el, k }) => ({ k, x: gsap.quickTo(el, 'x', { duration: 0.8, ease: 'power3' }), y: gsap.quickTo(el, 'y', { duration: 0.8, ease: 'power3' }) }));
        const onMove = (e) => {
            const r = heroEl.getBoundingClientRect();
            const nx = (e.clientX - r.left) / r.width - 0.5;
            const ny = (e.clientY - r.top) / r.height - 0.5;
            movers.forEach((m) => { m.x(nx * m.k); m.y(ny * m.k); });
        };
        heroEl.addEventListener('pointermove', onMove);
        return () => heroEl.removeEventListener('pointermove', onMove);
    }
    return undefined;
}

/* --- background parallax: slower layers feel further away ------------------------------- */
function parallax() {
    $$('[data-parallax]').forEach((el) => {
        const speed = Number(el.dataset.parallax || 0.2);
        const section = el.closest('section') || el.parentElement;
        gsap.to(el, {
            yPercent: speed * 60,
            ease: 'none',
            scrollTrigger: { trigger: section, start: 'top top', end: 'bottom top', scrub: true },
        });
    });

    const dot = $('[data-scroll-dot]');
    if (dot) gsap.to(dot, { y: 12, opacity: 0.2, duration: 1.2, ease: 'power1.in', repeat: -1 });
    const cue = $('[data-scroll-cue]');
    if (cue) gsap.to(cue, { opacity: 0, scrollTrigger: { trigger: '[data-hero]', start: 'top top', end: '20% top', scrub: true } });
}

/* --- counters ---------------------------------------------------------------------------- */
function counters() {
    $$('[data-count]').forEach((el) => {
        const to = Number(el.dataset.count || 0);
        const state = { v: 0 };
        el.textContent = '0';
        gsap.to(state, {
            v: to,
            duration: 1.8,
            ease: 'power2.out',
            scrollTrigger: { trigger: el, start: 'top 85%', once: true },
            onUpdate: () => { el.textContent = fmt.format(Math.round(state.v)); },
        });
    });
}

/* --- generic reveals and staggered grids (0.1 s dominoes) --------------------------------- */
function reveals() {
    $$('[data-reveal]').forEach((el) => {
        gsap.from(el, {
            y: 48, opacity: 0, duration: 1, ease: 'power3.out',
            scrollTrigger: { trigger: el, start: 'top 82%', once: true },
        });
    });

    $$('[data-stagger]').forEach((grid) => {
        if (grid.closest('[data-hero]')) return;
        gsap.from($$('[data-card]', grid), {
            y: 64, rotationX: 14, opacity: 0, transformPerspective: 900, transformOrigin: '50% 0%',
            duration: 0.9, ease: 'power3.out', stagger: 0.1,
            scrollTrigger: { trigger: grid, start: 'top 80%', once: true },
        });
    });

    $$('section:not([data-hero]) [data-bar]').forEach((bar, i) => {
        gsap.from(bar, {
            scaleY: 0, transformOrigin: '50% 100%', duration: 0.7, ease: 'power2.out', delay: (i % 12) * 0.04,
            scrollTrigger: { trigger: bar, start: 'top 92%', once: true },
        });
    });
}

/* --- "How it works": pinned scroll story on desktop, simple reveals on mobile ------------- */
function flow({ desktop }) {
    const section = $('[data-flow]');
    if (!section) return;
    const line = $('[data-flow-line]', section);
    const steps = $$('[data-step]', section);
    const dots = $$('[data-step-dot]', section);

    if (desktop) {
        gsap.set(line, { scaleY: 0 });
        gsap.set(steps, { opacity: 0.25, x: 48, rotationY: -12, transformPerspective: 1000 });
        const tl = gsap.timeline({
            scrollTrigger: { trigger: section, start: 'top top', end: '+=160%', pin: true, scrub: 1, anticipatePin: 1 },
        });
        steps.forEach((step, i) => {
            const at = i * 1;
            tl.to(line, { scaleY: (i + 1) / steps.length, ease: 'none', duration: 1 }, at)
                .to(step, { opacity: 1, x: 0, rotationY: 0, ease: 'power2.out', duration: 0.6 }, at)
                .to(dots[i], { backgroundColor: '#ff5e14', borderColor: '#ff5e14', scale: 1.12, duration: 0.3 }, at + 0.2);
        });
        tl.to({}, { duration: 0.4 }); // short hold at the end before unpinning
    } else {
        gsap.from(line, { scaleY: 0, ease: 'none', scrollTrigger: { trigger: section, start: 'top 70%', end: 'bottom 60%', scrub: true } });
        steps.forEach((step) => gsap.from(step, {
            x: 30, opacity: 0, duration: 0.8, ease: 'power3.out',
            scrollTrigger: { trigger: step, start: 'top 85%', once: true },
        }));
    }
}

/* --- terminal: type the request, then stream the JSON in ---------------------------------- */
function terminal() {
    const box = $('[data-terminal]');
    if (!box) return;
    const tl = gsap.timeline({ scrollTrigger: { trigger: box, start: 'top 75%', once: true } });
    tl.from(box, { y: 60, rotationX: 10, opacity: 0, transformPerspective: 1000, duration: 0.9, ease: 'power3.out' });
    $$('[data-type]', box).forEach((line) => {
        const chars = Math.max(10, line.textContent.trim().length);
        tl.from(line, { clipPath: 'inset(0 100% 0 0)', duration: chars * 0.022, ease: `steps(${chars})` });
    });
    tl.from($$('[data-json]', box), { opacity: 0, x: -10, duration: 0.35, stagger: 0.07, ease: 'power2.out' }, '+=0.15');
}

/* --- portal mock: tilted glass panel lands flat as it scrolls into view ------------------- */
function portal() {
    const panel = $('[data-tilt]');
    if (!panel) return;
    gsap.fromTo(panel,
        { rotationX: 28, rotationY: -22, rotationZ: 4, y: 80, transformPerspective: 1400 },
        {
            rotationX: 6, rotationY: -6, rotationZ: 0, y: 0, ease: 'none',
            scrollTrigger: { trigger: '#portal', start: 'top bottom', end: 'center center', scrub: 1 },
        });
}

/* --- boot ---------------------------------------------------------------------------------- */
initNav();

const mm = gsap.matchMedia();
mm.add(
    {
        desktop: '(min-width: 1024px) and (prefers-reduced-motion: no-preference)',
        mobile: '(max-width: 1023px) and (prefers-reduced-motion: no-preference)',
    },
    (context) => {
        const { desktop } = context.conditions;
        const cleanup = hero({ desktop });
        parallax();
        counters();
        reveals();
        flow({ desktop });
        terminal();
        portal();

        return () => { if (typeof cleanup === 'function') cleanup(); };
    },
);

// fonts and images change layout heights: recalc trigger positions once everything is loaded
window.addEventListener('load', () => ScrollTrigger.refresh());
