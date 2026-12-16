const navigationToggle = document.querySelector('[data-nav-toggle]');
const navigation = document.querySelector('[data-main-nav]');

if (navigationToggle && navigation) {
    document.documentElement.classList.add('js-ready');

    const closeNavigation = () => {
        navigation.classList.remove('is-open');
        navigationToggle.setAttribute('aria-expanded', 'false');
        navigationToggle.setAttribute('aria-label', 'Buka menu navigasi');
    };

    navigationToggle.addEventListener('click', () => {
        const isOpen = navigationToggle.getAttribute('aria-expanded') === 'true';

        navigationToggle.setAttribute('aria-expanded', String(!isOpen));
        navigationToggle.setAttribute('aria-label', isOpen ? 'Buka menu navigasi' : 'Tutup menu navigasi');
        navigation.classList.toggle('is-open', !isOpen);
    });

    navigation.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', closeNavigation);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeNavigation();
            navigationToggle.focus();
        }
    });

    window.matchMedia('(min-width: 681px)').addEventListener('change', closeNavigation);
}
