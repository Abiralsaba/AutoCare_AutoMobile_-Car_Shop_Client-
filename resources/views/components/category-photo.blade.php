@props(['name', 'slug', 'url', 'icon' => 'grid', 'index' => null])

@php
    $photo = config('storefront.photos.'.$slug);
    $description = config('storefront.category_copy.'.$slug);
@endphp

<a href="{{ $url }}" {{ $attributes->class('part-category') }}>
    <span class="part-category-media">
        @if($index)<span class="part-category-index">{{ str_pad((string) $index, 2, '0', STR_PAD_LEFT) }}</span>@endif
        @if($photo)
            <img src="{{ asset($photo['file']) }}" alt="" width="480" height="360" loading="lazy" decoding="async" fetchpriority="low">
        @else
            <x-store-icon :name="$icon" :size="44"/>
        @endif
    </span>
    <span class="part-category-label">
        <span class="part-category-copy"><strong>{{ $name }}</strong>@if($description)<small>{{ $description }}</small>@endif</span>
        <span class="part-category-arrow"><x-store-icon name="up-right" :size="17"/></span>
    </span>
</a>
