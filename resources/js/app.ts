function bindNavigation() {
    const controls = Array.from(document.querySelectorAll<HTMLButtonElement>('[data-disclosure]'));
    const setOpen = (control: HTMLButtonElement, open: boolean) => {
        control.setAttribute('aria-expanded', String(open));
        const panel = document.getElementById(control.getAttribute('aria-controls') ?? '');
        if (panel) panel.hidden = !open;
    };
    controls.forEach((control) => control.addEventListener('click', () => {
        const wasOpen = control.getAttribute('aria-expanded') === 'true';
        controls.forEach((other) => setOpen(other, other === control && !wasOpen));
    }));
    document.addEventListener('click', (event) => {
        if (event.target instanceof HTMLElement && !event.target.closest('.nav-disclosure')) controls.forEach((control) => setOpen(control, false));
    });
    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        controls.filter((control) => control.getAttribute('aria-expanded') === 'true').forEach((control) => {
            setOpen(control, false);
            control.focus();
        });
    });
    document.querySelectorAll('.nav-disclosure').forEach((menu) => menu.addEventListener('focusout', (event) => {
        const target = (event as FocusEvent).relatedTarget;
        const control = menu.querySelector<HTMLButtonElement>('[data-disclosure]');
        if (control && target instanceof Node && !menu.contains(target)) setOpen(control, false);
    }));

    const drawer = document.querySelector<HTMLDialogElement>('#mobile-menu');
    const trigger = document.querySelector<HTMLButtonElement>('[data-menu-open]');
    trigger?.addEventListener('click', () => {
        drawer?.showModal();
        trigger.setAttribute('aria-expanded', 'true');
    });
    drawer?.querySelector('[data-menu-close]')?.addEventListener('click', () => drawer.close());
    drawer?.addEventListener('click', (event) => {
        if (event.target === drawer) drawer.close();
    });
    drawer?.addEventListener('close', () => {
        trigger?.setAttribute('aria-expanded', 'false');
        trigger?.focus();
    });
}


let enhancementStarted = false;
const enhanceStorefront = () => {
    if (enhancementStarted) return;
    enhancementStarted = true;
    void import('./storefront').then(({ mountStorefront }) => mountStorefront());
};

document.querySelector('[data-search-fallback]')?.addEventListener('focusin', enhanceStorefront, { once: true });
if (document.querySelector('[data-vehicle-island]')) {
    requestAnimationFrame(() => requestAnimationFrame(() => {
        if ('requestIdleCallback' in window) window.requestIdleCallback(enhanceStorefront, { timeout: 900 });
        else setTimeout(enhanceStorefront, 80);
    }));
}

document.querySelectorAll<HTMLElement>('[data-comparison]').forEach((element) => {
    const { before, after } = element.dataset;
    if (before && after) {
        void import('./comparison').then(({ mountComparison }) => mountComparison(element, before, after));
    }
});

if (!matchMedia('(prefers-reduced-motion: reduce)').matches && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => entries.forEach(({ target, isIntersecting }) => {
        if (!isIntersecting) return;
        target.classList.replace('will-reveal', 'is-visible');
        observer.unobserve(target);
    }), { threshold: .09 });
    document.querySelectorAll('[data-reveal]').forEach((element) => {
        element.classList.add('will-reveal');
        observer.observe(element);
    });
}

bindNavigation();

const gallery = document.querySelector<HTMLElement>('[data-gallery]');
if (gallery) {
    const main = gallery.querySelector<HTMLImageElement>('[data-gallery-main]');
    const zoom = gallery.querySelector<HTMLDialogElement>('dialog');
    const zoomImage = zoom?.querySelector('img');
    gallery.querySelectorAll<HTMLButtonElement>('[data-image]').forEach((button) => button.addEventListener('click', () => {
        if (!main || !button.dataset.image) return;
        main.src = button.dataset.image;
        main.alt = button.dataset.alt ?? '';
        gallery.querySelectorAll('[data-image]').forEach((thumb) => thumb.setAttribute('aria-pressed', String(thumb === button)));
    }));
    gallery.querySelector('[data-zoom-open]')?.addEventListener('click', () => {
        if (!main || !zoom || !zoomImage) return;
        zoomImage.src = main.src;
        zoomImage.alt = main.alt;
        zoom.showModal();
    });
    zoom?.querySelector('button')?.addEventListener('click', () => zoom.close());
}

const consent = document.querySelector<HTMLElement>('[data-consent]');
if (consent) {
    void import('./marketing').then(({ mountConsent }) => mountConsent(consent));
}

document.querySelectorAll<HTMLFormElement>('[data-submit-once]').forEach((form) => {
    form.addEventListener('submit', () => {
        window.setTimeout(() => {
            const button = form.querySelector<HTMLButtonElement>('button[type=submit]');
            if (button) button.disabled = true;
        }, 0);
    });
    window.addEventListener('pageshow', () => {
        const button = form.querySelector<HTMLButtonElement>('button[type=submit]');
        if (button) button.disabled = false;
    });
});


const filterForm = document.querySelector<HTMLFormElement>('[data-catalogue-filters]');
const vehicleFields = ['make', 'model', 'generation', 'year', 'variant'];
vehicleFields.forEach((name, index) => {
    const field = filterForm?.elements.namedItem(name);
    if (!(field instanceof HTMLSelectElement)) return;
    field.addEventListener('change', () => {
        for (const childName of vehicleFields.slice(index + 1)) {
            const child = filterForm?.elements.namedItem(childName);
            if (child instanceof HTMLSelectElement || child instanceof HTMLInputElement) child.value = '';
        }
        filterForm?.requestSubmit();
    });
});
filterForm?.addEventListener('submit', (event) => {
    event.preventDefault();
    const query = new URLSearchParams();
    new FormData(filterForm).forEach((value, name) => {
        if (typeof value === 'string' && value.trim() !== '') query.append(name, value);
    });
    const serialized = query.toString();
    location.assign(filterForm.action + (serialized ? '?' + serialized : ''));
});

const workshop = document.querySelector<HTMLElement>('[data-garage]');
if (workshop) {
    void import('./workshop-motion').then(({ mountWorkshop }) => mountWorkshop(workshop));
}

const categoryRail = document.querySelector<HTMLElement>('[data-category-rail]');
if (categoryRail) {
    void import('./category-rail').then(({ mountCategoryRail }) => mountCategoryRail(categoryRail));
}
