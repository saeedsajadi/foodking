export function initCursor({ reduceMotion = false } = {}) {
    if (reduceMotion) return;
    if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

    const el = document.getElementById('fk-cursor');
    if (!el) return;

    document.documentElement.classList.add('cursor-none-lg');

    let x = -100;
    let y = -100;
    let targetX = -100;
    let targetY = -100;
    let hovering = false;
    let hidden = true;
    let raf = 0;

    const render = () => {
        x += (targetX - x) * 0.18;
        y += (targetY - y) * 0.18;
        el.style.transform = `translate3d(${x}px, ${y}px, 0)`;
        raf = requestAnimationFrame(render);
    };

    const move = (event) => {
        targetX = event.clientX;
        targetY = event.clientY;
        hidden = false;
        el.dataset.hidden = 'false';
        hovering = Boolean(event.target.closest?.('a, button, input, textarea, select, [data-cursor="hover"]'));
        el.dataset.hovering = hovering ? 'true' : 'false';
    };

    const leave = () => {
        hidden = true;
        el.dataset.hidden = 'true';
    };

    window.addEventListener('mousemove', move, { passive: true });
    document.addEventListener('mouseleave', leave);
    raf = requestAnimationFrame(render);

    window.addEventListener('pagehide', () => {
        cancelAnimationFrame(raf);
        window.removeEventListener('mousemove', move);
        document.removeEventListener('mouseleave', leave);
        document.documentElement.classList.remove('cursor-none-lg');
    });
}
