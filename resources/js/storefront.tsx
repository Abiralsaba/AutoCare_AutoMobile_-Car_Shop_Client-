import { createRoot } from 'react-dom/client';
import { flushSync } from 'react-dom';
import { ArrowRight, Search } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import type { FormEvent } from 'react';

type Suggestion = { name: string; url: string };
type Choice = { id: number; slug?: string; name: string; year_from?: number; year_to?: number | null };

async function getData<T>(url: string, signal: AbortSignal): Promise<T[]> {
    const response = await fetch(url, { signal, headers: { Accept: 'application/json' } });
    if (!response.ok) throw new Error('Request failed');
    return (await response.json()).data as T[];
}

function SearchBox({ endpoint, action, initialQuery, shouldFocus }: { endpoint: string; action: string; initialQuery: string; shouldFocus: boolean }) {
    const [query, setQuery] = useState(initialQuery);
    const [items, setItems] = useState<Suggestion[]>([]);
    const [open, setOpen] = useState(false);
    const [state, setState] = useState<'idle' | 'ready' | 'error'>('idle');
    const input = useRef<HTMLInputElement>(null);
    const results = useRef<HTMLUListElement>(null);
    const shown = open && query.trim().length >= 2 && state !== 'idle';

    useEffect(() => {
        if (shouldFocus) input.current?.focus();
    }, [shouldFocus]);

    useEffect(() => {
        if (query.trim().length < 2) return;
        const controller = new AbortController();
        const timer = window.setTimeout(async () => {
            try {
                setItems(await getData<Suggestion>(endpoint + '?q=' + encodeURIComponent(query.trim()), controller.signal));
                setState('ready');
            } catch {
                if (!controller.signal.aborted) setState('error');
            }
        }, 240);
        return () => {
            controller.abort();
            window.clearTimeout(timer);
        };
    }, [endpoint, query]);

    return <form className="search" action={action} onBlur={(event) => {
        if (!event.currentTarget.contains(event.relatedTarget)) setOpen(false);
    }} onKeyDown={(event) => {
        if (event.key === 'Escape' && shown) {
            event.preventDefault();
            input.current?.focus();
            setOpen(false);
        }
        if (event.key === 'ArrowDown' && event.target === input.current && shown && items.length) {
            event.preventDefault();
            results.current?.querySelector('a')?.focus();
        }
    }}>
        <label htmlFor="site-search-enhanced" className="sr-only">Search parts</label>
        <input ref={input} id="site-search-enhanced" name="q" type="search" placeholder="Search parts, OEM numbers, brands…" maxLength={100} required autoComplete="off" value={query} onFocus={() => setOpen(true)} onChange={(event) => {
            setState('idle');
            setItems([]);
            setQuery(event.target.value);
            setOpen(true);
        }} />
        <button aria-label="Search parts"><Search size={20}/></button>
        {shown && <ul ref={results} className="search-suggestions" aria-label="Part suggestions">
            {state === 'error' ? <li role="status">Suggestions unavailable. Submit to search.</li> :
                items.length ? items.map((item) => <li key={item.url}><a href={item.url}>{item.name}</a></li>) :
                    <li role="status">No matching parts yet. Press Enter to search.</li>}
        </ul>}
    </form>;
}

function VehicleFinder({ endpoint, action, support, initialMakes, variantOnly }: { endpoint: string; action: string; support: string; initialMakes?: Choice[]; variantOnly: boolean }) {
    const [makes, setMakes] = useState<Choice[]>(initialMakes ?? []);
    const [models, setModels] = useState<Choice[]>([]);
    const [generations, setGenerations] = useState<Choice[]>([]);
    const [variants, setVariants] = useState<Choice[]>([]);
    const [make, setMake] = useState('');
    const [model, setModel] = useState('');
    const [generation, setGeneration] = useState('');
    const [variant, setVariant] = useState('');
    const [loading, setLoading] = useState(!initialMakes);
    const [failed, setFailed] = useState(false);
    const makeId = makes.find((choice) => choice.slug === make)?.id;
    const modelId = models.find((choice) => choice.slug === model)?.id;

    useEffect(() => {
        if (initialMakes) return;
        const controller = new AbortController();
        getData<Choice>(endpoint + '/makes', controller.signal).then(setMakes).catch(() => {
            if (!controller.signal.aborted) setFailed(true);
        }).finally(() => {
            if (!controller.signal.aborted) setLoading(false);
        });
        return () => controller.abort();
    }, [endpoint, initialMakes]);

    useEffect(() => {
        if (!makeId) return;
        const controller = new AbortController();
        getData<Choice>(endpoint + '/models?make=' + makeId, controller.signal).then(setModels).catch(() => {
            if (!controller.signal.aborted) setFailed(true);
        });
        return () => controller.abort();
    }, [endpoint, makeId]);

    useEffect(() => {
        if (!modelId) return;
        const controller = new AbortController();
        getData<Choice>(endpoint + '/generations?model=' + modelId, controller.signal).then(setGenerations).catch(() => {
            if (!controller.signal.aborted) setFailed(true);
        });
        return () => controller.abort();
    }, [endpoint, modelId]);

    useEffect(() => {
        if (!generation) return;
        const controller = new AbortController();
        getData<Choice>(endpoint + '/variants?generation=' + generation, controller.signal).then(setVariants).catch(() => {
            if (!controller.signal.aborted) setFailed(true);
        });
        return () => controller.abort();
    }, [endpoint, generation]);

    function submit(event: FormEvent<HTMLFormElement>) {
        event.preventDefault();
        const fields = new URLSearchParams();
        if (variantOnly) {
            if (variant) location.assign(action + '?variant=' + encodeURIComponent(variant));
            return;
        }
        if (make) fields.set('make', make);
        if (model) fields.set('model', model);
        if (generation) fields.set('generation', generation);
        if (variant) fields.set('variant', variant);
        location.assign(action + '?' + fields);
    }

    return <form className={variantOnly ? "finder-form fitment-form" : "finder-form"} method="get" action={action} onSubmit={submit}>
        <select aria-label="Vehicle make" name="make" value={make} disabled={!makes.length} onChange={(event) => {
            setMake(event.target.value); setModels([]); setModel(''); setGenerations([]); setGeneration(''); setVariants([]); setVariant(''); setFailed(false);
        }}>
            <option value="">Select Make</option>
            {makes.map((choice) => <option key={choice.id} value={choice.slug}>{choice.name}</option>)}
        </select>
        <select aria-label="Vehicle model" name="model" value={model} disabled={!models.length} onChange={(event) => {
            setModel(event.target.value); setGenerations([]); setGeneration(''); setVariants([]); setVariant(''); setFailed(false);
        }}>
            <option value="">Select Model</option>
            {models.map((choice) => <option key={choice.id} value={choice.slug}>{choice.name}</option>)}
        </select>
        <select aria-label="Vehicle generation or year" name="generation" value={generation} disabled={!generations.length} onChange={(event) => {
            setGeneration(event.target.value); setVariants([]); setVariant(''); setFailed(false);
        }}>
            <option value="">Generation / Year</option>
            {generations.map((choice) => <option key={choice.id} value={choice.id}>{choice.name} ({choice.year_from}–{choice.year_to ?? 'present'})</option>)}
        </select>
        {!!variants.length && <select className="finder-variant" aria-label="Engine or variant" name="variant" value={variant} onChange={(event) => setVariant(event.target.value)}>
            <option value="">Engine / Variant</option>
            {variants.map((choice) => <option key={choice.id} value={choice.id}>{choice.name}</option>)}
        </select>}
        <button className="btn btn-primary" disabled={(variantOnly ? !variant : (!make && !!makes.length)) || loading || failed}>{variantOnly ? 'Check Fitment' : (makes.length ? 'Find Parts' : 'Browse All Parts')}<ArrowRight size={17}/></button>
        {!loading && (failed || !makes.length) && <div className="finder-note" role="status">{failed ? 'Vehicle data is unavailable. ' : 'Vehicle selection opens when verified data is added. '}<a href={support}>Ask us about fitment</a></div>}
    </form>;
}


export function mountStorefront() {
    const search = document.querySelector<HTMLElement>('[data-search-island]');
    if (search?.dataset.endpoint && search.dataset.action) {
        const { endpoint, action } = search.dataset;
        const fallback = document.querySelector<HTMLFormElement>('[data-search-fallback]');
        const field = fallback?.querySelector('input');
        const initialQuery = field?.value ?? '';
        const shouldFocus = document.activeElement === field;
        flushSync(() => createRoot(search).render(<SearchBox endpoint={endpoint} action={action} initialQuery={initialQuery} shouldFocus={shouldFocus}/>));
        fallback?.setAttribute('hidden', '');
        if (shouldFocus) search.querySelector('input')?.focus();
    }

    document.querySelectorAll<HTMLElement>('[data-vehicle-island]').forEach((element) => {
        const { endpoint, action, support, makes, variantOnly } = element.dataset;
        if (endpoint && action && support) {
            const initialMakes = makes ? JSON.parse(makes) as Choice[] : undefined;
            createRoot(element).render(<VehicleFinder endpoint={endpoint} action={action} support={support} initialMakes={initialMakes} variantOnly={variantOnly === 'true'}/>);
        }
    });
}
