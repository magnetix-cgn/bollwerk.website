document.querySelectorAll('picture img').forEach((image) => {
    const useFallback = () => {
        image.closest('picture').querySelectorAll('source').forEach((source) => source.remove());
    };
    image.addEventListener('error', useFallback, {once: true});
    if (image.complete && image.naturalWidth === 0) useFallback();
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
