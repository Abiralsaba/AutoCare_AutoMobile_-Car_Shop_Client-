@extends('layouts.store')

@section('content')
<div class="garage-experience" data-garage>
    <section class="garage-hero" aria-labelledby="garage-title">
        <picture class="garage-hero-media">
            <source media="(max-width: 640px)" srcset="{{ asset('images/workshop-hero-mobile.webp') }}">
            <img src="{{ asset('images/workshop-hero.webp') }}" alt="" width="1536" height="1024" fetchpriority="high">
        </picture>
        <div class="container garage-hero-inner">
            <div class="garage-hero-copy">
                <p class="garage-kicker"><x-store-icon name="pin" :size="15"/> Baridhara, Dhaka</p>
                <h1 id="garage-title">
                    <span class="garage-title-line"><span>Auto Care</span></span>
                    <span class="garage-title-line garage-title-accent"><span>Workshop.</span></span>
                </h1>
                <p class="garage-hero-description">Repair, customization, detailing and wash services for the car you drive every day.</p>
                <div class="button-row garage-hero-actions">
                    <a href="{{ route('booking') }}" class="btn btn-primary"><x-store-icon name="calendar" :size="18"/> Book a Service <x-store-icon name="arrow" :size="17"/></a>
                    <a href="{{ route('quote') }}" class="btn btn-outline-light">Request a Quote <x-store-icon name="up-right" :size="17"/></a>
                </div>
            </div>
            <a class="garage-scroll" href="#workshop-services"><span><x-store-icon name="chevron" :size="17"/></span> Explore services</a>
        </div>
        <span class="photo-credit">Illustrative image</span>
    </section>

    <section id="workshop-services" class="container garage-section" aria-labelledby="workshop-services-title">
        <div class="garage-heading-row" data-garage-reveal>
            <div>
                <p class="garage-kicker">Workshop services</p>
                <h2 id="workshop-services-title">What does your car need?</h2>
            </div>
            <a class="text-link" href="{{ route('services') }}">View all services <x-store-icon name="arrow" :size="18"/></a>
        </div>
        <div class="garage-services">
            @foreach($services as $service)
                <article class="garage-service" data-garage-reveal>
                    <span class="garage-service-icon"><x-store-icon :name="$service->icon" :size="26"/></span>
                    <h3>{{ $service->name }}</h3>
                    <p>{{ $service->description }}</p>
                    <a class="text-link" href="{{ route('service', $service->slug) }}" aria-label="Explore {{ $service->name }}">Explore service <x-store-icon name="up-right" :size="16"/></a>
                </article>
            @endforeach
        </div>
    </section>

    <x-workshop-breakdown :services="$services"/>

    <section id="workshop-process" class="container garage-section" aria-labelledby="garage-process-title">
        <div class="garage-heading-row" data-garage-reveal>
            <div>
                <p class="garage-kicker">Your appointment</p>
                <h2 id="garage-process-title">From request to workshop.</h2>
            </div>
            <a class="text-link" href="{{ route('booking') }}">Request an appointment <x-store-icon name="arrow" :size="18"/></a>
        </div>
        <ol class="garage-steps">
            <li data-garage-reveal><span class="garage-step-icon"><x-store-icon name="car" :size="22"/></span><h3>Share your vehicle details</h3><p>Tell us the service you need and when you’d prefer to visit.</p></li>
            <li data-garage-reveal><span class="garage-step-icon"><x-store-icon name="calendar" :size="22"/></span><h3>Confirm the visit</h3><p>The workshop reviews your request and contacts you about availability.</p></li>
            <li data-garage-reveal><span class="garage-step-icon"><x-store-icon name="wrench" :size="22"/></span><h3>Discuss the work</h3><p>Bring your vehicle to Baridhara to review the work with the team.</p></li>
        </ol>
    </section>

    <section class="garage-visit-band" aria-labelledby="garage-visit-title">
        <div class="container garage-section garage-visit">
            <div class="garage-visit-copy" data-garage-reveal>
                <p class="garage-kicker">Visit Auto Care</p>
                <h2 id="garage-visit-title">See you in Baridhara.</h2>
                <p>{{ config('autocare.address') }}</p>
                <div class="button-row">
                    <a class="btn btn-primary" href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode(config('autocare.address')) }}" target="_blank" rel="noopener noreferrer">Get Directions <x-store-icon name="up-right" :size="17"/></a>
                    <a class="btn btn-outline-light" href="tel:{{ config('autocare.phone') }}"><x-store-icon name="phone" :size="17"/> Call the Workshop</a>
                </div>
            </div>
            <div class="garage-faq" data-garage-reveal>
                <h3>Workshop questions</h3>
                <details><summary>Is my requested time confirmed?<x-store-icon name="chevron" :size="16"/></summary><p>Your booking reference confirms we received the request. The workshop will contact you about availability.</p></details>
                <details><summary>How do I ask about a customization?<x-store-icon name="chevron" :size="16"/></summary><p>Include your vehicle details, the work you have in mind and optional photos in the <a href="{{ route('quote') }}">quote form</a>.</p></details>
                <a class="text-link" href="{{ route('projects') }}">Workshop projects <x-store-icon name="arrow" :size="18"/></a>
            </div>
        </div>
    </section>
</div>
@endsection
