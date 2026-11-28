@props(['product'])
<a class="product-card" href="{{ route('product', $product->slug) }}">
    <div class="product-thumb">
        @if(str_starts_with($product->sku, 'SAMPLE-'))<span class="product-card-badge">Sample listing</span>@endif
        @if($product->cover ?? false)<img src="{{ Storage::url($product->cover) }}" alt="{{ $product->name }}" loading="lazy" width="320" height="240">
        @else<x-store-icon name="package" :size="38"/>@endif
    </div>
    <div class="product-card-info">
        <p>{{ $product->brand ?? $product->sku }}</p><h3>{{ $product->name }}</h3>
        <strong>৳{{ \App\Domain\Commerce::money($product->price_minor) }}</strong>
        <span class="product-card-meta">{{ $product->stock > 0 ? 'In stock' : 'Out of stock' }} · SKU {{ $product->sku }}</span>
    </div>
</a>
