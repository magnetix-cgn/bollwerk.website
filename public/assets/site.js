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
const languageMenu = document.querySelector('.language-menu');
if (menuButton && navigation) {
    menuButton.hidden = false;
    document.documentElement.classList.add('js');
    const closeMenu = () => {
        menuButton.setAttribute('aria-expanded', 'false');
        navigation.classList.remove('is-open');
        if (languageMenu) languageMenu.open = false;
    };
    menuButton.addEventListener('click', () => {
        const open = menuButton.getAttribute('aria-expanded') !== 'true';
        menuButton.setAttribute('aria-expanded', String(open));
        navigation.classList.toggle('is-open', open);
        if (!open && languageMenu) languageMenu.open = false;
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && navigation.classList.contains('is-open') && !languageMenu?.open) {
            closeMenu();
            menuButton.focus();
        }
    });
    navigation.addEventListener('click', (event) => {
        if (event.target.closest('a')) closeMenu();
    });
    window.matchMedia('(min-width: 801px)').addEventListener('change', closeMenu);
}

if (languageMenu) {
    document.addEventListener('click', (event) => {
        if (!languageMenu.contains(event.target)) languageMenu.open = false;
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && languageMenu.open) {
            languageMenu.open = false;
            languageMenu.querySelector('summary').focus();
        }
    });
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

const narration = document.querySelector('[data-narration]');
if (narration) {
    const audio = narration.querySelector('audio');
    const toggle = narration.querySelector('[data-narration-toggle]');
    const label = narration.querySelector('[data-narration-label]');
    const stop = narration.querySelector('[data-narration-stop]');
    const status = narration.querySelector('[data-narration-status]');
    const update = () => {
        toggle.setAttribute('aria-pressed', String(!audio.paused && !audio.ended));
        label.textContent = audio.paused || audio.ended ? toggle.dataset.playLabel : toggle.dataset.pauseLabel;
    };
    toggle.hidden = false;
    stop.hidden = false;
    toggle.addEventListener('click', async () => {
        if (!audio.paused) {
            audio.pause();
            return;
        }
        status.textContent = '';
        try {
            await audio.play();
        } catch (error) {
            if (error.name !== 'AbortError') status.textContent = status.dataset.error;
            update();
        }
    });
    stop.addEventListener('click', () => {
        audio.pause();
        audio.currentTime = 0;
        update();
    });
    ['play', 'pause', 'ended', 'emptied'].forEach((event) => audio.addEventListener(event, update));
    audio.addEventListener('play', () => {
        document.querySelectorAll('video').forEach((video) => video.pause());
    });
    document.querySelectorAll('video').forEach((video) => video.addEventListener('play', () => audio.pause()));
    audio.addEventListener('error', () => {
        status.textContent = status.dataset.error;
        update();
    });
    window.addEventListener('pagehide', () => audio.pause());
}


document.querySelectorAll('[data-departures]').forEach((disclosure) => {
    disclosure.addEventListener('toggle', () => {
        const template = disclosure.querySelector('template');
        if (disclosure.open && template) template.replaceWith(template.content.cloneNode(true));
    });
});

document.querySelectorAll('[data-responsive-trailer]').forEach((video) => {
    const mobile = window.matchMedia('(max-width: 767px)');
    const selectTrailer = () => {
        video.pause();
        video.poster = mobile.matches ? video.dataset.posterPortrait : video.dataset.posterLandscape;
        video.src = mobile.matches ? video.dataset.portrait : video.dataset.landscape;
        video.load();
    };
    selectTrailer();
    mobile.addEventListener('change', selectTrailer);
});
