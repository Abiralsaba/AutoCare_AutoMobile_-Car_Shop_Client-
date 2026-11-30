@extends('layouts.store')

@section('head')
<link rel="preload" as="image" href="{{ asset('images/workshop-hero-mobile.webp') }}" media="(max-width: 640px)" fetchpriority="high">
<link rel="preload" as="image" href="{{ asset('images/workshop-hero.webp') }}" media="(min-width: 641px)" fetchpriority="high">
@endsection

@section('content')
<div class="garage-experience" data-garage>
    <section class="garage-hero" aria-labelledby="garage-title">
        <picture class="garage-hero-media">
            <source media="(max-width: 640px)" srcset="{{ asset('images/workshop-hero-mobile.webp') }}">
            <img src="{{ asset('images/workshop-hero.webp') }}" alt="" width="1536" height="1024" fetchpriority="high">
        </picture>
        <div class="garage-hero-marquee" aria-hidden="true">
            <div class="garage-marquee-track is-left">
                <span class="garage-marquee-seq">AUTOCARE AUTOMOBILE WORKSHOP <i>·</i> BARIDHARA DHAKA <i>·</i> AUTOCARE AUTOMOBILE WORKSHOP <i>·</i>&nbsp;</span>
                <span class="garage-marquee-seq">AUTOCARE AUTOMOBILE WORKSHOP <i>·</i> BARIDHARA DHAKA <i>·</i> AUTOCARE AUTOMOBILE WORKSHOP <i>·</i>&nbsp;</span>
            </div>
            <div class="garage-marquee-track is-right">
                <span class="garage-marquee-seq">COMPLETE AUTO SOLUTION <i>·</i> REPAIR <i>·</i> CUSTOMIZATION <i>·</i> DETAILING <i>·</i> CAR WASH <i>·</i>&nbsp;</span>
                <span class="garage-marquee-seq">COMPLETE AUTO SOLUTION <i>·</i> REPAIR <i>·</i> CUSTOMIZATION <i>·</i> DETAILING <i>·</i> CAR WASH <i>·</i>&nbsp;</span>
            </div>
        </div>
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

    <section id="workshop-services" class="garage-services-band" aria-labelledby="workshop-services-title">
        <div class="garage-services-marquee" aria-hidden="true">
            <div class="garage-marquee-track is-left">
                <span class="garage-marquee-seq">AUTOCARE AUTOMOBILE WORKSHOP <i>·</i> AUTOCARE AUTOMOBILE WORKSHOP <i>·</i>&nbsp;</span>
                <span class="garage-marquee-seq">AUTOCARE AUTOMOBILE WORKSHOP <i>·</i> AUTOCARE AUTOMOBILE WORKSHOP <i>·</i>&nbsp;</span>
            </div>
            <div class="garage-marquee-track is-right is-crimson">
                <span class="garage-marquee-seq">VEHICLE REPAIR <i>·</i> CUSTOMIZATION <i>·</i> DETAILING <i>·</i> CAR WASH <i>·</i>&nbsp;</span>
                <span class="garage-marquee-seq">VEHICLE REPAIR <i>·</i> CUSTOMIZATION <i>·</i> DETAILING <i>·</i> CAR WASH <i>·</i>&nbsp;</span>
            </div>
        </div>
        <div class="container garage-section garage-services-inner">
            <div class="garage-heading-row" data-garage-reveal>
                <div>
                    <p class="garage-kicker">Workshop services</p>
                    <h2 id="workshop-services-title">What does your car need?</h2>
                    <p class="garage-services-lead">Dedicated Baridhara bays for diagnostics, mechanical repair, bespoke customization, deep detailing, and thorough car wash.</p>
                </div>
                <a class="btn btn-outline-light garage-process-cta" href="{{ route('services') }}">View all services <x-store-icon name="arrow" :size="16"/></a>
            </div>
            <div class="garage-services">
                @foreach($services as $service)
                    <article class="garage-service" data-garage-reveal>
                        <div class="garage-service-head">
                            <span class="garage-service-icon"><x-store-icon :name="$service->icon" :size="24"/></span>
                            <span class="garage-service-num" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <h3>{{ $service->name }}</h3>
                        <p>{{ $service->description }}</p>
                        <div class="garage-service-foot">
                            <a class="garage-service-cta" href="{{ route('service', $service->slug) }}" aria-label="Explore {{ $service->name }}">Explore service <x-store-icon name="up-right" :size="15"/></a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <x-workshop-breakdown :services="$services"/>

    <section id="workshop-process" class="garage-process-band" aria-labelledby="garage-process-title">
        <div class="garage-process-marquee" aria-hidden="true">
            <div class="garage-marquee-track is-left">
                <span class="garage-marquee-seq">WORKSHOP JOURNEY <i>·</i> APPOINTMENT <i>·</i> INSPECTION <i>·</i>&nbsp;</span>
                <span class="garage-marquee-seq">WORKSHOP JOURNEY <i>·</i> APPOINTMENT <i>·</i> INSPECTION <i>·</i>&nbsp;</span>
            </div>
            <div class="garage-marquee-track is-right is-crimson">
                <span class="garage-marquee-seq">PRECISION CARE <i>·</i> BARIDHARA BAY <i>·</i> QUALITY HANDOVER <i>·</i>&nbsp;</span>
                <span class="garage-marquee-seq">PRECISION CARE <i>·</i> BARIDHARA BAY <i>·</i> QUALITY HANDOVER <i>·</i>&nbsp;</span>
            </div>
        </div>
        <div class="container garage-section garage-process-inner">
            <div class="garage-process-head" data-garage-reveal>
                <p class="garage-kicker">Your appointment</p>
                <h2 id="garage-process-title">From request to workshop.</h2>
                <p class="garage-process-lead">Four clear milestones from submitting your vehicle details to rolling out of our Baridhara service bay.</p>
            </div>
            <ol class="garage-steps garage-tree">
                <li class="garage-tree-item is-left" data-garage-reveal>
                    <div class="garage-tree-card">
                        <div class="garage-step-head">
                            <span class="garage-step-icon"><x-store-icon name="car" :size="22"/></span>
                            <span class="garage-step-tag">Step 01</span>
                            <span class="garage-step-num" aria-hidden="true">01</span>
                        </div>
                        <h3>Share your vehicle details</h3>
                        <p>Tell us your vehicle make, the service you need, and your preferred date to visit.</p>
                        <span class="garage-step-meta">Online booking or phone · ~2 min</span>
                    </div>
                    <span class="garage-tree-node" aria-hidden="true"></span>
                </li>
                <li class="garage-tree-item is-right" data-garage-reveal>
                    <span class="garage-tree-node" aria-hidden="true"></span>
                    <div class="garage-tree-card">
                        <div class="garage-step-head">
                            <span class="garage-step-icon"><x-store-icon name="calendar" :size="22"/></span>
                            <span class="garage-step-tag">Step 02</span>
                            <span class="garage-step-num" aria-hidden="true">02</span>
                        </div>
                        <h3>Confirm the visit</h3>
                        <p>Our Baridhara workshop team reviews your request and contacts you directly to confirm bay availability.</p>
                        <span class="garage-step-meta">Direct team callback · Asia/Dhaka</span>
                    </div>
                </li>
                <li class="garage-tree-item is-left" data-garage-reveal>
                    <div class="garage-tree-card">
                        <div class="garage-step-head">
                            <span class="garage-step-icon"><x-store-icon name="wrench" :size="22"/></span>
                            <span class="garage-step-tag">Step 03</span>
                            <span class="garage-step-num" aria-hidden="true">03</span>
                        </div>
                        <h3>Inspect &amp; discuss the work</h3>
                        <p>Bring your car to our Baridhara bay to inspect the scope together with the technician before work begins.</p>
                        <span class="garage-step-meta">Baridhara J Block · Road 18, Shed 6</span>
                    </div>
                    <span class="garage-tree-node" aria-hidden="true"></span>
                </li>
                <li class="garage-tree-item is-right" data-garage-reveal>
                    <span class="garage-tree-node" aria-hidden="true"></span>
                    <div class="garage-tree-card">
                        <div class="garage-step-head">
                            <span class="garage-step-icon"><x-store-icon name="shield" :size="22"/></span>
                            <span class="garage-step-tag">Step 04</span>
                            <span class="garage-step-num" aria-hidden="true">04</span>
                        </div>
                        <h3>Precision care &amp; handover</h3>
                        <p>We complete the agreed service, perform a final walkthrough inspection, and hand your vehicle back ready for Dhaka roads.</p>
                        <span class="garage-step-meta">Final technician check · Ready to drive</span>
                    </div>
                </li>
            </ol>
            <div class="garage-tree-cta" data-garage-reveal>
                <a class="btn btn-primary garage-tree-action" href="{{ route('booking') }}"><x-store-icon name="wrench" :size="17"/> Request a Car Service <x-store-icon name="arrow" :size="16"/></a>
            </div>
        </div>
    </section>

    <section class="garage-signature-band" aria-labelledby="garage-signature-title">
        <div class="garage-signature-marquee" aria-hidden="true">
            <div class="garage-marquee-track is-left">
                <span class="garage-marquee-seq">AUTOCARE AUTOMOBILE WORKSHOP <i>·</i> AUTOCARE AUTOMOBILE WORKSHOP <i>·</i>&nbsp;</span>
                <span class="garage-marquee-seq">AUTOCARE AUTOMOBILE WORKSHOP <i>·</i> AUTOCARE AUTOMOBILE WORKSHOP <i>·</i>&nbsp;</span>
            </div>
            <div class="garage-marquee-track is-right is-crimson">
                <span class="garage-marquee-seq">REPAIR <i>·</i> CUSTOMIZATION <i>·</i> DETAILING <i>·</i> CAR WASH <i>·</i> BARIDHARA DHAKA <i>·</i>&nbsp;</span>
                <span class="garage-marquee-seq">REPAIR <i>·</i> CUSTOMIZATION <i>·</i> DETAILING <i>·</i> CAR WASH <i>·</i> BARIDHARA DHAKA <i>·</i>&nbsp;</span>
            </div>
        </div>
        <div class="container garage-signature-inner" data-garage-reveal>
            <p class="garage-signature-kicker">Complete Auto Solution</p>
            <h2 id="garage-signature-title">Autocare Automobile Workshop</h2>
            <p class="garage-signature-copy">Precision repair, custom builds, deep detailing, and thorough wash care — dedicated to keeping your car performing and looking its best in Baridhara, Dhaka.</p>
            <div class="button-row garage-signature-actions">
                <a class="btn btn-primary" href="{{ route('booking') }}"><x-store-icon name="calendar" :size="17"/> Schedule Workshop Visit <x-store-icon name="arrow" :size="16"/></a>
                <a class="btn btn-outline-light" href="{{ route('quote') }}">Get a Custom Quote <x-store-icon name="up-right" :size="16"/></a>
            </div>
        </div>
    </section>

    <section class="garage-visit-band" aria-labelledby="garage-visit-title">
        <div class="container garage-section garage-visit">
            <div class="garage-visit-copy" data-garage-reveal>
                <p class="garage-kicker">Visit Auto Care</p>
                <h2 id="garage-visit-title">See you in Baridhara.</h2>
                <p>{{ config('autocare.address') }} · {{ config('autocare.plus_code') }}</p>
                <div class="garage-map-frame">
                    <iframe
                        src="{{ config('autocare.map_embed_url') }}"
                        title="Autocare Automobile Workshop on Google Maps"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen></iframe>
                </div>
                <div class="button-row">
                    <a class="btn btn-primary" href="{{ config('autocare.map_url') }}" target="_blank" rel="noopener noreferrer">Get Directions <x-store-icon name="up-right" :size="17"/></a>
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
