export function mountCategoryRail(section: HTMLElement) {
    const viewport = section.querySelector<HTMLElement>('[data-category-viewport]');
    const track = section.querySelector<HTMLElement>('[data-category-track]');
    const controls = section.querySelector<HTMLElement>('[data-category-controls]');
    const expand = section.querySelector<HTMLButtonElement>('[data-category-expand]');
    const play = section.querySelector<HTMLButtonElement>('[data-category-play]');
    const previous = section.querySelector<HTMLButtonElement>('[data-category-prev]');
    const next = section.querySelector<HTMLButtonElement>('[data-category-next]');
    if (!viewport || !track || !controls || !expand || !play || !previous || !next) return;

    const originals = Array.from(track.children);
    if (originals.length < 2) return;

    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    const pauseIcon = play.querySelector('[data-category-pause-icon]');
    const playIcon = play.querySelector('[data-category-play-icon]');
    let copies: Element[] = [];
    let paused = false;
    let expanded = false;
    let nearby = false;
    let mouseOver = false;
    let holdTimer = 0;
    let frame = 0;
    let lastFrame = 0;
    let remainder = 0;
    let cycle = 0;

    function shouldRoll() {
        return cycle > 0 && nearby && !expanded && !paused && !mouseOver && !motion.matches
            && !holdTimer && !document.hidden && !viewport?.contains(document.activeElement);
    }

    function roll(now: number) {
        frame = 0;
        if (!shouldRoll() || !viewport) {
            updateMotion();
            return;
        }

        remainder += lastFrame ? Math.min(now - lastFrame, 40) * .028 : 0;
        lastFrame = now;
        const pixels = Math.floor(remainder);
        if (pixels) {
            const position = viewport.scrollLeft + pixels;
            viewport.scrollLeft = position >= cycle ? position - cycle : position;
            remainder -= pixels;
        }
        frame = requestAnimationFrame(roll);
    }

    function updateMotion() {
        const running = shouldRoll();
        section.toggleAttribute('data-category-playing', running);
        if (running && !frame) frame = requestAnimationFrame(roll);
        if (!running) {
            if (frame) cancelAnimationFrame(frame);
            frame = 0;
            lastFrame = 0;
        }
    }

    function updateControls() {
        if (!viewport || !play || !next || !previous) return;
        const maximum = viewport.scrollWidth - viewport.clientWidth;
        play.hidden = motion.matches || !cycle;
        play.setAttribute('aria-label', paused ? 'Play category motion' : 'Pause category motion');
        pauseIcon?.toggleAttribute('hidden', paused);
        playIcon?.toggleAttribute('hidden', !paused);
        previous.disabled = !cycle && viewport.scrollLeft < 2;
        next.disabled = !cycle && viewport.scrollLeft >= maximum - 2;
    }

    function measure() {
        if (!viewport || !track) return;
        const first = originals[0];
        const last = originals[originals.length - 1];
        const bounds = last.getBoundingClientRect().right - first.getBoundingClientRect().left;
        const shouldLoop = !expanded && !motion.matches && bounds > viewport.clientWidth - 10;

        if (shouldLoop && !copies.length) {
            copies = originals.map((item) => {
                const copy = item.cloneNode(true) as Element;
                copy.setAttribute('aria-hidden', 'true');
                copy.querySelector('a')?.setAttribute('tabindex', '-1');
                track.append(copy);
                return copy;
            });
        } else if (!shouldLoop && copies.length) {
            copies.forEach((item) => item.remove());
            copies = [];
        }

        cycle = copies.length ? copies[0].getBoundingClientRect().left - first.getBoundingClientRect().left : 0;
        updateControls();
        updateMotion();
    }

    function giveControl() {
        clearTimeout(holdTimer);
        holdTimer = window.setTimeout(() => {
            holdTimer = 0;
            updateMotion();
        }, 6500);
        updateMotion();
    }

    function scrollCards(direction: number) {
        if (!viewport) return;
        giveControl();
        const step = originals[1].getBoundingClientRect().left - originals[0].getBoundingClientRect().left;
        if (cycle && direction < 0 && viewport.scrollLeft < 2) viewport.scrollLeft = cycle;
        if (cycle && direction > 0 && viewport.scrollLeft >= cycle) viewport.scrollLeft -= cycle;
        viewport.scrollBy({ left: step * direction, behavior: motion.matches ? 'instant' : 'smooth' });
    }

    expand.addEventListener('click', () => {
        expanded = !expanded;
        section.classList.toggle('is-expanded', expanded);
        expand.setAttribute('aria-expanded', String(expanded));
        const label = Array.from(expand.childNodes).find((node) => node.nodeType === Node.TEXT_NODE);
        if (label) label.textContent = expanded ? 'Show rolling view ' : 'Show all categories ';
        controls.querySelector('.category-transport')?.toggleAttribute('hidden', expanded);
        viewport.scrollLeft = 0;
        measure();
    });

    play.addEventListener('click', () => {
        paused = !paused;
        updateControls();
        updateMotion();
    });
    previous.addEventListener('click', () => scrollCards(-1));
    next.addEventListener('click', () => scrollCards(1));
    viewport.addEventListener('pointerenter', (event) => {
        if (event.pointerType === 'mouse') mouseOver = true;
        updateMotion();
    });
    viewport.addEventListener('pointerleave', () => {
        mouseOver = false;
        updateMotion();
    });
    viewport.addEventListener('pointerdown', giveControl, { passive: true });
    viewport.addEventListener('wheel', giveControl, { passive: true });
    viewport.addEventListener('focusin', updateMotion);
    viewport.addEventListener('focusout', () => queueMicrotask(updateMotion));
    viewport.addEventListener('scroll', () => { if (!cycle) updateControls(); }, { passive: true });
    document.addEventListener('visibilitychange', updateMotion);
    motion.addEventListener('change', measure);

    if ('IntersectionObserver' in window) {
        new IntersectionObserver(([entry]) => {
            nearby = entry.isIntersecting;
            updateMotion();
        }, { threshold: .3 }).observe(viewport);
    } else {
        nearby = true;
    }
    new ResizeObserver(measure).observe(viewport);
    controls.hidden = false;
    measure();
}
