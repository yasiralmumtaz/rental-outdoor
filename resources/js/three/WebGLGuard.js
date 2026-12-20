export function supportsWebGL() {
    try {
        const canvas = document.createElement('canvas');
        const gl = canvas.getContext('webgl2') || canvas.getContext('webgl');
        if (!gl) return false;

        const extension = gl.getExtension('WEBGL_lose_context');
        extension?.loseContext();

        return true;
    } catch {
        return false;
    }
}

export function isMobileViewport() {
    return window.matchMedia('(max-width: 767px)').matches;
}

export function prefersReducedMotion() {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

export function pixelRatioCap() {
    return 2;
}

export function cloudDensity() {
    return isMobileViewport() ? 0.55 : 1;
}

export function mountFallback(container) {
    if (!container || container.dataset.fallbackMounted === 'true') return;

    container.dataset.fallbackMounted = 'true';
    container.innerHTML = `
        <div class="highland-fallback" aria-hidden="true">
            <div class="highland-fallback__sky"></div>
            <div class="highland-fallback__ridge highland-fallback__ridge--far"></div>
            <div class="highland-fallback__ridge highland-fallback__ridge--mid"></div>
            <div class="highland-fallback__ridge highland-fallback__ridge--near"></div>
            <div class="highland-fallback__tent"></div>
            <div class="highland-fallback__cloud highland-fallback__cloud--a"></div>
            <div class="highland-fallback__cloud highland-fallback__cloud--b"></div>
            <div class="highland-fallback__cloud highland-fallback__cloud--c"></div>
        </div>
    `;
}

export function initWebGLGuard(container) {
    if (!supportsWebGL()) {
        mountFallback(container);
        return { ok: false, cleanup: () => {} };
    }

    let contextLost = false;

    const onLost = (event) => {
        event.preventDefault();
        contextLost = true;
        mountFallback(container);
    };

    const canvas = container.querySelector('canvas');
    canvas?.addEventListener('webglcontextlost', onLost);

    return {
        ok: true,
        isContextLost: () => contextLost,
        cleanup: () => {
            canvas?.removeEventListener('webglcontextlost', onLost);
        },
    };
}
