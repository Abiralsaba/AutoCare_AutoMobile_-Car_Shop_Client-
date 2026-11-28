@extends('layouts.store')
@section('content')
<x-page-heading :title="$title"/>
<div class="container inner-section">
    @if($items->isEmpty())
        <x-empty-state title="Your cart is empty" icon="cart" description="Find parts or contact Auto Care for help sourcing a specific item."><a class="btn btn-primary" href="{{ route('shop') }}">Shop Parts <x-store-icon name="arrow" :size="16"/></a></x-empty-state>
    @else
        <div class="columns">
            <section class="panel">
                <h2>Items in your cart</h2>
                @foreach($items as $item)
                    <div class="item-line">
                        <div><strong>@if($item->published_at)<a href="{{ route('product', $item->slug) }}">{{ $item->name }}</a>@else{{ $item->name }}@endif</strong><p>৳{{ \App\Domain\Commerce::money($item->price_minor) }} each · {{ $item->sku }}</p>@unless($item->available)<p class="form-error">Requested quantity unavailable</p>@endunless</div>
                        <div class="actions-inline">
                            <form class="actions-inline" method="post" action="{{ route('cart.update', $item->product_id) }}">@csrf @method('PATCH')
                                <label><span class="sr-only">Quantity for {{ $item->name }}</span><input name="quantity" class="quantity-input" type="number" min="1" max="99" value="{{ $item->quantity }}" required></label>
                                <button class="text-link">Update</button>
                            </form>
                            <form method="post" action="{{ route('cart.remove', $item->product_id) }}">@csrf @method('DELETE')<button class="danger-link" aria-label="Remove {{ $item->name }}">Remove</button></form>
                        </div>
                    </div>
                @endforeach
                @error('quantity')<p class="form-error my-2">{{ $message }}</p>@enderror
            </section>
            <aside class="panel soft">
                <h2>Cart summary</h2>
                <dl class="data-list"><div><dt>Subtotal</dt><dd>৳{{ \App\Domain\Commerce::money($subtotal) }}</dd></div></dl>
                <p class="muted mb-3">Delivery is calculated at checkout.</p>
                @if(!$items->contains('available', false))<a class="btn btn-primary" href="{{ route('checkout') }}">Go to Checkout <x-store-icon name="arrow" :size="16"/></a>@else<p>Update or remove unavailable items to continue.</p>@endif
            </aside>
        </div>
    @endif
</div>
@endsection
