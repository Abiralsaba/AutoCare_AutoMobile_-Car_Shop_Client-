@extends('layouts.store')
@section('content')
<x-page-heading :title="$title" :description="'Order reference '.$order->reference"/>
<div class="container inner-section columns">
    <section class="panel">
        <span class="status-pill mb-2">{{ str_replace('_', ' ', $order->status) }}</span><h2>Order items</h2>
        @foreach($items as $item)<div class="item-line"><div><strong>{{ $item->name }}</strong><p>{{ $item->sku }} × {{ $item->quantity }}</p></div><strong>৳{{ \App\Domain\Commerce::money($item->unit_price_minor * $item->quantity) }}</strong></div>@endforeach
        <dl class="data-list">
            <div><dt>Subtotal</dt><dd>৳{{ \App\Domain\Commerce::money($order->subtotal_minor) }}</dd></div>
            <div><dt>Delivery</dt><dd>৳{{ \App\Domain\Commerce::money($order->shipping_minor) }}</dd></div>
            <div><dt>Total</dt><dd>৳{{ \App\Domain\Commerce::money($order->total_minor) }}</dd></div>
            @if($payment)<div><dt>Cash on delivery</dt><dd>{{ ucfirst($payment->status) }}</dd></div>@endif
        </dl>
        <a class="text-link" href="{{ route('track') }}">Track Order <x-store-icon name="arrow" :size="16"/></a>
    </section>
    <aside class="panel soft"><h2>Status history</h2><dl class="data-list">@foreach($history as $entry)<div><dt>{{ ucfirst(str_replace('_', ' ', $entry->status)) }}</dt><dd>{{ \Illuminate\Support\Carbon::parse($entry->created_at)->format('d M Y, H:i') }}</dd></div>@endforeach</dl></aside>
</div>
@endsection
