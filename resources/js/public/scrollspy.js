/**
 * Highlights the menu link of the home page section currently in view
 * (links carry data-section-link="<section id>", see components/nav-link).
 */
export function initScrollspy() {
    const links = Array.from(document.querySelectorAll('[data-section-link]'));
    const ids = [...new Set(links.map((link) => link.dataset.sectionLink))];
    const sections = ids.map((id) => document.getElementById(id)).filter(Boolean);
    if (!sections.length || !('IntersectionObserver' in window)) return;

    const setActive = (id) => {
        links.forEach((link) => {
            link.toggleAttribute('data-active', link.dataset.sectionLink === id);
        });
    };

    // A section counts as "current" when it crosses the band just below the header.
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) setActive(entry.target.id);
        });
    }, { rootMargin: '-30% 0px -65% 0px' });

    sections.forEach((section) => observer.observe(section));
}
