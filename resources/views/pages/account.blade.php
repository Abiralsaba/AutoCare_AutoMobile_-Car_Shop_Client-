@extends('layouts.store')
@section('content')
<x-page-heading :title="$title" :parents="$type === 'profile' ? [] : ['Your Account' => route('account')]"/>
<div class="container inner-section columns">
    <section class="panel">
        @if($type === 'profile')
            <form action="{{ route('account.update') }}" class="form-stack" method="post">
                @csrf @method('PATCH')
                <h2>Profile details</h2>
                <x-input name="name" label="Full name" :value="$customer->name" required maxlength="120" autocomplete="name"/>
                <x-input name="email" label="Email address" :value="$customer->email" type="email" required maxlength="254" autocomplete="email"/>
                <x-input name="phone" label="Mobile number (optional)" :value="$customer->phone" type="tel" autocomplete="tel"/>
                <x-input name="current_password" label="Current password" type="password" autocomplete="current-password" hint="Required when updating your email address."/>
                <button class="btn btn-primary" type="submit">Save Profile</button>
            </form>
        @elseif($type === 'orders')
            <h2>Orders</h2>
            @forelse($records as $order)
                <div class="item-line"><div><a class="text-link" href="{{ route('account.order', $order->reference) }}">{{ $order->reference }}</a><p>{{ \Illuminate\Support\Carbon::parse($order->created_at)->toFormattedDateString() }}</p></div><span class="status-pill">{{ str_replace('_', ' ', $order->status) }}</span><strong>৳{{ \App\Domain\Commerce::money($order->total_minor) }}</strong></div>
            @empty<p>You have no orders yet.</p>@endforelse
            <div class="pagination">{{ $records->links() }}</div>
        @elseif($type === 'vehicles')
            <h2>Your garage</h2>
            @forelse($records as $vehicle)
                <div class="item-line"><div><strong>{{ $vehicle->label }}</strong>@if($vehicle->year)<p>{{ $vehicle->year }}</p>@endif</div><form method="post" action="{{ route('account.vehicle.delete', $vehicle->id) }}">@csrf @method('DELETE')<button class="danger-link" aria-label="Remove {{ $vehicle->label }}">Remove</button></form></div>
            @empty<p>No vehicles saved. Add your vehicle details below.</p>@endforelse
            <div class="pagination">{{ $records->links() }}</div>
            <form class="form-stack subsection" method="post" action="{{ route('account.vehicle.save') }}">
                @csrf
                <x-input name="label" label="Vehicle name or make and model" maxlength="120" required/>
                <x-input name="year" label="Year (optional)" type="number" min="1886" :max="now()->year + 1"/>
                @if($variants->isNotEmpty())
                    <label class="field">Verified vehicle variant (optional)<select name="vehicle_variant_id"><option value="">Select a variant</option>@foreach($variants as $choice)<option value="{{ $choice->id }}" @selected(old('vehicle_variant_id') == $choice->id)>{{ implode(' ', [$choice->make, $choice->model, $choice->generation, $choice->variant]) }}</option>@endforeach</select></label>
                    @error('vehicle_variant_id')<p class="form-error">{{ $message }}</p>@enderror
                @endif
                <button class="btn btn-primary" type="submit">Add Vehicle</button>
            </form>
        @else
            <h2>Delivery addresses</h2>
            @forelse($records as $address)
                <div class="item-line"><div><strong>{{ $address->label }}</strong><p>{{ $address->address }}</p></div><form method="post" action="{{ route('account.address.delete', $address->id) }}">@csrf @method('DELETE')<button class="danger-link" aria-label="Remove {{ $address->label }}">Remove</button></form></div>
                <details class="mb-3"><summary class="text-link cursor-pointer">Edit {{ $address->label }}</summary>
                    <form class="form-stack mt-2" method="post" action="{{ route('account.address.update', $address->id) }}">@csrf @method('PATCH')
                        <label class="field">Address label<input name="label" maxlength="40" value="{{ $address->label }}" required></label>
                        <label class="field">Complete address<textarea name="address" minlength="8" maxlength="2500" required>{{ $address->address }}</textarea></label>
                        <button class="btn btn-border">Save Address</button>
                    </form>
                </details>
            @empty<p>No addresses saved yet.</p>@endforelse
            <div class="pagination">{{ $records->links() }}</div>
            <form class="form-stack subsection" method="post" action="{{ route('account.address.save') }}">
                @csrf
                <x-input name="label" label="Address label" maxlength="40" required/>
                <x-input name="address" label="Complete address" type="textarea" minlength="8" maxlength="2500" required/>
                <button class="btn btn-primary" type="submit">Add Address</button>
            </form>
        @endif
    </section>
    <aside class="panel soft stack">
        <h2>Account</h2>
        @foreach(['account' => 'Profile', 'account.orders' => 'Order History', 'account.vehicles' => 'Saved Vehicles', 'account.addresses' => 'Saved Addresses', 'wishlist' => 'Wishlist'] as $route => $name)
            <a class="text-link" href="{{ route($route) }}" @if(request()->routeIs($route)) aria-current="page" @endif>{{ $name }} <x-store-icon name="arrow" :size="16"/></a>
        @endforeach
        <form method="post" action="{{ route('logout') }}">@csrf <button class="btn btn-border">Sign Out</button></form>
    </aside>
</div>
@endsection
