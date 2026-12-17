function getModal(id) {
    return document.getElementById(id);
}

function openModal(id) {
    const modal = getModal(id);
    if (!modal) return;

    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    const focusable = modal.querySelector(
        'button:not([disabled]), [href], input:not([disabled]), select, textarea, [tabindex]:not([tabindex="-1"])'
    );
    focusable?.focus();
}

function closeModal(modal) {
    const target = typeof modal === 'string' ? getModal(modal) : modal;
    if (!target) return;

    target.classList.add('hidden');
    document.body.style.overflow = '';
}

document.addEventListener('click', (event) => {
    const opener = event.target.closest('[data-modal-open]');
    if (opener) {
        event.preventDefault();
        openModal(opener.getAttribute('data-modal-open'));
        return;
    }

    const closer = event.target.closest('[data-modal-close]');
    if (closer) {
        event.preventDefault();
        closeModal(closer.closest('[data-modal]'));
        return;
    }

    if (event.target.hasAttribute('data-modal-backdrop')) {
        closeModal(event.target.closest('[data-modal]'));
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    document.querySelectorAll('[data-modal]:not(.hidden)').forEach((modal) => {
        closeModal(modal);
    });
});

window.modal = { open: openModal, close: closeModal };
