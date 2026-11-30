@extends('layouts.store')
@section('content')
<x-page-heading :title="$title" :description="$product->brand ? 'Parts manufacturer: '.$product->brand : null" :parents="$parents"/>
<div class="container inner-section">
    <div class="product-detail-grid">
        <div class="product-gallery" data-gallery>
            @if($images->isNotEmpty())
                <button type="button" class="gallery-hero" data-zoom-open aria-label="Enlarge product image"><img data-gallery-main src="{{ Storage::url($images[0]->path) }}" alt="{{ $images[0]->alt ?? $product->name }}" width="720" height="720" fetchpriority="high"></button>
                @if($images->count() > 1)<div class="gallery-thumbs">
                    @foreach($images as $image)<button type="button" data-image="{{ Storage::url($image->path) }}" data-alt="{{ $image->alt ?? $product->name }}" aria-label="View product photo {{ $loop->iteration }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}"><img src="{{ Storage::url($image->path) }}" alt="" loading="lazy"></button>@endforeach
                </div>@endif
                <dialog class="image-dialog"><button type="button" class="btn btn-dark" aria-label="Close enlarged image"><x-store-icon name="close" :size="18"/></button><img alt=""></dialog>
            @else
                <div class="gallery-hero"><x-store-icon name="package" :size="52"/></div>
            @endif
        </div>
        <div class="panel stack">
            <div class="actions-inline"><span class="status-pill">{{ $product->stock > 0 ? 'In stock' : 'Out of stock' }}</span><span class="muted">SKU {{ $product->sku }}</span></div>
            <p class="price">৳{{ \App\Domain\Commerce::money($product->price_minor) }}</p>
            @if($product->brand)<a class="text-link" href="{{ route('brand', $product->brand_slug) }}">{{ $product->brand }}</a>@endif
            <dl class="data-list">
                <div><dt>Condition</dt><dd>{{ \App\Domain\Catalogue::CONDITIONS[$product->condition] ?? $product->condition }}</dd></div>
                <div><dt>Authenticity</dt><dd>{{ \App\Domain\Catalogue::AUTHENTICITY[$product->authenticity] ?? $product->authenticity }}</dd></div>
                @foreach($numbers as $number)<div><dt>{{ strtoupper($number->type) }} part number</dt><dd>{{ $number->number }}</dd></div>@endforeach
                @if($product->warranty)<div><dt>Warranty</dt><dd>{{ $product->warranty }}</dd></div>@endif
            </dl>
            @if($product->stock > 0)
                <form class="form-stack" action="{{ route('cart.add', $product->id) }}" method="post">
                    @csrf
                    <label class="field max-w-32">Quantity<input type="number" name="quantity" min="1" max="{{ min($product->stock, 99) }}" value="1" required></label>
                    <div class="button-row"><button class="btn btn-primary" name="intent" value="cart"><x-store-icon name="cart" :size="17"/> Add to Cart</button><button class="btn btn-border" name="intent" value="checkout">Buy Now</button></div>
                </form>
            @endif
            <form action="{{ route('wishlist.add', $product->id) }}" method="post">@csrf <button class="text-link"><x-store-icon name="heart" :size="17"/> Save to Wishlist</button></form>
        </div>
    </div>
    <div class="columns subsection">
        <article class="panel prose-card">
            <h2>Part details</h2><p class="whitespace-pre-line">{{ $product->description ?: 'Ask Auto Care for more information about this part.' }}</p>
            @if($attributes->isNotEmpty())<h2>Specifications</h2><dl class="data-list">@foreach($attributes as $item)<div><dt>{{ $item->name }}</dt><dd>{{ $item->value }}</dd></div>@endforeach</dl>@endif
        </article>
        <aside class="panel soft">
            <h2>Vehicle fitment</h2>
            <p>{{ match($fitmentStatus) {'compatible' => 'Compatible with the selected variant.', 'incompatible' => 'Incompatible with the selected variant.', 'universal' => 'Listed as universal fit. Check the installation requirements for your vehicle.', default => 'Fitment is unverified for this selection. Confirm compatibility before ordering.'} }}</p>
            <div class="my-3" data-vehicle-island data-variant-only="true" data-endpoint="{{ url('/api/v1/vehicles') }}" data-action="{{ route('product', $product->slug) }}" data-support="{{ route('contact') }}"></div>
            <div class="stack mt-3"><a class="text-link" href="{{ route('contact') }}">Ask about compatibility <x-store-icon name="arrow" :size="15"/></a><a class="text-link" href="{{ route('quote') }}">Ask about installation <x-store-icon name="arrow" :size="15"/></a></div>
        </aside>
    </div>
    @if($related->isNotEmpty())<section class="subsection"><h2 class="content-heading mb-4">Related parts</h2><div class="products-grid products-grid-wide">@foreach($related as $item)<x-product-card :product="$item" :index="$loop->index"/>@endforeach</div></section>@endif
</div>
@endsection
