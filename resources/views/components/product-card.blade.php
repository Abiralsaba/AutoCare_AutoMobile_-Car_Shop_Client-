@props(['product', 'index' => 0])
@php
    $inStock = (int) $product->stock > 0;
    $isSample = str_starts_with($product->sku, 'SAMPLE-');
@endphp
<article class="product-card" data-stagger-card style="--card-index: {{ min((int) $index, 7) }}">
    <div class="product-thumb">
        <div class="product-card-badges">
            @if($isSample)<span class="product-card-badge">Sample listing</span>@endif
            @if(!empty($product->is_offer))<span class="product-card-badge is-offer">Offer</span>@endif
        </div>
        <form class="product-wish-form" action="{{ route('wishlist.add', $product->id) }}" method="post">
            @csrf
            <button type="submit" class="product-wish-btn" aria-label="Save {{ $product->name }} to wishlist" title="Save to wishlist">
                <x-store-icon name="heart" :size="15"/>
            </button>
        </form>
        <a class="product-thumb-link" href="{{ route('product', $product->slug) }}" tabindex="-1" aria-hidden="true">
            @if($product->cover ?? false)
                <img src="{{ Storage::url($product->cover) }}" alt="{{ $product->name }}" loading="lazy" decoding="async" width="720" height="720">
            @else
                <x-store-icon name="package" :size="36"/>
            @endif
        </a>
    </div>
    <div class="product-card-info">
        <div class="product-card-eyebrow">
            <span class="product-card-brand">{{ $product->brand ?? 'Auto Care' }}</span>
            <span @class(['product-stock-pill', 'is-in' => $inStock, 'is-out' => !$inStock])>{{ $inStock ? 'In stock' : 'Out of stock' }}</span>
        </div>
        <h3><a href="{{ route('product', $product->slug) }}">{{ $product->name }}</a></h3>
        <span class="product-card-meta">SKU {{ $product->sku }}</span>
        <div class="product-card-price-row">
            <strong class="product-card-price">৳{{ \App\Domain\Commerce::money($product->price_minor) }}</strong>
            @if($inStock)<span class="product-card-cod">COD ready</span>@endif
        </div>
        <div class="product-card-actions">
            @if($inStock)
                <form class="product-card-cart-form" action="{{ route('cart.add', $product->id) }}" method="post" data-quick-cart data-api-url="{{ route('api.cart.add', $product->id) }}" data-cart-url="{{ route('cart') }}" data-product-name="{{ $product->name }}">
                    @csrf
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" name="intent" value="cart" class="card-btn card-btn-cart" data-add-btn aria-label="Add {{ $product->name }} to cart">
                        <x-store-icon name="cart" :size="14"/>
                        <span data-add-label>Add to Cart</span>
                    </button>
                    <button type="submit" name="intent" value="checkout" class="card-btn card-btn-buy" aria-label="Buy {{ $product->name }} now">
                        <span>Buy Now</span>
                        <x-store-icon name="arrow" :size="13"/>
                    </button>
                </form>
            @else
                <a class="card-btn card-btn-outline" href="{{ route('product', $product->slug) }}">View Details <x-store-icon name="arrow" :size="13"/></a>
            @endif
        </div>
    </div>
</article>
