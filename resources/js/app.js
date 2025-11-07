const initMjcHeader = () => {
    const header = document.querySelector('[data-mjc-header]');
    if (!header) {
        return;
    }

    const toggle = header.querySelector('[data-mjc-toggle]');
    const navLinks = header.querySelectorAll('[data-mjc-link]');
    const lockScroll = (open) => {
        document.documentElement.classList.toggle('mjc-lock', open);
    };

    const setOpenState = (open) => {
        header.classList.toggle('is-nav-open', open);
        if (toggle) {
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
        lockScroll(open);
    };

    toggle?.addEventListener('click', () => {
        const nextState = !header.classList.contains('is-nav-open');
        setOpenState(nextState);
    });

    navLinks.forEach((link) => {
        link.addEventListener('click', () => {
            if (window.matchMedia('(max-width: 960px)').matches) {
                setOpenState(false);
            }
        });
    });

    window.addEventListener('resize', () => {
        if (!window.matchMedia('(max-width: 960px)').matches) {
            setOpenState(false);
        }
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMjcHeader);
} else {
    initMjcHeader();
}
