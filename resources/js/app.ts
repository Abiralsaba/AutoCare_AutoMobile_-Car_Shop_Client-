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
    zoom?.addEventListener('click', (event) => {
        if (event.target === zoom) zoom.close();
    });
}

const consent = document.querySelector<HTMLElement>('[data-consent]');
if (consent) {
    void import('./marketing').then(({ mountConsent }) => mountConsent(consent));
}

document.querySelectorAll<HTMLFormElement>('[data-submit-once]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (event.defaultPrevented) return;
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

function bindStaggerCards() {
    const cards = Array.from(document.querySelectorAll<HTMLElement>('[data-stagger-card]'));
    if (!cards.length || matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) return;
    const observer = new IntersectionObserver((entries) => entries.forEach(({ target, isIntersecting }) => {
        if (!isIntersecting) return;
        target.classList.remove('is-pending');
        target.classList.add('is-shown');
        observer.unobserve(target);
    }), { threshold: 0.06, rootMargin: '0px 0px -24px 0px' });

    cards.forEach((card) => {
        const rect = card.getBoundingClientRect();
        if (rect.top < window.innerHeight * 0.92) {
            card.classList.add('is-shown');
            return;
        }
        card.classList.add('is-pending');
        card.addEventListener('focusin', () => {
            card.classList.remove('is-pending');
            card.classList.add('is-shown');
            observer.unobserve(card);
        }, { once: true });
        observer.observe(card);
    });
}

function bindQuickCart() {
    const forms = document.querySelectorAll<HTMLFormElement>('form[data-quick-cart]');
    if (!forms.length) return;
    const csrf = document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content ?? '';
    let toastTimer = 0;

    const showToast = (message: string, cartUrl?: string, isError = false) => {
        let toast = document.querySelector<HTMLElement>('.cart-toast');
        if (!toast) {
            toast = document.createElement('div');
            toast.className = 'cart-toast';
            toast.setAttribute('role', 'status');
            toast.setAttribute('aria-live', 'polite');
            document.body.appendChild(toast);
        }
        toast.classList.toggle('is-error', isError);
        toast.textContent = '';
        const text = document.createElement('span');
        text.textContent = message;
        toast.appendChild(text);
        if (cartUrl && !isError) {
            const link = document.createElement('a');
            link.href = cartUrl;
            link.textContent = 'View Cart';
            toast.appendChild(link);
        }
        toast.classList.add('is-visible');
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(() => toast?.classList.remove('is-visible'), 3800);
    };

    const updateHeaderCart = (count: number) => {
        const link = document.querySelector<HTMLAnchorElement>('.cart-action');
        if (!link) return;
        link.setAttribute('aria-label', `Cart, ${count} items`);
        const badge = link.querySelector('b');
        if (badge) {
            badge.textContent = String(count);
            badge.classList.remove('is-bumped');
            void badge.offsetWidth;
            badge.classList.add('is-bumped');
        }
    };

    forms.forEach((form) => {
        form.addEventListener('submit', async (event) => {
            const submitter = (event as SubmitEvent).submitter;
            if (submitter instanceof HTMLButtonElement && submitter.value === 'checkout') return;
            const apiUrl = form.dataset.apiUrl;
            if (!apiUrl || !csrf) return;

            event.preventDefault();
            const button = form.querySelector<HTMLButtonElement>('[data-add-btn]');
            const label = form.querySelector<HTMLElement>('[data-add-label]');
            if (!button || button.disabled) return;
            const originalText = label?.textContent ?? 'Add to Cart';
            button.disabled = true;
            if (label) label.textContent = 'Adding…';

            try {
                const response = await fetch(apiUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        Accept: 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({ quantity: 1 }),
                });
                if (response.status === 419) {
                    form.submit();
                    return;
                }
                const payload = await response.json() as {
                    data?: { count?: number };
                    message?: string;
                    errors?: Record<string, string[]>;
                };
                if (!response.ok) {
                    const firstError = payload.errors ? Object.values(payload.errors)[0]?.[0] : undefined;
                    showToast(firstError ?? payload.message ?? 'Could not add this part to your cart.', undefined, true);
                    button.disabled = false;
                    if (label) label.textContent = originalText;
                    return;
                }
                if (typeof payload.data?.count === 'number') {
                    updateHeaderCart(payload.data.count);
                }
                button.classList.add('is-added');
                if (label) label.textContent = 'Added';
                showToast(`${form.dataset.productName ?? 'Part'} added to cart.`, form.dataset.cartUrl);
                window.setTimeout(() => {
                    button.classList.remove('is-added');
                    button.disabled = false;
                    if (label) label.textContent = originalText;
                }, 1500);
            } catch {
                button.disabled = false;
                if (label) label.textContent = originalText;
                form.submit();
            }
        });
    });
}

bindStaggerCards();
bindQuickCart();
