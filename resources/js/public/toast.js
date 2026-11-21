/** Dismissible flash toast; auto-hides unless the visitor is hovering or focused on it. */
export function initToast() {
    const toast = document.getElementById('flash-toast');
    if (!toast) return;

    const dismiss = () => toast.remove();
    toast.querySelector('[data-dismiss-toast]')?.addEventListener('click', dismiss);

    const delay = Number(toast.dataset.autodismiss || 0);
    if (!delay) return;

    let timer = setTimeout(dismiss, delay);
    const pause = () => clearTimeout(timer);
    const resume = () => {
        clearTimeout(timer);
        timer = setTimeout(dismiss, delay / 2);
    };
    toast.addEventListener('mouseenter', pause);
    toast.addEventListener('mouseleave', resume);
    toast.addEventListener('focusin', pause);
    toast.addEventListener('focusout', resume);
}
