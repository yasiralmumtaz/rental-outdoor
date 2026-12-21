const region = document.querySelector('[data-toast-region]');
const template = document.querySelector('[data-toast-template]');

const icons = {
    success: 'check',
    error: 'alert',
    info: 'info',
};

function renderIcon(type) {
    const wrapper = document.createElement('span');
    wrapper.innerHTML = '';
    const svgNS = 'http://www.w3.org/2000/svg';
    const svg = document.createElementNS(svgNS, 'svg');
    svg.setAttribute('viewBox', '0 0 24 24');
    svg.setAttribute('fill', 'none');
    svg.setAttribute('stroke', 'currentColor');
    svg.setAttribute('stroke-width', '2');
    svg.setAttribute('stroke-linecap', 'round');
    svg.setAttribute('stroke-linejoin', 'round');
    svg.setAttribute('class', 'h-3 w-3');
    const path = document.createElementNS(svgNS, 'path');

    if (type === 'error') {
        path.setAttribute('d', 'M12 9v4m0 4h.01M10.3 4.3 2.6 18a1 1 0 0 0 .9 1.5h17a1 1 0 0 0 .9-1.5L13.7 4.3a1 1 0 0 0-1.8 0Z');
    } else if (type === 'info') {
        path.setAttribute('d', 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0-14v1m0 4v1');
    } else {
        path.setAttribute('d', 'M5 13l4 4L19 7');
    }

    svg.appendChild(path);
    return svg;
}

function show(message, type = 'success', duration = 4000) {
    if (!region || !template) return;

    const node = template.content.cloneNode(true);
    const item = node.querySelector('[data-toast-item]');
    const messageEl = node.querySelector('[data-toast-message]');
    const iconWrap = node.querySelector('[data-toast-icon]');

    messageEl.textContent = message;
    iconWrap.replaceChildren(renderIcon(type));

    if (type === 'error') {
        iconWrap.classList.remove('bg-forest-800');
        iconWrap.classList.add('bg-[#b42318]');
    } else if (type === 'info') {
        iconWrap.classList.remove('bg-forest-800');
        iconWrap.classList.add('bg-sky-500');
    }

    region.appendChild(item);

    const dismiss = () => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(-6px)';
        item.style.transition = 'opacity 0.2s ease, transform 0.2s ease';
        setTimeout(() => item.remove(), 220);
    };

    item.querySelector('[data-toast-dismiss]')?.addEventListener('click', dismiss);
    setTimeout(dismiss, duration);
}

window.toast = { show };
