async function copyText(text) {
    if (navigator.clipboard && window.isSecureContext) {
        await navigator.clipboard.writeText(text);
        return;
    }

    const area = document.createElement('textarea');
    area.value = text;
    area.setAttribute('readonly', '');
    area.style.position = 'fixed';
    area.style.opacity = '0';
    document.body.appendChild(area);
    area.select();
    document.execCommand('copy');
    area.remove();
}

document.addEventListener('click', async (event) => {
    const trigger = event.target.closest('[data-copy]');
    if (!trigger) return;

    event.preventDefault();
    const value = trigger.getAttribute('data-copy');

    try {
        await copyText(value);
        const original = trigger.getAttribute('data-copy-label') || trigger.textContent.trim();
        if (trigger.hasAttribute('data-copy-label')) {
            trigger.textContent = 'Tersalin';
            setTimeout(() => {
                trigger.textContent = original;
            }, 1600);
        }
        window.toast?.show('Disalin ke papan klip', 'success', 2200);
    } catch {
        window.toast?.show('Tidak dapat menyalin teks', 'error');
    }
});
