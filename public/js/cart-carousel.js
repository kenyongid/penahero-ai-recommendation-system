// START Slideshow keranjang
document.querySelectorAll('[data-cart-carousel]').forEach(track => {
    if (track.children.length < 2) return;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const hasHover = window.matchMedia('(hover: hover)');
    let inView = false;
    let interactedAt = 0;

    const observer = new IntersectionObserver(([entry]) => {
        inView = entry.isIntersecting;
    }, { threshold: 0.25 });
    observer.observe(track);

    ['pointerdown', 'wheel', 'keydown'].forEach(event => {
        track.addEventListener(event, () => { interactedAt = Date.now(); }, { passive: true });
    });

    window.setInterval(() => {
        if (!inView || document.hidden || reducedMotion.matches || track.matches(':focus-within')
            || (hasHover.matches && track.matches(':hover')) || Date.now() - interactedAt < 7000) return;

        const max = track.scrollWidth - track.clientWidth;
        const step = track.children[1].offsetLeft - track.children[0].offsetLeft;
        if (max <= 0 || step <= 0) return;

        const next = track.scrollLeft >= max - 2 ? 0 : Math.min(max, track.scrollLeft + step);
        track.scrollTo({ left: next, behavior: 'smooth' });
    }, 4600);
});
// END Slideshow keranjang
