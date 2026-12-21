const openers = document.querySelectorAll('[data-mobile-nav-open]');
const closers = document.querySelectorAll('[data-mobile-nav-close]');
const backdrops = document.querySelectorAll('[data-mobile-nav-backdrop]');

function openNav(id = null) {
    const nav = id
        ? document.getElementById(id)
        : document.querySelector('[data-mobile-nav]');
    if (!nav) return;

    nav.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    openers.forEach((btn) => btn.setAttribute('aria-expanded', 'true'));

    const focusTarget = nav.querySelector('[data-mobile-nav-close], a, button');
    focusTarget?.focus();
}

function closeNav() {
    document.querySelectorAll('[data-mobile-nav]').forEach((nav) => {
        nav.classList.add('hidden');
    });
    document.body.style.overflow = '';
    openers.forEach((btn) => btn.setAttribute('aria-expanded', 'false'));
}

openers.forEach((btn) => {
    btn.addEventListener('click', () => {
        openNav(btn.getAttribute('aria-controls'));
    });
});

closers.forEach((btn) => btn.addEventListener('click', closeNav));
backdrops.forEach((el) => el.addEventListener('click', closeNav));

document.querySelectorAll('[data-mobile-nav-link]').forEach((link) => {
    link.addEventListener('click', closeNav);
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeNav();
});

document.querySelectorAll('[data-dropdown]').forEach((dropdown) => {
    const toggle = dropdown.querySelector('[data-dropdown-toggle]');
    const panel = dropdown.querySelector('[data-dropdown-panel]');
    if (!toggle || !panel) return;

    toggle.addEventListener('click', (event) => {
        event.stopPropagation();
        const isOpen = !panel.classList.contains('hidden');
        panel.classList.toggle('hidden', isOpen);
        toggle.setAttribute('aria-expanded', String(!isOpen));
    });

    document.addEventListener('click', (event) => {
        if (!dropdown.contains(event.target)) {
            panel.classList.add('hidden');
            toggle.setAttribute('aria-expanded', 'false');
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            panel.classList.add('hidden');
            toggle.setAttribute('aria-expanded', 'false');
        }
    });
});
