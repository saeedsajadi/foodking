import Alpine from 'alpinejs';
import Lenis from 'lenis';
import { initScrollMotion } from './modules/scroll';
import { initCursor } from './modules/cursor';

window.Alpine = Alpine;

Alpine.data('siteHeader', () => ({
    open: false,
    toggle() {
        this.open = !this.open;
        document.documentElement.style.overflow = this.open ? 'hidden' : '';
    },
    close() {
        this.open = false;
        document.documentElement.style.overflow = '';
    },
}));

Alpine.data('heroCarousel', ({ count = 0, autoplay = 5 } = {}) => ({
    index: 0,
    count,
    timer: null,
    paused: false,
    init() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }
        if (autoplay > 0) this.start();
    },
    start() {
        this.stop();
        if (this.count < 2) return;
        this.timer = setInterval(() => {
            if (!this.paused) this.next();
        }, autoplay * 1000);
    },
    stop() {
        if (this.timer) clearInterval(this.timer);
        this.timer = null;
    },
    next() {
        this.index = (this.index + 1) % this.count;
    },
    prev() {
        this.index = (this.index - 1 + this.count) % this.count;
    },
    go(i) {
        this.index = i;
    },
    pause() {
        this.paused = true;
    },
    resume() {
        this.paused = false;
    },
    destroy() {
        this.stop();
    },
}));

Alpine.data('catalogFilter', ({ products = [] } = {}) => ({
    active: 'featured',
    products,
    setFilter(value) {
        this.active = value;
    },
    isVisible(category, featured) {
        if (this.active === 'all') return true;
        if (this.active === 'featured') {
            const hasFeatured = this.products.some((product) => product.featured);
            return hasFeatured ? Boolean(featured) : true;
        }
        return this.active === category;
    },
    get visibleCount() {
        return this.products.filter((p) => this.isVisible(p.category, p.featured)).length;
    },
}));

Alpine.data('productGallery', ({ count = 1 } = {}) => ({
    index: 0,
    count,
    go(i) {
        this.index = i;
    },
    next() {
        this.index = (this.index + 1) % this.count;
    },
    prev() {
        this.index = (this.index - 1 + this.count) % this.count;
    },
}));

Alpine.data('adminShell', () => ({ sidebarOpen: false }));

Alpine.data('imageUpload', () => ({
    preview: null,
    fileName: null,
    pick(event) {
        const file = event.target.files?.[0];
        if (!file) {
            this.preview = null;
            this.fileName = null;
            return;
        }
        this.fileName = file.name;
        this.preview = URL.createObjectURL(file);
    },
    clear() {
        this.preview = null;
        this.fileName = null;
    },
}));

Alpine.start();

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (!reduceMotion) {
    const lenis = new Lenis({
        lerp: 0.09,
        smoothWheel: true,
        wheelMultiplier: 1,
    });

    let rafId = 0;
    const raf = (time) => {
        lenis.raf(time);
        rafId = requestAnimationFrame(raf);
    };
    rafId = requestAnimationFrame(raf);

    document.addEventListener('click', (event) => {
        const link = event.target.closest?.('a[href^="#"]');
        if (!link) return;
        const href = link.getAttribute('href');
        if (!href || href === '#') return;
        const target = document.querySelector(href);
        if (!target) return;
        event.preventDefault();
        lenis.scrollTo(target, { offset: -8, duration: 1.4 });
    });

    window.addEventListener('pagehide', () => {
        cancelAnimationFrame(rafId);
        lenis.destroy();
    });
}

initScrollMotion({ reduceMotion });
initCursor({ reduceMotion });
