@extends('layouts.store')
@section('content')
<x-page-heading :title="$title" :description="$description"/>
<div class="container inner-section columns">
    <form class="panel form-stack" action="{{ route('contact.submit') }}" method="post" data-submit-once>
        @csrf
        <h2>Send an enquiry</h2>
        <div class="field-grid">
            <x-input name="name" label="Name" required maxlength="120" autocomplete="name"/>
            <x-input name="phone" label="Mobile number" type="tel" required maxlength="30" autocomplete="tel"/>
        </div>
        <x-input name="email" label="Email (optional)" type="email" maxlength="254" autocomplete="email"/>
        <x-input name="message" label="How can we help?" type="textarea" required minlength="5" maxlength="3000"/>
        <button type="submit" class="btn btn-primary">Send Enquiry <x-store-icon name="arrow" :size="17"/></button>
    </form>
    <div class="stack">
        <x-contact-card/>
        <div class="panel map-panel">
            <div class="map-embed">
                <iframe
                    src="{{ config('autocare.map_embed_url') }}"
                    title="Autocare Automobile Workshop on Google Maps"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen></iframe>
            </div>
            <a class="btn btn-dark mt-3" href="{{ config('autocare.map_url') }}" target="_blank" rel="noopener noreferrer">Open in Google Maps <x-store-icon name="up-right" :size="15"/></a>
        </div>
    </div>
</div>
@endsection
