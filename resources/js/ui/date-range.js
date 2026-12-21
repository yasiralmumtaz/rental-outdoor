document.querySelectorAll('[data-date-range]').forEach((root) => {
    const pickup = root.querySelector('[data-pickup-date]');
    const ret = root.querySelector('[data-return-date]');
    const error = root.querySelector('[data-date-error]');
    const summary = root.querySelector('[data-date-summary]');
    if (!pickup || !ret) return;

    const today = new Date();
    today.setHours(0, 0, 0, 0);

    function formatDisplay(dateStr) {
        if (!dateStr) return '';
        const date = new Date(dateStr + 'T00:00:00');
        return date.toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' });
    }

    function daysBetween(a, b) {
        const start = new Date(a + 'T00:00:00');
        const end = new Date(b + 'T00:00:00');
        return Math.round((end - start) / 86400000);
    }

    function validate() {
        let message = '';

        if (pickup.value) {
            const pickupDate = new Date(pickup.value + 'T00:00:00');
            if (pickupDate < today) {
                message = 'Tanggal pengambilan tidak boleh di masa lalu.';
            }
        }

        if (!message && pickup.value && ret.value) {
            const days = daysBetween(pickup.value, ret.value);
            if (days < 1) {
                message = 'Tanggal pengembalian harus setelah tanggal pengambilan.';
            } else if (summary) {
                summary.textContent = `${formatDisplay(pickup.value)} - ${formatDisplay(ret.value)} (${days} hari sewa)`;
            }
        } else if (summary) {
            summary.textContent = 'Pilih tanggal untuk menghitung durasi sewa.';
        }

        if (error) {
            error.textContent = message;
            error.classList.toggle('hidden', !message);
        }

        ret.setCustomValidity(message);
        root.dispatchEvent(new CustomEvent('dates:change', {
            detail: {
                pickup: pickup.value,
                returnDate: ret.value,
                valid: !message && !!pickup.value && !!ret.value,
            },
            bubbles: true,
        }));

        return !message;
    }

    pickup.addEventListener('change', () => {
        if (pickup.value) {
            const next = new Date(pickup.value + 'T00:00:00');
            next.setDate(next.getDate() + 1);
            ret.min = next.toISOString().slice(0, 10);
            if (ret.value && ret.value <= pickup.value) {
                ret.value = ret.min;
            }
        }
        validate();
    });

    ret.addEventListener('change', validate);

    if (pickup.value && ret.value) validate();
});
