import { HighlandScene } from '../three/HighlandScene.js';
import { initScrollMotion, gsap } from '../animations/scrollMotion.js';

const hero = document.querySelector('[data-highland-hero]');
const canvasHost = document.querySelector('[data-highland-canvas]');
const heroCopy = document.querySelector('[data-hero-copy]');

if (canvasHost) {
    const scene = new HighlandScene(canvasHost);

    let copyTween = null;
    if (hero && heroCopy && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        copyTween = gsap.to(heroCopy, {
            y: -44,
            opacity: 0.22,
            ease: 'none',
            scrollTrigger: {
                trigger: hero,
                start: 'top top',
                end: '72% top',
                scrub: 0.6,
            },
        });
    }

    const cleanupMotion = initScrollMotion({
        heroSection: hero,
        onProgress: (progress) => scene.setScrollProgress(progress),
    });

    window.addEventListener('pagehide', () => {
        copyTween?.scrollTrigger?.kill();
        copyTween?.kill();
        cleanupMotion?.();
        scene.dispose();
    }, { once: true });
}
