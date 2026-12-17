document.querySelectorAll('[data-quantity-selector]').forEach((root) => {
    const input = root.querySelector('[data-quantity-input]');
    const display = root.querySelector('[data-quantity-display]');
    const decBtn = root.querySelector('[data-quantity-dec]');
    const incBtn = root.querySelector('[data-quantity-inc]');
    if (!input || !display || !decBtn || !incBtn) return;

    const min = Number(root.dataset.min ?? 1);
    const max = Number(root.dataset.max ?? 99);

    function sync() {
        const value = Number(input.value);
        display.textContent = String(value);
        decBtn.disabled = value <= min;
        incBtn.disabled = value >= max;
        root.dispatchEvent(new CustomEvent('quantity:change', { detail: { value }, bubbles: true }));
    }

    decBtn.addEventListener('click', () => {
        const value = Number(input.value);
        if (value > min) {
            input.value = String(value - 1);
            sync();
        }
    });

    incBtn.addEventListener('click', () => {
        const value = Number(input.value);
        if (value < max) {
            input.value = String(value + 1);
            sync();
        }
    });

    sync();
});
