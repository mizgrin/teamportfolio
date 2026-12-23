/**
 * Developer Styleguide interactions: click-to-copy tokens & active sub-nav sync.
 *
 * Only runs when [data-styleguide] is present on the page.
 *
 * @package TeamPortfolio
 */

export function initStyleguide() {
    const root = document.querySelector('[data-styleguide]');
    if (!root) return;

    const toast = root.querySelector('[data-sg-toast]');
    let toastTimer = null;

    const showToast = (message) => {
        if (!toast) return;
        toast.textContent = message;
        toast.classList.add('is-visible');
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(() => {
            toast.classList.remove('is-visible');
        }, 1800);
    };

    root.querySelectorAll('[data-copy]').forEach((el) => {
        el.addEventListener('click', async () => {
            const value = el.getAttribute('data-copy');
            if (!value) return;

            try {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    await navigator.clipboard.writeText(value);
                } else {
                    const temp = document.createElement('textarea');
                    temp.value = value;
                    temp.style.position = 'fixed';
                    temp.style.opacity = '0';
                    document.body.appendChild(temp);
                    temp.select();
                    document.execCommand('copy');
                    document.body.removeChild(temp);
                }
                showToast(`Copied: ${value}`);
            } catch {
                showToast(`Value: ${value}`);
            }
        });
    });

    const navLinks = root.querySelectorAll('[data-sg-nav]');
    const sections = root.querySelectorAll('.sg-section[id]');

    if (navLinks.length && sections.length && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    const id = entry.target.getAttribute('id');
                    navLinks.forEach((link) => {
                        link.classList.toggle('is-active', link.getAttribute('href') === `#${id}`);
                    });
                });
            },
            { rootMargin: '-30% 0px -60% 0px' }
        );

        sections.forEach((section) => observer.observe(section));
    }
}
