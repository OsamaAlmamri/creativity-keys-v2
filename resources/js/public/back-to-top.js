/** Shows the back-to-top button after scrolling down a screen's worth. */
export function initBackToTop() {
    const button = document.getElementById('backToTop');
    if (!button) return;

    let ticking = false;
    const update = () => {
        button.classList.toggle('is-visible', window.scrollY > 300);
        ticking = false;
    };

    window.addEventListener('scroll', () => {
        if (!ticking) {
            ticking = true;
            requestAnimationFrame(update);
        }
    }, { passive: true });
    update();

    button.addEventListener('click', () => {
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
        document.getElementById('main')?.focus({ preventScroll: true });
    });
}
