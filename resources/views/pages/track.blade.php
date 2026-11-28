@extends('layouts.store')
@section('content')
<x-page-heading :title="$title" description="Enter your order reference and the mobile number used at checkout."/>
<div class="container inner-section columns">
    <div class="stack">
        <form class="panel form-stack" action="{{ route('track.lookup') }}" method="post">
            @csrf
            <x-input name="reference" label="Order reference" maxlength="40" required placeholder="AC-O-..." autocomplete="off"/>
            <x-input name="phone" label="Mobile number" type="tel" required maxlength="30" autocomplete="tel"/>
            <button class="btn btn-primary">Track Order <x-store-icon name="arrow" :size="16"/></button>
        </form>
        @if($order)<section class="panel tracking-panel"><span class="status-pill">{{ str_replace('_', ' ', $order->status) }}</span><h2>{{ $order->reference }}</h2><p>Placed {{ \Illuminate\Support\Carbon::parse($order->created_at)->toFormattedDateString() }}</p></section>@endif
    </div>
    <x-contact-card/>
</div>
@endsection
