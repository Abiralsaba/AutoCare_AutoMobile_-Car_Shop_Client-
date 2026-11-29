import { createRoot } from 'react-dom/client';
import { useEffect, useState } from 'react';
type MarketingEvent = { name: string; params?: Record<string, unknown>; id?: string };

type TrackingFunction = (...args: unknown[]) => void;
type Pixel = TrackingFunction & { callMethod?: TrackingFunction; queue?: unknown[][]; loaded?: boolean; version?: string; push?: TrackingFunction };
type TrackingWindow = Window & { dataLayer?: unknown[]; fbq?: Pixel };

let started = false;

function storageGet(key: string): string | null {
    try {
        return localStorage.getItem(key);
    } catch {
        return null;
    }
}

function storageSet(key: string, value: string): void {
    try {
        localStorage.setItem(key, value);
    } catch {
        // Ignore storage errors when browser privacy settings block localStorage.
    }
}

function sendTracking(ga: string | undefined, pixel: string | undefined, event: MarketingEvent | null) {
    if (started) return;
    started = true;
    const browser: TrackingWindow = window;
    const id = event?.id ? 'autocare-event:' + event.id : null;
    const sendEvent = event && (!id || !storageGet(id));

    if (ga && /^G-[A-Z0-9]+$/.test(ga)) {
        const script = document.createElement('script');
        script.src = 'https://www.googletagmanager.com/gtag/js?id=' + ga;
        script.async = true;
        document.head.appendChild(script);
        browser.dataLayer ??= [];
        const tag: TrackingFunction = function () {
            // Google Tag uses the arguments object for its command queue.
            // eslint-disable-next-line prefer-rest-params
            browser.dataLayer?.push(arguments);
        };
        tag('js', new Date());
        tag('config', ga);
        const gaEvents: Record<string, string> = { ViewContent: 'view_item', Search: 'search', AddToCart: 'add_to_cart', InitiateCheckout: 'begin_checkout', Purchase: 'purchase', Lead: 'generate_lead' };
        if (sendEvent && event && gaEvents[event.name]) tag('event', gaEvents[event.name], event.params ?? {});
    }
    if (pixel && /^\d+$/.test(pixel)) {
        const fb: Pixel = (...args) => fb.callMethod ? fb.callMethod(...args) : fb.queue?.push(args);
        fb.queue = [];
        fb.push = fb;
        fb.loaded = true;
        fb.version = '2.0';
        browser.fbq = fb;
        const script = document.createElement('script');
        script.src = 'https://connect.facebook.net/en_US/fbevents.js';
        script.async = true;
        document.head.appendChild(script);
        fb('init', pixel);
        fb('track', 'PageView');
        if (sendEvent && event) fb('track', event.name, event.params ?? {}, event.id ? { eventID: event.id } : {});
    }
    if (sendEvent && id) storageSet(id, '1');
}

function Consent({ ga, pixel, event }: { ga?: string; pixel?: string; event: MarketingEvent | null }) {
    const [choice, setChoice] = useState(() => storageGet('autocare-consent'));
    const [show, setShow] = useState(!choice);
    useEffect(() => {
        const button = document.querySelector('[data-consent-open]');
        const open = () => setShow(true);
        button?.addEventListener('click', open);
        return () => button?.removeEventListener('click', open);
    }, []);
    useEffect(() => {
        if (choice === 'allow') sendTracking(ga, pixel, event);
    }, [choice, ga, pixel, event]);

    function choose(next: string) {
        storageSet('autocare-consent', next);
        setShow(false);
        setChoice(next);
        if (started && next === 'deny') location.reload();
    }
    return show && <aside className="panel consent-banner" aria-label="Privacy choices">
        <h2>Privacy choices</h2><p>Allow optional analytics and advertising measurement?</p>
        <div className="button-row"><button className="btn btn-primary" onClick={() => choose('allow')}>Allow</button><button className="btn btn-border" onClick={() => choose('deny')}>Decline</button></div>
    </aside>;
}

export function mountConsent(container: HTMLElement) {
    const { ga, pixel, event } = container.dataset;
    createRoot(container).render(<Consent ga={ga} pixel={pixel} event={event ? JSON.parse(event) as MarketingEvent | null : null}/>);
}
