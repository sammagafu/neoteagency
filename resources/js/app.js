import './bootstrap';

import Alpine from 'alpinejs';
import { initQuillEditors } from './quill-editor';

window.Alpine = Alpine;
Alpine.start();

const prefersReducedMotion = () =>
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const initWow = () => {
    const nodes = document.querySelectorAll('.wow');
    if (!nodes.length) return;

    if (prefersReducedMotion() || !('IntersectionObserver' in window)) {
        nodes.forEach((el) => {
            el.style.visibility = 'visible';
            el.classList.add('animate__animated');
        });
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const animation = el.dataset.wowAnimation || 'fadeInUp';
                const delay = el.dataset.wowDelay || '0s';
                const duration = el.dataset.wowDuration || '0.9s';

                el.style.setProperty('--animate-delay', delay);
                el.style.setProperty('--animate-duration', duration);
                el.style.visibility = 'visible';
                el.classList.add('animate__animated', `animate__${animation}`);
                observer.unobserve(el);
            });
        },
        { threshold: 0.15, rootMargin: '0px 0px -6% 0px' }
    );

    nodes.forEach((el) => {
        el.style.visibility = 'hidden';
        observer.observe(el);
    });
};

const initReveal = () => {
    const items = document.querySelectorAll('.reveal');
    if (!items.length) return;

    if (prefersReducedMotion() || !('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -8% 0px' }
    );

    items.forEach((el) => observer.observe(el));
};

const initParallax = () => {
    const layers = document.querySelectorAll('[data-parallax]');
    if (!layers.length || prefersReducedMotion()) return;

    let ticking = false;

    const update = () => {
        const scrollY = window.scrollY || window.pageYOffset;
        layers.forEach((layer) => {
            const speed = parseFloat(layer.dataset.parallax || '0.25');
            const rect = layer.parentElement?.getBoundingClientRect();
            if (!rect) return;

            // Only animate while the section is near the viewport
            if (rect.bottom < 0 || rect.top > window.innerHeight) return;

            const offset = (rect.top + rect.height / 2 - window.innerHeight / 2) * speed * -1;
            layer.style.transform = `translate3d(0, ${offset.toFixed(2)}px, 0) scale(1.12)`;
        });
        ticking = false;
    };

    const onScroll = () => {
        if (!ticking) {
            window.requestAnimationFrame(update);
            ticking = true;
        }
    };

    update();
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });
};

const initNav = () => {
    const header = document.querySelector('[data-site-header]');
    const toggle = document.querySelector('[data-nav-toggle]');
    const panel = document.querySelector('[data-nav-panel]');

    if (header) {
        const onDark = header.classList.contains('is-on-dark');
        const onScroll = () => {
            const scrolled = window.scrollY > 24;
            header.classList.toggle('is-scrolled', scrolled);
            if (onDark) {
                // Keep brand logo red; only swap nav text contrast when the bar goes paper.
                header.classList.toggle('text-paper', !scrolled);
                header.classList.toggle('text-ink', scrolled);
            }
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    if (toggle && panel) {
        const setOpen = (open) => {
            panel.classList.toggle('is-open', open);
            panel.classList.toggle('hidden', !open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            document.body.classList.toggle('overflow-hidden', open);
        };

        toggle.addEventListener('click', () => {
            setOpen(!panel.classList.contains('is-open'));
        });

        panel.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setOpen(false));
        });
    }
};

const initHeroVideo = () => {
    document.querySelectorAll('video.hero-video').forEach((video) => {
        video.muted = true;
        video.playsInline = true;
        const play = () => {
            const attempt = video.play();
            if (attempt && typeof attempt.catch === 'function') {
                attempt.catch(() => {
                    const resume = () => {
                        video.play().catch(() => {});
                        window.removeEventListener('pointerdown', resume);
                    };
                    window.addEventListener('pointerdown', resume, { once: true });
                });
            }
        };
        if (video.readyState >= 2) {
            play();
        } else {
            video.addEventListener('loadeddata', play, { once: true });
        }
    });
};

const initWatchReel = () => {
    const button = document.querySelector('[data-watch-reel]');
    const hero = document.querySelector('[data-reel-hero]');
    const video = hero?.querySelector('video.hero-video');
    if (!button || !hero || !video) return;

    const syncLabel = () => {
        button.textContent = video.muted ? 'Sound on' : 'Sound off';
    };

    button.addEventListener('click', () => {
        video.muted = !video.muted;
        const attempt = video.play();
        if (attempt && typeof attempt.catch === 'function') {
            attempt.catch(() => {
                video.muted = true;
                video.play().catch(() => {});
                syncLabel();
            });
        }
        syncLabel();
    });

    syncLabel();
};

const initSiteLoader = () => {
    const loader = document.querySelector('[data-site-loader]');
    if (!loader) return;

    const finish = () => {
        loader.classList.add('is-done');
        window.setTimeout(() => loader.remove(), 600);
        try {
            sessionStorage.setItem('neotelabs-loader-seen', '1');
        } catch (_) {
            /* ignore */
        }
    };

    let alreadySeen = false;
    try {
        alreadySeen = sessionStorage.getItem('neotelabs-loader-seen') === '1';
    } catch (_) {
        alreadySeen = false;
    }

    if (alreadySeen || prefersReducedMotion()) {
        finish();
        return;
    }

    const minMs = 1100;
    const started = performance.now();
    const dismiss = () => {
        const wait = Math.max(0, minMs - (performance.now() - started));
        window.setTimeout(finish, wait);
    };

    if (document.readyState === 'complete') {
        dismiss();
    } else {
        window.addEventListener('load', dismiss, { once: true });
    }
};

document.addEventListener('DOMContentLoaded', () => {
    initSiteLoader();
    initWow();
    initReveal();
    initParallax();
    initNav();
    initHeroVideo();
    initWatchReel();
    initQuillEditors();
});
