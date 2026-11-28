@extends('layouts.store')
@section('content')
<x-page-heading :title="$title" :parents="['Shopping Cart' => route('cart')]"/>
<div class="container inner-section">
    @if($items->isEmpty())
        <x-empty-state title="Add parts to check out" icon="cart" description="Items and order totals will appear here after you add parts to your cart."><a class="btn btn-primary" href="{{ route('shop') }}">Shop Parts</a></x-empty-state>
    @else
        <div class="columns">
            <form class="panel form-stack" method="post" action="{{ route('checkout.place') }}" data-submit-once>
                @csrf
                <input type="hidden" name="form_key" value="{{ $formKey }}"><input type="hidden" name="quote_key" value="{{ $quoteKey }}">
                <h2>Delivery details</h2>
                <div class="field-grid">
                    <x-input name="name" label="Full name" :value="auth()->user()?->name" required maxlength="120" autocomplete="name"/>
                    <x-input name="phone" label="Mobile number" :value="auth()->user()?->phone" type="tel" required maxlength="30" autocomplete="tel"/>
                </div>
                <x-input name="email" label="Email (optional)" type="email" :value="auth()->user()?->email" maxlength="254" autocomplete="email"/>
                @if($addresses->isNotEmpty())
                    <label class="field">Use a saved address<select name="saved_address"><option value="">Enter a new address</option>@foreach($addresses as $address)<option value="{{ $address->id }}" @selected(old('saved_address') == $address->id)>{{ $address->label }} — {{ Str::limit($address->address, 55) }}</option>@endforeach</select></label>
                    @error('saved_address')<p class="form-error">{{ $message }}</p>@enderror
                @endif
                <x-input name="address" label="Complete delivery address" type="textarea" minlength="8" maxlength="2500" autocomplete="street-address" :required="$addresses->isEmpty()"/>
                @if(config('autocare.cod'))
                    <p class="muted">Payment method · Cash on delivery</p>
                    <button type="submit" class="btn btn-primary">Place Order <x-store-icon name="arrow" :size="16"/></button>
                @else<p class="form-error">Ordering is currently unavailable.</p>@endif
            </form>
            <aside class="panel soft"><h2>Order summary</h2><dl class="data-list">
                @foreach($items as $item)<div><dt>{{ $item->name }} × {{ $item->quantity }}</dt><dd>৳{{ \App\Domain\Commerce::money($item->price_minor * $item->quantity) }}</dd></div>@endforeach
                <div><dt>Subtotal</dt><dd>৳{{ \App\Domain\Commerce::money($subtotal) }}</dd></div>
                <div><dt>Delivery</dt><dd>৳{{ \App\Domain\Commerce::money($shipping) }}</dd></div>
                <div><dt>Total</dt><dd>৳{{ \App\Domain\Commerce::money($subtotal + $shipping) }}</dd></div>
            </dl></aside>
        </div>
    @endif
</div>
@endsection
