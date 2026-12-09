import { animate, inView, scroll, stagger } from 'motion';

function initCountersWithin(container) {
    container.querySelectorAll('[data-motion-count]').forEach((el) => {
        if (el.dataset.motionCounted) {
            return;
        }
        el.dataset.motionCounted = '1';

        const target = Number.parseInt(el.dataset.motionCount || '0', 10);
        const suffix = el.dataset.motionSuffix || '';
        if (!Number.isFinite(target) || target <= 0) {
            return;
        }

        animate(0, target, {
            duration: 0.85,
            ease: [0.16, 1, 0.3, 1],
            onUpdate: (latest) => {
                el.textContent = `${Math.round(latest)}${suffix}`;
            },
        });
    });
}

function initPageTransitions() {
    const target = document.querySelector('main') || document.body;

    // Minimalist bottom-right percentage loader curtain (matches reference 1:1)
    const curtain = document.createElement('div');
    curtain.setAttribute('aria-hidden', 'true');
    curtain.className = 'fixed inset-0 z-[100] bg-[#f3f2ee] pointer-events-none flex items-end justify-end p-6 sm:p-10';
    curtain.innerHTML = `
        <div class="w-28 sm:w-36 space-y-2">
            <div class="flex items-baseline justify-end gap-0.5 tabular-nums">
                <span data-loader-num class="text-4xl sm:text-5xl font-bold tracking-tight text-[#0f172a] leading-none">0</span>
                <span class="text-sm sm:text-base font-bold text-[#0084f4] leading-none">%</span>
            </div>
            <div class="h-[1.5px] w-full bg-[#0f172a]/15 overflow-hidden">
                <div data-loader-bar class="h-full w-full bg-[#0f172a] origin-left" style="transform: scaleX(0);"></div>
            </div>
        </div>
    `;
    document.body.appendChild(curtain);

    const numEl = curtain.querySelector('[data-loader-num]');
    const barEl = curtain.querySelector('[data-loader-bar]');

    const setProgress = (pct) => {
        const clamped = Math.max(0, Math.min(100, Math.round(pct)));
        if (numEl) {
            numEl.textContent = String(clamped);
        }
        if (barEl) {
            barEl.style.transform = `scaleX(${clamped / 100})`;
        }
    };

    const runEnterReveal = (startPct = 0) => {
        curtain.style.opacity = '1';
        curtain.style.display = 'flex';
        setProgress(startPct);

        animate(startPct, 100, {
            duration: startPct > 0 ? 0.26 : 0.45,
            ease: [0.16, 1, 0.3, 1],
            onUpdate: (latest) => setProgress(latest),
        }).finished.then(() => {
            animate(
                curtain,
                { opacity: 0 },
                { duration: 0.24, ease: [0.4, 0, 0.2, 1] }
            ).finished.then(() => {
                curtain.style.display = 'none';
            });
            animate(
                target,
                { opacity: [0.4, 1], y: [8, 0] },
                { duration: 0.32, ease: [0.16, 1, 0.3, 1] }
            );
        });
    };

    const fromNav = sessionStorage.getItem('smk_page_nav') === '1';
    if (fromNav) {
        sessionStorage.removeItem('smk_page_nav');
    }
    runEnterReveal(fromNav ? 55 : 0);

    // Restore cleanly when returning via browser back/forward cache (bfcache)
    window.addEventListener('pageshow', (e) => {
        if (e.persisted) {
            sessionStorage.removeItem('smk_page_nav');
            curtain.style.opacity = '0';
            curtain.style.display = 'none';
            target.style.opacity = '1';
            target.style.transform = 'none';
        }
    });

    const startExitTransition = (onDone) => {
        sessionStorage.setItem('smk_page_nav', '1');
        curtain.style.display = 'flex';
        setProgress(0);
        animate(curtain, { opacity: [0, 1] }, { duration: 0.16, ease: [0.4, 0, 0.2, 1] });
        animate(0, 55, {
            duration: 0.22,
            ease: [0.16, 1, 0.3, 1],
            onUpdate: (latest) => setProgress(latest),
        }).finished.then(() => {
            if (onDone) {
                onDone();
            }
        });
    };

    document.addEventListener('submit', (e) => {
        if (!e.defaultPrevented && e.target.checkValidity()) {
            startExitTransition();
        }
    });

    // Trigger clean 0% -> 55% -> 100% transition on internal link clicks
    document.addEventListener('click', (e) => {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
            return;
        }
        const link = e.target.closest('a[href]');
        if (!link) {
            return;
        }
        const href = link.getAttribute('href') || '';
        if (
            href.startsWith('#') ||
            href.startsWith('mailto:') ||
            href.startsWith('tel:') ||
            href.startsWith('javascript:') ||
            link.hasAttribute('download') ||
            (link.target && link.target !== '_self')
        ) {
            return;
        }

        const url = new URL(link.href, window.location.origin);
        if (url.origin !== window.location.origin) {
            return;
        }
        if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) {
            return;
        }

        e.preventDefault();
        startExitTransition(() => {
            window.location.href = link.href;
        });
    });
}

function initSmoothAnchors() {
    document.querySelectorAll('a[href*="#"]').forEach((link) => {
        link.addEventListener('click', (e) => {
            const url = new URL(link.href, window.location.origin);
            if (url.pathname !== window.location.pathname || !url.hash) {
                return;
            }
            const target = document.querySelector(url.hash);
            if (!target) {
                return;
            }
            e.preventDefault();
            const targetY = Math.max(0, target.getBoundingClientRect().top + window.scrollY - 24);
            window.scrollTo({ top: targetY, behavior: 'smooth' });
            history.pushState(null, '', url.hash);
        });
    });
}

export function initMotion() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    initPageTransitions();
    initSmoothAnchors();

    // 1. Hero Orchestrated Entrance (GPU transform + opacity)
    const heroItems = document.querySelectorAll('[data-motion-hero]');
    if (heroItems.length > 0) {
        animate(
            heroItems,
            { opacity: [0, 1], y: [18, 0] },
            { duration: 0.55, ease: [0.16, 1, 0.3, 1], delay: stagger(0.07) }
        );
    }

    const heroCards = document.querySelectorAll('[data-motion-card]');
    if (heroCards.length > 0) {
        animate(
            heroCards,
            { opacity: [0, 1], y: [24, 0] },
            {
                type: 'spring',
                stiffness: 250,
                damping: 26,
                mass: 0.9,
                delay: stagger(0.08, { startDelay: 0.14 }),
            }
        );
    }

    // 2. Scroll-Bound Depth Scrubbing + Interactive 3D Pointer Tilt (desktop >= 768px)
    if (window.innerWidth >= 768) {
        const heroCardsWrap = document.querySelector('[data-motion-hero-cards]');
        if (heroCardsWrap) {
            scroll(animate(heroCardsWrap, { y: [0, -20] }), {
                target: heroCardsWrap,
                offset: ['start end', 'end start'],
            });
        }

        document.querySelectorAll('[data-motion-parallax]').forEach((el) => {
            scroll(animate(el, { y: [14, -14] }), {
                target: el,
                offset: ['start end', 'end start'],
            });
        });

        document.querySelectorAll('[data-motion-tilt]').forEach((card) => {
            card.addEventListener('pointermove', (e) => {
                const rect = card.getBoundingClientRect();
                const px = (e.clientX - rect.left) / rect.width - 0.5;
                const py = (e.clientY - rect.top) / rect.height - 0.5;
                card.style.transition = 'transform 80ms linear';
                card.style.transform = `perspective(1100px) rotateX(${(-py * 6).toFixed(2)}deg) rotateY(${(px * 7).toFixed(2)}deg) translateY(-4px)`;
            });

            card.addEventListener('pointerleave', () => {
                card.style.transition = 'transform 420ms cubic-bezier(0.16, 1, 0.3, 1)';
                card.style.transform = 'perspective(1100px) rotateX(0deg) rotateY(0deg) translateY(0px)';
            });
        });
    }

    // 3. Bi-Directional Before/After Section Reveal + Staggered Children + Stat Count-Up
    const revealSections = document.querySelectorAll('[data-motion-reveal]');
    if (revealSections.length > 0) {
        revealSections.forEach((section) => {
            const rect = section.getBoundingClientRect();
            const isInitiallyVisible = rect.top < window.innerHeight * 0.9 && rect.bottom > 0;
            if (!isInitiallyVisible) {
                section.style.opacity = '0';
                section.style.transform = 'translateY(24px)';
                section.querySelectorAll('[data-motion-item]').forEach((item) => {
                    item.style.opacity = '0';
                    item.style.transform = 'translateY(16px)';
                });
            }
        });

        inView(
            '[data-motion-reveal]',
            (section) => {
                animate(
                    section,
                    { opacity: 1, y: 0 },
                    { duration: 0.48, ease: [0.16, 1, 0.3, 1] }
                );

                const items = section.querySelectorAll('[data-motion-item]');
                if (items.length > 0) {
                    animate(
                        items,
                        { opacity: 1, y: 0 },
                        {
                            duration: 0.44,
                            ease: [0.16, 1, 0.3, 1],
                            delay: stagger(0.055, { startDelay: 0.05 }),
                        }
                    );
                }

                initCountersWithin(section);

                return () => {
                    const rect = section.getBoundingClientRect();
                    const exitY = rect.top < 0 ? -20 : 24;
                    animate(
                        section,
                        { opacity: 0, y: exitY },
                        { duration: 0.32, ease: [0.4, 0, 0.2, 1] }
                    );
                    if (items.length > 0) {
                        animate(
                            items,
                            { opacity: 0, y: rect.top < 0 ? -12 : 16 },
                            { duration: 0.25, ease: [0.4, 0, 0.2, 1] }
                        );
                    }
                };
            },
            { amount: 0.12 }
        );
    }

    // 4. Tactile Press Spring
    document.querySelectorAll('[data-motion-press]').forEach((el) => {
        el.addEventListener('pointerdown', () => {
            animate(el, { scale: 0.98 }, { duration: 0.1 });
        });
        const release = () => {
            animate(el, { scale: 1 }, { type: 'spring', stiffness: 400, damping: 25 });
        };
        el.addEventListener('pointerup', release);
        el.addEventListener('pointerleave', release);
    });
}
