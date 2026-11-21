/**
 * Home page gallery: category filters and the photo lightbox.
 * Markup: partials/landing/gallery.blade.php. Directions follow RTL:
 * ArrowLeft / swipe right go to the next photo.
 */
export function initGallery() {
    const grid = document.getElementById('gallery-grid');
    const lightbox = document.getElementById('galleryLightbox');
    if (!grid || !lightbox) return;

    const items = Array.from(grid.querySelectorAll('.gallery-item'));
    const img = document.getElementById('galleryLightboxImg');
    const title = document.getElementById('galleryLightboxTitle');
    const category = document.getElementById('galleryLightboxCategory');
    const desc = document.getElementById('galleryLightboxDesc');
    const counter = document.getElementById('galleryLightboxCounter');
    const closeBtn = document.getElementById('galleryClose');
    const prevBtn = document.getElementById('galleryPrev');
    const nextBtn = document.getElementById('galleryNext');

    let current = 0;
    let opener = null;

    const visibleItems = () => items.filter((item) => !item.hidden);

    function show(index) {
        const visible = visibleItems();
        if (!visible.length) return;
        current = ((index % visible.length) + visible.length) % visible.length;

        const { gallerySrc, galleryTitle = '', galleryDesc = '', galleryCategory = '' } = visible[current].dataset;
        img.src = gallerySrc;
        img.alt = galleryTitle;
        title.textContent = galleryTitle;
        desc.textContent = galleryDesc;
        desc.hidden = !galleryDesc;
        category.textContent = galleryCategory;
        category.hidden = !galleryCategory;
        counter.textContent = `${current + 1} / ${visible.length}`;
    }

    function open(item, trigger) {
        opener = trigger;
        show(Math.max(0, visibleItems().indexOf(item)));
        lightbox.hidden = false;
        lightbox.classList.add('is-open');
        document.body.style.overflow = 'hidden';
        closeBtn.focus();
    }

    function close() {
        lightbox.classList.remove('is-open');
        lightbox.hidden = true;
        document.body.style.overflow = '';
        opener?.focus();
    }

    items.forEach((item) => {
        item.querySelector('[data-gallery-open]')?.addEventListener('click', (event) => open(item, event.currentTarget));
    });

    closeBtn.addEventListener('click', close);
    prevBtn.addEventListener('click', () => show(current - 1));
    nextBtn.addEventListener('click', () => show(current + 1));

    lightbox.addEventListener('click', (event) => {
        if (event.target === lightbox || event.target.classList.contains('gallery-lightbox-content')) close();
    });

    lightbox.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') close();
        else if (event.key === 'ArrowLeft') show(current + 1);
        else if (event.key === 'ArrowRight') show(current - 1);
        else if (event.key === 'Tab') {
            // Keep focus inside the dialog.
            const focusable = [closeBtn, prevBtn, nextBtn];
            const index = focusable.indexOf(document.activeElement);
            event.preventDefault();
            focusable[(index + (event.shiftKey ? -1 : 1) + focusable.length) % focusable.length].focus();
        }
    });

    let touchStartX = 0;
    lightbox.addEventListener('touchstart', (event) => {
        touchStartX = event.changedTouches[0].screenX;
    }, { passive: true });
    lightbox.addEventListener('touchend', (event) => {
        const diff = event.changedTouches[0].screenX - touchStartX;
        if (Math.abs(diff) > 50) show(diff > 0 ? current + 1 : current - 1);
    }, { passive: true });

    // Category filters (buttons carry aria-pressed; styling comes from aria-pressed: variants).
    const filters = Array.from(document.querySelectorAll('#gallery-filters [data-filter]'));
    filters.forEach((button) => {
        button.addEventListener('click', () => {
            filters.forEach((other) => other.setAttribute('aria-pressed', String(other === button)));
            const filter = button.dataset.filter;
            items.forEach((item) => {
                item.hidden = filter !== 'all' && item.dataset.category !== filter;
            });
        });
    });
}
