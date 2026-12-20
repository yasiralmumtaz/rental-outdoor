import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export function initScrollMotion({ heroSection, onProgress } = {}) {
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (heroSection && onProgress) {
        ScrollTrigger.create({
            trigger: heroSection,
            start: 'top top',
            end: 'bottom top',
            scrub: reduced ? false : 0.6,
            onUpdate: (self) => onProgress(self.progress),
        });
    }

    if (reduced) {
        document.querySelectorAll('[data-reveal]').forEach((el) => {
            el.style.opacity = '1';
            el.style.transform = 'none';
        });
        return () => ScrollTrigger.getAll().forEach((t) => t.kill());
    }

    gsap.utils.toArray('[data-reveal]').forEach((el) => {
        gsap.fromTo(
            el,
            { opacity: 0, y: 28 },
            {
                opacity: 1,
                y: 0,
                duration: 0.75,
                ease: 'power2.out',
                scrollTrigger: {
                    trigger: el,
                    start: 'top 88%',
                    toggleActions: 'play none none none',
                },
            }
        );
    });

    gsap.utils.toArray('[data-stagger]').forEach((group) => {
        const children = group.children;
        gsap.fromTo(
            children,
            { opacity: 0, y: 22 },
            {
                opacity: 1,
                y: 0,
                duration: 0.6,
                stagger: 0.08,
                ease: 'power2.out',
                scrollTrigger: {
                    trigger: group,
                    start: 'top 85%',
                    toggleActions: 'play none none none',
                },
            }
        );
    });

    return () => {
        ScrollTrigger.getAll().forEach((trigger) => trigger.kill());
    };
}

export { gsap, ScrollTrigger };
