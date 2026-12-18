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

document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.passwordToggle);

        if (! input) {
            return;
        }

        const shouldShow = input.type === 'password';
        input.type = shouldShow ? 'text' : 'password';
        button.textContent = shouldShow ? 'Sembunyikan' : 'Tampilkan';
        button.setAttribute('aria-label', shouldShow ? 'Sembunyikan password' : 'Tampilkan password');
    });
});

const logoutModal = document.querySelector('[data-logout-modal]');

document.querySelectorAll('[data-logout-open]').forEach((button) => {
    button.addEventListener('click', () => {
        if (logoutModal) {
            logoutModal.hidden = false;
        }
    });
});

document.querySelector('[data-logout-close]')?.addEventListener('click', () => {
    if (logoutModal) {
        logoutModal.hidden = true;
    }
});

logoutModal?.addEventListener('click', (event) => {
    if (event.target === logoutModal) {
        logoutModal.hidden = true;
    }
});
