// START Slideshow beranda
document.querySelectorAll('[data-hero-carousel]').forEach(carousel => {
    const slides = [...carousel.querySelectorAll('.hero-slide')];
    if (slides.length < 2) return;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const hasHover = window.matchMedia('(hover: hover)');
    let index = 0;

    window.setInterval(() => {
        if (document.hidden || reducedMotion.matches || carousel.matches(':focus-within')
            || (hasHover.matches && carousel.matches(':hover'))) return;

        slides[index].hidden = true;
        index = (index + 1) % slides.length;
        slides[index].hidden = false;
    }, 5200);
});
// END Slideshow beranda
