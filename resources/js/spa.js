const PAGE_CACHE = new Map();
const CACHE_TTL_MS = 60_000;
const MAX_CACHE_SIZE = 25;

const PRIVATE_PREFIXES = [
    '/admin',
    '/portal',
    '/teacher',
    '/cek-kelulusan',
    '/verifikasi',
    '/verify',
    '/login',
    '/logout',
    '/lupa-password',
    '/skl/',
    '/_error-preview',
];

function isCacheableUrl(url) {
    return !PRIVATE_PREFIXES.some((prefix) => url.pathname.startsWith(prefix));
}

function getCachedHtml(key) {
    const entry = PAGE_CACHE.get(key);
    if (!entry) return null;
    if (Date.now() - entry.ts > CACHE_TTL_MS) {
        PAGE_CACHE.delete(key);
        return null;
    }
    return entry.html;
}

function setCachedHtml(key, html) {
    if (PAGE_CACHE.size >= MAX_CACHE_SIZE) {
        const oldestKey = PAGE_CACHE.keys().next().value;
        if (oldestKey) PAGE_CACHE.delete(oldestKey);
    }
    PAGE_CACHE.set(key, { html, ts: Date.now() });
}

function ensureProgressBar() {
    let bar = document.getElementById('spa-progress-bar');
    if (!bar) {
        bar = document.createElement('div');
        bar.id = 'spa-progress-bar';
        bar.style.cssText =
            'position:fixed;top:0;left:0;height:2px;width:0;background:#0084f4;z-index:9999;pointer-events:none;transition:width 180ms ease,opacity 200ms ease;opacity:0;';
        document.body.appendChild(bar);
    }
    return bar;
}

function startBar() {
    const bar = ensureProgressBar();
    bar.style.opacity = '1';
    bar.style.width = '35%';
    requestAnimationFrame(() => {
        bar.style.width = '78%';
    });
}

function finishBar() {
    const bar = ensureProgressBar();
    bar.style.width = '100%';
    setTimeout(() => {
        bar.style.opacity = '0';
        setTimeout(() => {
            bar.style.width = '0';
        }, 200);
    }, 120);
}

function shouldInterceptLink(link, event) {
    if (!link) return false;
    if (event && (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0)) {
        return false;
    }
    if (link.hasAttribute('download') || link.dataset.noSpa !== undefined) return false;
    const target = link.getAttribute('target');
    if (target && target !== '_self') return false;

    const href = link.getAttribute('href');
    if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:') || href.startsWith('javascript:')) {
        return false;
    }

    let url;
    try {
        url = new URL(link.href, window.location.origin);
    } catch {
        return false;
    }

    if (url.origin !== window.location.origin) return false;
    if (PRIVATE_PREFIXES.some((p) => url.pathname.startsWith(p))) return false;
    if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) {
        return false;
    }

    return true;
}

async function fetchHtml(url) {
    const key = url.pathname + url.search;
    const cacheable = isCacheableUrl(url);

    if (cacheable) {
        const cached = getCachedHtml(key);
        if (cached) return { html: cached, finalUrl: url.href, fromCache: true };
    }

    const res = await fetch(url.href, {
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-SPA-Navigate': '1' },
        credentials: 'same-origin',
    });

    if (!res.ok || !res.headers.get('content-type')?.includes('text/html')) {
        return { fallbackUrl: res.url || url.href };
    }

    const html = await res.text();
    if (cacheable && res.url === url.href) {
        setCachedHtml(key, html);
    }

    return { html, finalUrl: res.url || url.href, fromCache: false };
}

function swapDocument(html, targetUrl, pushState = true, onReinit = null) {
    const currentRoot = document.getElementById('spa-root');
    if (!currentRoot) {
        window.location.href = targetUrl;
        return;
    }

    const doc = new DOMParser().parseFromString(html, 'text/html');
    const nextRoot = doc.getElementById('spa-root');
    if (!nextRoot) {
        window.location.href = targetUrl;
        return;
    }

    if (doc.title) {
        document.title = doc.title;
    }

    currentRoot.innerHTML = nextRoot.innerHTML;

    if (pushState) {
        window.history.pushState({ spa: true }, '', targetUrl);
    }

    if (window.Alpine && typeof window.Alpine.initTree === 'function') {
        window.Alpine.initTree(currentRoot);
    }

    if (typeof onReinit === 'function') {
        onReinit();
    }

    const parsed = new URL(targetUrl, window.location.origin);
    if (parsed.hash) {
        const targetEl = document.getElementById(parsed.hash.slice(1));
        if (targetEl) {
            targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
            return;
        }
    }
    window.scrollTo({ top: 0, behavior: 'instant' });
}

export function initSpa(onReinit) {
    if (!document.getElementById('spa-root')) return;

    document.addEventListener(
        'pointerenter',
        (event) => {
            const link = event.target?.closest?.('a');
            if (!shouldInterceptLink(link)) return;
            const url = new URL(link.href, window.location.origin);
            const key = url.pathname + url.search;
            if (!isCacheableUrl(url) || getCachedHtml(key)) return;
            fetchHtml(url).catch(() => {});
        },
        true
    );

    document.addEventListener('click', async (event) => {
        const link = event.target?.closest?.('a');
        if (!shouldInterceptLink(link, event)) return;

        event.preventDefault();
        const url = new URL(link.href, window.location.origin);
        startBar();

        try {
            const result = await fetchHtml(url);
            if (result.fallbackUrl) {
                window.location.href = result.fallbackUrl;
                return;
            }
            swapDocument(result.html, result.finalUrl, true, onReinit);
        } catch {
            window.location.href = url.href;
        } finally {
            finishBar();
        }
    });

    document.addEventListener('submit', async (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;
        if ((form.method || 'GET').toUpperCase() !== 'GET' || form.dataset.noSpa !== undefined) return;

        const actionUrl = new URL(form.action || window.location.href, window.location.origin);
        if (actionUrl.origin !== window.location.origin || PRIVATE_PREFIXES.some((p) => actionUrl.pathname.startsWith(p))) {
            return;
        }

        event.preventDefault();
        const params = new URLSearchParams(new FormData(form));
        actionUrl.search = params.toString();

        startBar();
        try {
            const result = await fetchHtml(actionUrl);
            if (result.fallbackUrl) {
                window.location.href = result.fallbackUrl;
                return;
            }
            swapDocument(result.html, result.finalUrl, true, onReinit);
        } catch {
            form.submit();
        } finally {
            finishBar();
        }
    });

    window.addEventListener('popstate', async () => {
        const url = new URL(window.location.href);
        if (PRIVATE_PREFIXES.some((p) => url.pathname.startsWith(p))) {
            window.location.reload();
            return;
        }

        startBar();
        try {
            const result = await fetchHtml(url);
            if (result.fallbackUrl) {
                window.location.reload();
                return;
            }
            swapDocument(result.html, result.finalUrl, false, onReinit);
        } catch {
            window.location.reload();
        } finally {
            finishBar();
        }
    });
}
