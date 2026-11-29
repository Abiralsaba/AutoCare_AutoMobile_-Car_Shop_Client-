@props(['name', 'slug', 'url', 'icon' => 'grid'])

@php
    $photo = config('storefront.photos.'.$slug);
@endphp

<a href="{{ $url }}" {{ $attributes->class('part-category') }}>
    <span class="part-category-media">
        @if($photo)
            <img src="{{ asset($photo['file']) }}" alt="{{ $name }} automotive parts" width="720" height="720" loading="lazy" decoding="async" fetchpriority="low">
        @else
            <x-store-icon :name="$icon" :size="44"/>
        @endif
    </span>
    <span class="part-category-label">
        <strong>{{ $name }}</strong>
    </span>
</a>
