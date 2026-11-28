<aside class="panel soft">
    <h2>Auto Care Workshop</h2>
    <p class="address-line"><x-store-icon name="pin" :size="18"/>{{ config('autocare.address') }}</p>
    <div class="stack">
        <a class="text-link" href="tel:{{ config('autocare.phone') }}"><x-store-icon name="phone" :size="15"/> {{ config('autocare.phone') }}</a>
        <a class="text-link" href="tel:{{ config('autocare.secondary_phone') }}"><x-store-icon name="phone" :size="15"/> {{ config('autocare.secondary_phone') }}</a>
        <a class="text-link" href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode(config('autocare.address')) }}" target="_blank" rel="noopener noreferrer">Get directions <x-store-icon name="up-right" :size="15"/></a>
    </div>
</aside>
