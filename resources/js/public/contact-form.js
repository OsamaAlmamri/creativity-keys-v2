/**
 * Contact form (partials/landing/contact): focus the error summary after a failed submit,
 * and show a sending state that also blocks double submits.
 */
export function initContactForm() {
    const form = document.querySelector('[data-contact-form]');
    if (!form) return;

    // After a failed submit the page reloads at #contact; move focus to the error summary once the
    // browser has finished jumping to the fragment, so screen readers announce what to fix.
    const errors = document.querySelector('[data-form-errors]');
    if (errors) {
        const focusErrors = () => requestAnimationFrame(() => errors.focus());
        if (document.readyState === 'complete') focusErrors();
        else window.addEventListener('load', focusErrors, { once: true });
    }

    form.addEventListener('submit', () => {
        const button = form.querySelector('[data-submit]');
        if (!button || button.disabled) return;

        button.disabled = true;
        button.setAttribute('aria-busy', 'true');
        button.querySelector('[data-submit-icon]')?.classList.add('hidden');
        button.querySelector('[data-submit-spinner]')?.classList.remove('hidden');
        const label = button.querySelector('[data-submit-label]');
        if (label) label.textContent = 'جاري الإرسال...';
    });
}
