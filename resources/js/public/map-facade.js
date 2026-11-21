/**
 * Replaces the map placeholder with the Google Maps iframe on request, so visitors who never
 * look at the map don't download Google's scripts (partials/landing/location).
 */
export function initMapFacade() {
    document.querySelectorAll('[data-map-facade]').forEach((facade) => {
        facade.querySelector('[data-map-load]')?.addEventListener('click', () => {
            const iframe = document.createElement('iframe');
            iframe.src = facade.dataset.src;
            iframe.title = facade.dataset.title || 'الخريطة';
            iframe.className = 'h-[420px] w-full rounded-tile border-0 lg:h-full lg:min-h-[500px]';
            iframe.allowFullscreen = true;
            iframe.referrerPolicy = 'no-referrer-when-downgrade';
            facade.replaceWith(iframe);
            iframe.focus();
        });
    });
}
