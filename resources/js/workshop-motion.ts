export function mountWorkshop(experience: HTMLElement) {
    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    const breakdown = experience.querySelector<HTMLElement>('[data-breakdown]');
    if (breakdown) setupBreakdown(breakdown, motion);

    if (motion.matches || !('IntersectionObserver' in window)) return;

    const reveal = (element: Element) => {
        element.classList.remove('garage-await');
        element.classList.add('is-revealed');
    };
    const observer = new IntersectionObserver((entries) => {
        for (const { target, isIntersecting } of entries) {
            if (!isIntersecting) continue;
            reveal(target);
            observer.unobserve(target);
        }
    }, { threshold: .12 });

    experience.querySelectorAll('[data-garage-reveal]').forEach((element) => {
        if (element.getBoundingClientRect().top > innerHeight) element.classList.add('garage-await');
        observer.observe(element);
        element.addEventListener('focusin', () => {
            reveal(element);
            observer.unobserve(element);
        }, { once: true });
    });
}

function setupBreakdown(breakdown: HTMLElement, motion: MediaQueryList) {
    const stage = breakdown.querySelector<HTMLElement>('[data-breakdown-stage]');
    const hotspotGroup = breakdown.querySelector<HTMLElement>('.garage-hotspots');
    if (!stage || !hotspotGroup) return;

    const layers = Array.from(breakdown.querySelectorAll<HTMLDetailsElement>('[data-breakdown-layer]'));
    const points = Array.from(hotspotGroup.querySelectorAll<HTMLButtonElement>('[data-breakdown-point]'));
    const sync = () => {
        const active = layers.find((layer) => layer.open)?.dataset.breakdownLayer;
        points.forEach((point) => point.setAttribute('aria-pressed', String(point.dataset.breakdownPoint === active)));

        if (active) stage.dataset.activeLayer = active;
        else delete stage.dataset.activeLayer;
    };

    points.forEach((point) => point.addEventListener('click', () => {
        const layer = layers.find((item) => item.dataset.breakdownLayer === point.dataset.breakdownPoint);
        if (!layer) return;

        layers.forEach((item) => { item.open = item === layer; });
        layer.querySelector('summary')?.focus({ preventScroll: true });
        if (layer.getBoundingClientRect().bottom > innerHeight) {
            layer.scrollIntoView({ block: 'nearest', behavior: motion.matches ? 'instant' : 'smooth' });
        }
        sync();
    }));
    layers.forEach((layer) => layer.addEventListener('toggle', sync));
    sync();
    hotspotGroup.hidden = false;

    if (!matchMedia('(hover: hover) and (pointer: fine)').matches) return;

    let frame = 0;
    let pointer: PointerEvent | undefined;
    const reset = () => {
        if (frame) cancelAnimationFrame(frame);
        frame = 0;
        pointer = undefined;
        stage.style.removeProperty('--garage-dx');
        stage.style.removeProperty('--garage-dy');
    };
    stage.addEventListener('pointermove', (event) => {
        if (motion.matches || event.pointerType === 'touch') return;
        pointer = event;
        if (frame) return;

        frame = requestAnimationFrame(() => {
            frame = 0;
            if (!pointer) return;
            const bounds = stage.getBoundingClientRect();
            const x = ((pointer.clientX - bounds.left) / bounds.width - .5) * 10;
            const y = ((pointer.clientY - bounds.top) / bounds.height - .5) * 8;
            stage.style.setProperty('--garage-dx', x.toFixed(1) + 'px');
            stage.style.setProperty('--garage-dy', y.toFixed(1) + 'px');
        });
    }, { passive: true });
    stage.addEventListener('pointerleave', reset);
    motion.addEventListener('change', reset);
}
