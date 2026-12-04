document.querySelectorAll('[data-brand-logo]').forEach((logo) => {
    const image = logo.querySelector('img');
    const fallback = logo.querySelector('.brand-logo-fallback');
    const showFallback = () => {
        image.hidden = true;
        fallback.hidden = false;
    };
    image.addEventListener('error', showFallback, {once: true});
    if (image.complete && image.naturalWidth === 0) showFallback();
});

const menuButton = document.querySelector('.menu-toggle');
const navigation = document.querySelector('#navigation');
if (menuButton && navigation) {
    menuButton.hidden = false;
    document.documentElement.classList.add('js');
    const closeMenu = () => {
        menuButton.setAttribute('aria-expanded', 'false');
        navigation.classList.remove('is-open');
    };
    menuButton.addEventListener('click', () => {
        const open = menuButton.getAttribute('aria-expanded') !== 'true';
        menuButton.setAttribute('aria-expanded', String(open));
        navigation.classList.toggle('is-open', open);
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && navigation.classList.contains('is-open')) {
            closeMenu();
            menuButton.focus();
        }
    });
    navigation.addEventListener('click', (event) => {
        if (event.target.closest('a')) closeMenu();
    });
    window.matchMedia('(min-width: 801px)').addEventListener('change', closeMenu);
}

const languageSelect = document.querySelector('.language-selector select');
if (languageSelect) {
    languageSelect.addEventListener('change', () => languageSelect.form.requestSubmit());
}

const carousel = document.querySelector('[data-carousel]');
if (carousel) {
    const slides = [...carousel.querySelectorAll('[data-carousel-slide]')];
    const choices = [...carousel.querySelectorAll('[data-carousel-select]')];
    const status = carousel.querySelector('[data-carousel-status]');
    let active = -1;
    const showSlide = (index) => {
        const next = (index + slides.length) % slides.length;
        if (next === active) return;
        slides.forEach((slide, position) => {
            if (position !== next) slide.querySelectorAll('video').forEach((video) => video.pause());
            slide.hidden = position !== next;
        });
        choices.forEach((choice, position) => choice.setAttribute('aria-pressed', String(position === next)));
        status.textContent = status.dataset.format.replace(':position', String(next + 1)).replace(':total', String(slides.length));
        active = next;
    };
    choices.forEach((choice, index) => choice.addEventListener('click', () => showSlide(index)));
    carousel.querySelector('[data-carousel-prev]').addEventListener('click', () => showSlide(active - 1));
    carousel.querySelector('[data-carousel-next]').addEventListener('click', () => showSlide(active + 1));
    carousel.addEventListener('keydown', (event) => {
        if (event.target !== carousel && !event.target.closest('[data-carousel-controls]')) return;
        const target = {ArrowLeft: active - 1, ArrowRight: active + 1, Home: 0, End: slides.length - 1}[event.key];
        if (target === undefined) return;
        event.preventDefault();
        showSlide(target);
    });
    showSlide(0);
    carousel.querySelectorAll('[data-carousel-controls]').forEach((control) => { control.hidden = false; });
}
