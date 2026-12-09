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
            duration: 0.9,
            ease: [0.16, 1, 0.3, 1],
            onUpdate: (latest) => {
                el.textContent = `${Math.round(latest)}${suffix}`;
            },
        });
    });
}

export function initMotion() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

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
            scroll(animate(heroCardsWrap, { y: [0, -22] }), {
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

    // 3. Per-Section Reveal + Staggered Children + Stat Count-Up (once per section)
    if (document.querySelector('[data-motion-reveal]')) {
        inView(
            '[data-motion-reveal]',
            (section) => {
                if (section.dataset.motionRevealed) {
                    return;
                }
                section.dataset.motionRevealed = '1';

                animate(
                    section,
                    { opacity: [0, 1], y: [22, 0] },
                    { duration: 0.55, ease: [0.16, 1, 0.3, 1] }
                );

                const items = section.querySelectorAll('[data-motion-item]');
                if (items.length > 0) {
                    animate(
                        items,
                        { opacity: [0, 1], y: [20, 0] },
                        {
                            duration: 0.52,
                            ease: [0.16, 1, 0.3, 1],
                            delay: stagger(0.07, { startDelay: 0.08 }),
                        }
                    );
                }

                initCountersWithin(section);
            },
            { amount: 0.14 }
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
