@extends('layouts.store')

@php
    $heroSource = asset('images/storefront/hero.webp');
    $heroSources = asset('images/storefront/hero-small.webp').' 760w, '.$heroSource.' 1440w';
    $heroSizes = '100vw';
@endphp

@section('head')
<link rel="preload" as="image" imagesrcset="{{ $heroSources }}" imagesizes="{{ $heroSizes }}" fetchpriority="high">
@endsection

@section('content')
<div class="storefront-home">
    <section class="storefront-hero" aria-labelledby="hero-title">
        <div class="storefront-hero-media" aria-hidden="true">
            <img src="{{ $heroSource }}" srcset="{{ $heroSources }}" sizes="{{ $heroSizes }}" width="1440" height="960" alt="" fetchpriority="high">
        </div>
        <div class="container storefront-hero-inner">
            <div class="storefront-hero-copy">
                <p class="storefront-kicker">Parts &amp; workshop · Baridhara, Dhaka</p>
                <h1 id="hero-title">The right part.<br><span>The right care.</span></h1>
                <p class="storefront-hero-description">Browse automotive parts, ask our team to confirm compatibility, or schedule professional workshop care in one place.</p>
                <div class="button-row storefront-hero-actions">
                    <a href="{{ route('shop') }}" class="btn btn-primary">Shop Parts <x-store-icon name="arrow" :size="18"/></a>
                    <a href="{{ route('booking') }}" class="btn btn-outline-light">Book a Service <x-store-icon name="up-right" :size="17"/></a>
                </div>
            </div>
        </div>
    </section>

    <section class="storefront-assurances" aria-label="Auto Care services">
        <div class="container storefront-assurances-grid">
            <div><x-store-icon name="search" :size="20"/><span><strong>Parts lookup</strong><small>Search by name, SKU or part number</small></span></div>
            <div><x-store-icon name="car" :size="20"/><span><strong>Fitment guidance</strong><small>Confirm compatibility before ordering</small></span></div>
            <div><x-store-icon name="wrench" :size="20"/><span><strong>Workshop support</strong><small>Repair, detailing and customization</small></span></div>
            <div><x-store-icon name="pin" :size="20"/><span><strong>Local assistance</strong><small>Baridhara, Dhaka</small></span></div>
        </div>
    </section>

    <section id="part-finder" class="container storefront-finder" aria-labelledby="part-finder-title">
        <div class="storefront-finder-intro">
            <span class="storefront-finder-icon" aria-hidden="true"><x-store-icon name="car" :size="25"/></span>
            <div>
                <p class="storefront-label">Vehicle fitment</p>
                <h2 id="part-finder-title">Find a part for your car</h2>
                <p>{{ $vehicleMakes->isEmpty() ? 'Send your model, year or part number and our team can help check compatibility.' : 'Choose your vehicle to narrow the catalogue.' }}</p>
                @if($vehicleMakes->isEmpty())
                    <ul class="storefront-finder-tags" aria-label="Fitment check options">
                        <li>Model &amp; Year</li>
                        <li>OEM / Part Number</li>
                        <li>Staff Verified</li>
                    </ul>
                @endif
            </div>
        </div>
        @if($vehicleMakes->isEmpty())
            <div class="button-row storefront-finder-actions">
                <a class="btn btn-outline-light" href="{{ route('contact') }}">Ask About Fitment</a>
                <a class="btn btn-primary" href="{{ route('shop') }}">Browse All Parts <x-store-icon name="arrow" :size="17"/></a>
            </div>
        @else
            <div data-vehicle-island data-endpoint="{{ url('/api/v1/vehicles') }}" data-action="{{ route('shop') }}" data-support="{{ route('contact') }}" data-makes="{{ $vehicleMakes->toJson() }}">
                <a class="btn btn-primary" href="{{ route('cars') }}">Browse Vehicles <x-store-icon name="arrow" :size="17"/></a>
            </div>
        @endif
    </section>

    @if($categories->isNotEmpty())
        <section class="container storefront-section storefront-categories" aria-labelledby="storefront-categories-title">
            <div class="storefront-section-head storefront-category-head">
                <div>
                    <h2 id="storefront-categories-title">Shop by category</h2>
                    <span class="storefront-heading-rule" aria-hidden="true"></span>
                    <p>Browse automotive parts by system and find the right starting point for your vehicle.</p>
                </div>
            </div>
            <div class="part-category-grid storefront-category-grid">
                @foreach($categories as $category)
                    <x-category-photo :name="$category->name" :slug="$category->slug" :icon="$category->icon" :url="route('category', $category->slug)"/>
                @endforeach
            </div>
        </section>
    @endif

    @if($featured->isNotEmpty())
        <section class="storefront-products">
            <div class="container storefront-section">
                <div class="storefront-section-head storefront-products-head">
                    <div>
                        <p class="storefront-label">Catalogue preview</p>
                        <h2>Featured parts</h2>
                        <p>A preview of the product catalogue. Final specifications and vehicle compatibility will be confirmed before launch.</p>
                    </div>
                    <a class="text-link" href="{{ route('shop') }}">Shop all parts <x-store-icon name="arrow" :size="18"/></a>
                </div>
                <div class="products-grid storefront-products-grid">@foreach($featured as $product)<x-product-card :product="$product" :index="$loop->index"/>@endforeach</div>
            </div>
        </section>
    @endif

    <section class="storefront-workshop" aria-labelledby="storefront-workshop-title">
        <div class="storefront-workshop-marquee" aria-hidden="true">
            <div class="storefront-marquee-track is-left">
                <span>AUTOCARE AUTOMOBILE WORKSHOP <i>·</i> AUTOCARE AUTOMOBILE WORKSHOP <i>·</i>&nbsp;</span>
                <span>AUTOCARE AUTOMOBILE WORKSHOP <i>·</i> AUTOCARE AUTOMOBILE WORKSHOP <i>·</i>&nbsp;</span>
            </div>
            <div class="storefront-marquee-track is-right is-crimson">
                <span>VEHICLE REPAIR <i>·</i> CUSTOMIZATION <i>·</i> DETAILING <i>·</i> CAR WASH <i>·</i> BARIDHARA DHAKA <i>·</i>&nbsp;</span>
                <span>VEHICLE REPAIR <i>·</i> CUSTOMIZATION <i>·</i> DETAILING <i>·</i> CAR WASH <i>·</i> BARIDHARA DHAKA <i>·</i>&nbsp;</span>
            </div>
        </div>
        <div class="container storefront-workshop-inner">
            <figure class="storefront-workshop-photo">
                <span class="storefront-workshop-badge" aria-hidden="true"><x-store-icon name="pin" :size="13"/> Baridhara, Dhaka</span>
                <img src="{{ asset('images/storefront/workshop.webp') }}" alt="Mechanic working under the hood of a car" width="900" height="660" loading="lazy" decoding="async">
                <figcaption>Workshop photography · illustrative</figcaption>
            </figure>
            <div class="storefront-workshop-copy">
                <p class="storefront-kicker">Auto Care Workshop</p>
                <h2 id="storefront-workshop-title">Workshop care,<br><span>planned around your car.</span></h2>
                <p>Tell us what your vehicle needs and choose a preferred date. Our Baridhara team will follow up to confirm bay availability and discuss the work.</p>
                <ul class="storefront-service-list">
                    @foreach($services as $service)
                        <li>
                            <a href="{{ route('service', $service->slug) }}">
                                <span class="storefront-service-icon" aria-hidden="true"><x-store-icon :name="$service->icon" :size="18"/></span>
                                <strong>{{ $service->name }}</strong>
                                <x-store-icon name="up-right" :size="15" class="storefront-service-arrow"/>
                            </a>
                        </li>
                    @endforeach
                </ul>
                <div class="button-row storefront-workshop-actions">
                    <a class="btn btn-primary" href="{{ route('workshop') }}">Explore the Workshop <x-store-icon name="arrow" :size="17"/></a>
                    <a class="btn btn-outline-light" href="{{ route('quote') }}">Request a Quote</a>
                </div>
            </div>
        </div>
    </section>

    <section class="container storefront-section storefront-contact" aria-label="Parts enquiries and visiting Auto Care">
        <div class="storefront-contact-card">
            <span class="storefront-contact-icon" aria-hidden="true"><x-store-icon name="search" :size="24"/></span>
            <p class="storefront-label">Parts support</p>
            <h2>Looking for a specific part?</h2>
            <p>Send the part number, chassis code, or your vehicle details to the Auto Care team for fast fitment confirmation.</p>
            <div class="storefront-contact-phones">
                <a href="tel:{{ config('autocare.phone') }}"><x-store-icon name="phone" :size="14"/> {{ config('autocare.phone') }}</a>
                <a href="tel:{{ config('autocare.secondary_phone') }}"><x-store-icon name="phone" :size="14"/> {{ config('autocare.secondary_phone') }}</a>
            </div>
            <div class="button-row storefront-contact-actions">
                <a class="btn btn-dark" href="{{ route('contact') }}">Make a Parts Enquiry <x-store-icon name="arrow" :size="16"/></a>
            </div>
        </div>
        <div class="storefront-contact-card storefront-location-card">
            <div class="storefront-location-head">
                <span class="storefront-contact-icon" aria-hidden="true"><x-store-icon name="pin" :size="24"/></span>
                <div>
                    <p class="storefront-label">Visit Auto Care</p>
                    <h2>Find us in Baridhara.</h2>
                </div>
            </div>
            <p class="storefront-location-address">{{ config('autocare.address') }} · <span>{{ config('autocare.plus_code') }}</span></p>
            <div class="storefront-map-frame">
                <iframe
                    src="{{ config('autocare.map_embed_url') }}"
                    title="Autocare Automobile Workshop on Google Maps"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen></iframe>
            </div>
            <div class="button-row storefront-contact-actions">
                <a class="btn btn-primary" href="{{ config('autocare.map_url') }}" target="_blank" rel="noopener noreferrer">Get Directions <x-store-icon name="up-right" :size="16"/></a>
                <a class="btn btn-border" href="{{ route('contact') }}">Contact &amp; Hours <x-store-icon name="arrow" :size="16"/></a>
            </div>
        </div>
    </section>
</div>
@endsection
