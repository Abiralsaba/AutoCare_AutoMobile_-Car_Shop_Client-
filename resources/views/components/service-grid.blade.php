@props(['services'])
<div class="service-grid">
    @foreach($services as $service)
        <article class="service-card">
            <span class="category-icon"><x-store-icon :name="$service->icon" :size="26"/></span>
            <h2>{{ $service->name }}</h2>
            <p>{{ $service->description }}</p>
            <a class="text-link" href="{{ route('service', $service->slug) }}" aria-label="Explore {{ $service->name }}">Explore service <x-store-icon name="arrow" :size="15"/></a>
        </article>
    @endforeach
</div>
