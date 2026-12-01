import './store-status.js';

document.addEventListener('DOMContentLoaded', function () {

    /* auth popup login regis*/
    const authOverlay = document.getElementById('authOverlay');

    window.openAuthPopup = function (which) {
        if (!authOverlay) return;
        const popups = {
            login: document.getElementById('loginPopup'),
            register: document.getElementById('registerPopup'),
            forgot: document.getElementById('forgotPopup'),
        };
        const target = popups[which] ? which : 'login';
        Object.keys(popups).forEach(function (name) {
            if (popups[name]) popups[name].style.display = name === target ? 'block' : 'none';
        });
        authOverlay.classList.add('open');
        document.body.style.overflow = 'hidden';
    };

    window.closeAuthPopup = function () {
        if (!authOverlay) return;
        authOverlay.classList.remove('open');
        document.body.style.overflow = '';
    };

    window.toggleAuthPassword = function (btn) {
        const input = btn.previousElementSibling;
        if (!input) return;
        input.type = input.type === 'password' ? 'text' : 'password';
    };

    if (authOverlay) {
        authOverlay.addEventListener('click', function (e) {
            if (e.target === authOverlay) {
                closeAuthPopup();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeAuthPopup();
        });

        const autoOpen = authOverlay.getAttribute('data-auth-open');
        if (autoOpen === 'login' || autoOpen === 'register' || autoOpen === 'forgot') {
            openAuthPopup(autoOpen);
        }
    }

    /* user nav dropdown */
    const userDropdown = document.getElementById('userDropdown');

    window.toggleUserMenu = function () {
        if (!userDropdown) return;
        userDropdown.classList.toggle('open');
    };

    if (userDropdown) {
        document.addEventListener('click', function (e) {
            const menu = document.querySelector('.user-menu');
            if (menu && !menu.contains(e.target)) {
                userDropdown.classList.remove('open');
            }
        });
    }

    /* hamburger menu mobile (navbar) */
    const hamburgerBtn = document.getElementById('hamburgerBtn');
    const mobileNavPanel = document.getElementById('mobileNavPanel');
    const mobileNavBackdrop = document.getElementById('mobileNavBackdrop');

    window.toggleMobileMenu = function () {
        if (!hamburgerBtn || !mobileNavPanel) return;
        hamburgerBtn.classList.toggle('open');
        mobileNavPanel.classList.toggle('open');
        if (mobileNavBackdrop) mobileNavBackdrop.classList.toggle('open');
        const isOpen = mobileNavPanel.classList.contains('open');
        hamburgerBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        document.body.style.overflow = isOpen ? 'hidden' : '';
    };

    if (hamburgerBtn && mobileNavPanel) {
        mobileNavPanel.querySelectorAll('.mobile-nav-link').forEach(function (link) {
            link.addEventListener('click', function () {
                hamburgerBtn.classList.remove('open');
                mobileNavPanel.classList.remove('open');
                if (mobileNavBackdrop) mobileNavBackdrop.classList.remove('open');
                hamburgerBtn.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            });
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 640) {
                hamburgerBtn.classList.remove('open');
                mobileNavPanel.classList.remove('open');
                if (mobileNavBackdrop) mobileNavBackdrop.classList.remove('open');
                hamburgerBtn.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            }
        });
    }

    /* language dropdown navbar */
    const langDropdown = document.getElementById('langDropdown');

    window.toggleLangMenu = function () {
        if (!langDropdown) return;
        langDropdown.classList.toggle('open');
    };

    if (langDropdown) {
        document.addEventListener('click', function (e) {
            const menu = document.querySelector('.lang-menu');
            if (menu && !menu.contains(e.target)) {
                langDropdown.classList.remove('open');
            }
        });
    }

});