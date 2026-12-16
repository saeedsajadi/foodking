const clamp = (value, min = 0, max = 1) => Math.min(max, Math.max(min, value));
const lerp = (from, to, t) => from + (to - from) * t;

function piecewise(value, stops) {
    for (let i = 0; i < stops.length - 1; i++) {
        const [a, va] = stops[i];
        const [b, vb] = stops[i + 1];
        if (value <= b) {
            const t = clamp((value - a) / Math.max(1, b - a));
            return lerp(va, vb, t);
        }
    }
    return stops[stops.length - 1][1];
}

export function initScrollMotion({ reduceMotion = false } = {}) {
    const header = document.querySelector('[data-site-header]');
    const hero = document.querySelector('[data-hero]');
    const heroImage = document.querySelector('[data-hero-image]');
    const heroLogo = document.querySelector('[data-hero-logo]');
    const headerLogo = document.querySelector('[data-header-logo]');
    const headerWordmark = document.querySelector('[data-header-wordmark]');
    const story = document.querySelector('[data-story]');
    const storyImage = document.querySelector('[data-story-image]');
    const journey = document.querySelector('[data-journey]');
    const journeyTrack = document.querySelector('[data-journey-track]');
    const journeyProgress = document.querySelector('[data-journey-progress]');
    const footer = document.querySelector('[data-footer]');
    const footerLogo = document.querySelector('[data-footer-logo]');

    const supportsStyles = typeof CSS !== 'undefined' && typeof CSS.supports === 'function';
    const supportsScrollTimeline = supportsStyles && CSS.supports('animation-timeline', 'scroll()');
    const supportsViewTimeline = supportsStyles && CSS.supports('animation-timeline', 'view()');
    const useNativeLogoAnimation = !reduceMotion && supportsScrollTimeline;
    const useNativeFooterAnimation = !reduceMotion && supportsViewTimeline;
    const shouldSmoothScroll = !useNativeLogoAnimation
        && window.matchMedia('(pointer: coarse)').matches;

    let vh = window.innerHeight;
    let journeyTravel = 0;
    let ticking = false;
    let targetY = window.scrollY;
    let currentY = targetY;
    let smoothRaf = 0;
    let lastFrameTime = 0;

    const measureJourney = () => {
        if (!journey || !journeyTrack) return;

        if (window.innerWidth < 768) {
            journey.style.height = '';
            journeyTravel = 0;
            return;
        }

        journeyTravel = Math.max(0, journeyTrack.offsetWidth - window.innerWidth);
        journey.style.height = `${vh + journeyTravel}px`;
    };

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            entry.target.classList.toggle('is-visible', entry.isIntersecting);
        });
    }, { rootMargin: '-10% 0px -10% 0px', threshold: 0 });

    const maskObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                maskObserver.unobserve(entry.target);
            }
        });
    }, { rootMargin: '-8% 0px', threshold: 0 });

    document.querySelectorAll('.reveal').forEach((el) => {
        if (reduceMotion) {
            el.classList.add('is-visible');
        } else {
            revealObserver.observe(el);
        }
    });

    document.querySelectorAll('.mask-line > span').forEach((el) => {
        if (reduceMotion) {
            el.classList.add('is-visible');
        } else {
            maskObserver.observe(el);
        }
    });

    const render = (y) => {
        if (header) {
            const startScrolled = header.dataset.startScrolled === 'true';
            const scrolled = startScrolled || y > 40;
            header.dataset.scrolled = scrolled ? 'true' : 'false';
        }

        if (hero && heroLogo) {
            const heroProgress = clamp(y / Math.max(1, hero.offsetHeight));
            if (heroImage) {
                heroImage.style.setProperty('--hero-image-y', `${lerp(0, 22, heroProgress)}%`);
                heroImage.style.setProperty('--hero-image-scale', String(lerp(1.05, 1.18, heroProgress)));
            }

            if (!useNativeLogoAnimation) {
                const heroScale = piecewise(y, [[0, 1], [200, 0.5], [400, 0.2]]);
                const heroX = piecewise(y, [[0, 0], [200, -22], [400, -44]]);
                const heroY = piecewise(y, [[0, 0], [200, 5], [400, 8]]);
                const heroOpacity = piecewise(y, [[200, 1], [400, 0]]);
                heroLogo.style.setProperty('--hero-logo-scale', String(heroScale));
                heroLogo.style.setProperty('--hero-logo-x', `${heroX}vw`);
                heroLogo.style.setProperty('--hero-logo-y', `${heroY}vh`);
                heroLogo.style.setProperty('--hero-logo-opacity', String(heroOpacity));

                if (headerLogo) {
                    headerLogo.style.setProperty('--header-logo-scale', String(piecewise(y, [[0, 0.15], [200, 0.5], [400, 1]])));
                    headerLogo.style.setProperty('--header-logo-opacity', String(piecewise(y, [[0, 0], [200, 0.3], [400, 1]])));
                    headerLogo.style.setProperty('--header-logo-y', `${piecewise(y, [[0, -20], [200, -5], [400, 0]])}px`);
                }
                if (headerWordmark) {
                    headerWordmark.style.setProperty('--header-logo-opacity', String(piecewise(y, [[0, 0], [200, 0.3], [400, 1]])));
                    headerWordmark.style.setProperty('--header-logo-y', `${piecewise(y, [[0, -20], [200, -5], [400, 0]])}px`);
                }
            }
        }

        if (story && storyImage) {
            const rect = story.getBoundingClientRect();
            const progress = clamp((vh - rect.top) / (rect.height + vh));
            storyImage.style.setProperty('--story-image-y', `${lerp(-12, 12, progress)}%`);
        }

        if (journey && journeyTrack) {
            const total = Math.max(1, journey.offsetHeight - vh);
            const progress = clamp(-journey.getBoundingClientRect().top / total);
            if (window.innerWidth >= 768) {
                journeyTrack.style.setProperty('--journey-x', `${-journeyTravel * progress}px`);
            }
            if (journeyProgress) {
                journeyProgress.style.setProperty('--journey-progress', `${progress * 100}%`);
            }
        }

        if (footer && footerLogo && !useNativeFooterAnimation) {
            const anchor = footerLogo.parentElement ?? footerLogo;
            const rect = anchor.getBoundingClientRect();
            const progress = clamp((vh - rect.top) / Math.max(1, rect.height));
            footerLogo.style.setProperty('--footer-logo-scale', String(lerp(0.35, 1, progress)));
            footerLogo.style.setProperty('--footer-logo-opacity', String(progress));
            footerLogo.style.setProperty('--footer-logo-y', `${lerp(48, 0, progress)}px`);
        }
    };

    const smoothStep = (time) => {
        const delta = lastFrameTime ? Math.min(50, time - lastFrameTime) : 16.67;
        lastFrameTime = time;

        const alpha = 1 - Math.exp(-delta / 90);
        currentY += (targetY - currentY) * alpha;
        const settled = Math.abs(targetY - currentY) < 0.1;

        if (settled) {
            currentY = targetY;
        }

        render(currentY);

        if (settled) {
            smoothRaf = 0;
            lastFrameTime = 0;
            return;
        }

        smoothRaf = requestAnimationFrame(smoothStep);
    };

    const onScroll = () => {
        if (shouldSmoothScroll) {
            targetY = window.scrollY;
            if (!smoothRaf) {
                lastFrameTime = 0;
                smoothRaf = requestAnimationFrame(smoothStep);
            }
            return;
        }

        if (ticking) return;
        ticking = true;
        requestAnimationFrame(() => {
            render(window.scrollY);
            ticking = false;
        });
    };

    const onResize = () => {
        vh = window.innerHeight;
        measureJourney();

        if (shouldSmoothScroll) {
            if (smoothRaf) {
                cancelAnimationFrame(smoothRaf);
                smoothRaf = 0;
            }
            lastFrameTime = 0;
            targetY = window.scrollY;
            currentY = targetY;
            render(currentY);
            return;
        }

        onScroll();
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onResize);
    measureJourney();
    targetY = window.scrollY;
    currentY = targetY;
    render(currentY);
}
