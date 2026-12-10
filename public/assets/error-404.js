(() => {
    const root = document.documentElement;
    const backButton = document.querySelector('[data-back-button]');
    const homeUrl = backButton?.dataset.homeUrl || '/';
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    const setPointer = (event) => {
        if (reducedMotion.matches) {
            return;
        }

        const point = event.touches ? event.touches[0] : event;

        if (!point) {
            return;
        }

        root.style.setProperty('--pointer-x', `${point.clientX}px`);
        root.style.setProperty('--pointer-y', `${point.clientY}px`);
    };

    window.addEventListener('pointermove', setPointer, { passive: true });
    window.addEventListener('touchstart', setPointer, { passive: true });
    window.addEventListener('touchmove', setPointer, { passive: true });

    backButton?.addEventListener('click', () => {
        if (window.history.length > 1) {
            window.history.back();
            return;
        }

        window.location.assign(homeUrl);
    });
})();
