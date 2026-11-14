/*
 * Klever API docs behaviour (replaces Scribe's theme JS, lodash and jets).
 * Scribe's tryitout.js is still used for "Try it out"; it only needs `_.set`.
 */

// --- tiny lodash shim for tryitout.js: _.set(obj, 'filter[brand]', v) ------------------
window._ = window._ || {
    set(obj, path, value) {
        const keys = String(path).match(/[^.[\]]+/g) || [];
        let cur = obj;
        keys.forEach((k, i) => {
            if (i === keys.length - 1) {
                cur[k] = value;
            } else {
                if (cur[k] === undefined || typeof cur[k] !== 'object') {
                    cur[k] = /^\d+$/.test(keys[i + 1]) ? [] : {};
                }
                cur = cur[k];
            }
        });
        return obj;
    },
};

const LANG_KEY = 'klever-docs-language';

function setLanguage(lang) {
    try {
        localStorage.setItem(LANG_KEY, lang);
    } catch (e) {
        /* private mode */
    }
    document.querySelectorAll('[data-lang]').forEach((el) => {
        el.hidden = el.dataset.lang !== lang;
    });
    document.querySelectorAll('[data-lang-tab]').forEach((btn) => {
        const active = btn.dataset.langTab === lang;
        btn.setAttribute('aria-selected', active ? 'true' : 'false');
        btn.classList.toggle('bg-white/15', active);
        btn.classList.toggle('text-white', active);
        btn.classList.toggle('text-slate-400', !active);
    });
}

function initLanguages() {
    const langs = JSON.parse(document.body.dataset.languages || '[]');
    let saved = null;
    try {
        saved = localStorage.getItem(LANG_KEY);
    } catch (e) {
        /* ignore */
    }
    setLanguage(langs.includes(saved) ? saved : langs[0]);
    document.querySelectorAll('[data-lang-tab]').forEach((btn) => {
        btn.addEventListener('click', () => setLanguage(btn.dataset.langTab));
    });
}

function initSidebar() {
    const sidebar = document.getElementById('docs-sidebar');
    const backdrop = document.getElementById('docs-backdrop');
    const open = (on) => {
        sidebar.classList.toggle('-translate-x-full', !on);
        backdrop.hidden = !on;
    };
    document.getElementById('docs-menu')?.addEventListener('click', () => open(true));
    backdrop?.addEventListener('click', () => open(false));
    sidebar.querySelectorAll('a[href^="#"]').forEach((a) => a.addEventListener('click', () => {
        if (window.innerWidth < 1024) open(false);
    }));
}

function initSearch() {
    const input = document.getElementById('docs-search');
    if (!input) return;
    input.addEventListener('input', () => {
        const term = input.value.trim().toLowerCase();
        document.querySelectorAll('[data-nav-group]').forEach((group) => {
            let any = false;
            group.querySelectorAll('[data-nav-item]').forEach((item) => {
                const hit = !term || item.textContent.toLowerCase().includes(term);
                item.hidden = !hit;
                any = any || hit;
            });
            const titleHit = group.querySelector('[data-nav-title]')?.textContent.toLowerCase().includes(term);
            group.hidden = term && !any && !titleHit;
        });
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === '/' && document.activeElement?.tagName !== 'INPUT') {
            e.preventDefault();
            input.focus();
        }
    });
}

function initScrollSpy() {
    const links = new Map();
    document.querySelectorAll('#docs-sidebar a[href^="#"]').forEach((a) => links.set(a.getAttribute('href').slice(1), a));
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            const link = links.get(entry.target.id);
            if (!link) return;
            links.forEach((l) => l.removeAttribute('aria-current'));
            link.setAttribute('aria-current', 'true');
        });
    }, { rootMargin: '-80px 0px -70% 0px' });
    document.querySelectorAll('main [id]').forEach((el) => links.has(el.id) && observer.observe(el));
}

function initCopy() {
    document.querySelectorAll('[data-copy]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const target = document.getElementById(btn.dataset.copy)?.querySelector('[data-lang]:not([hidden]) code, code');
            if (!target) return;
            await navigator.clipboard.writeText(target.innerText);
            const label = btn.textContent;
            btn.textContent = 'Copied';
            setTimeout(() => { btn.textContent = label; }, 1500);
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initLanguages();
    initSidebar();
    initSearch();
    initScrollSpy();
    initCopy();
    if (window.hljs) window.hljs.highlightAll();
});
