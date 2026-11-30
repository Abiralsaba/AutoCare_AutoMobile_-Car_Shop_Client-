@props(['services'])

@php
    $layers = [
        'bodywork' => [
            'index' => '01',
            'label' => 'Bodywork',
            'short' => 'Bodywork',
            'icon' => 'car',
            'tags' => ['Detailing', 'Paint finish', 'Customization'],
            'description' => 'The outer body and finish shape how your car looks and feels. Explore detailing options or tell us what you have in mind for a customization.',
            'service' => 'detailing',
        ],
        'powertrain' => [
            'index' => '02',
            'label' => 'Powertrain',
            'short' => 'Powertrain',
            'icon' => 'engine',
            'tags' => ['Engine', 'Drivetrain', 'Diagnostics'],
            'description' => 'The engine and drivetrain deliver power to the wheels. Tell the workshop about changes in power, sounds or warning lights you have noticed.',
            'service' => 'vehicle-repair',
        ],
        'wheels' => [
            'index' => '03',
            'label' => 'Wheels & chassis',
            'short' => 'Wheels',
            'icon' => 'wheel',
            'tags' => ['Suspension', 'Brakes', 'Handling'],
            'description' => 'Wheels, suspension and chassis connect the car to the road. Share concerns about handling, vibration or unusual noises when you request a repair.',
            'service' => 'vehicle-repair',
        ],
    ];
@endphp

<section class="garage-breakdown-band" aria-labelledby="garage-breakdown-title">
    <div class="container garage-section">
        <div class="garage-heading-row" data-garage-reveal>
            <div>
                <p class="garage-kicker">Vehicle breakdown</p>
                <h2 id="garage-breakdown-title">The car, layer by layer.</h2>
                <p class="garage-breakdown-lead">Select any marker on the vehicle diagram or pick a system to explore how our workshop inspects and services each layer.</p>
            </div>
            <span class="garage-breakdown-pill">3 Interactive Layers</span>
        </div>
        <div class="garage-breakdown" data-breakdown>
            <figure class="garage-diagram" data-garage-reveal>
                <div class="garage-diagram-bar" aria-hidden="true">
                    <span>Inspection view · Exploded architecture</span>
                    <span>Select a marker +</span>
                </div>
                <div class="garage-diagram-stage" data-breakdown-stage>
                    <img src="{{ asset('images/workshop-breakdown.webp') }}" alt="Exploded illustration of a car body, powertrain, chassis and wheels" width="1200" height="800" loading="lazy" decoding="async">
                    <div class="garage-hotspots" hidden>
                        @foreach($layers as $key => $layer)
                            <button type="button" class="garage-hotspot" data-breakdown-point="{{ $key }}" aria-label="View {{ strtolower($layer['label']) }}" aria-controls="garage-layer-{{ $key }}" aria-pressed="false">
                                <span class="garage-hotspot-dot" aria-hidden="true"></span>
                                <em class="garage-hotspot-tag" aria-hidden="true">{{ $layer['short'] }}</em>
                            </button>
                        @endforeach
                    </div>
                </div>
                <figcaption>
                    <span>Click or tap a system point to inspect</span>
                    <span>Illustrative vehicle layout</span>
                </figcaption>
            </figure>
            <div class="garage-layer-stack" aria-label="Vehicle layers" data-garage-reveal>
                @foreach($layers as $key => $layer)
                    @php $service = $services->firstWhere('slug', $layer['service']); @endphp
                    <details class="garage-layer" id="garage-layer-{{ $key }}" data-breakdown-layer="{{ $key }}" name="garage-layer" @if($loop->first) open @endif>
                        <summary>
                            <span class="garage-layer-icon"><x-store-icon :name="$layer['icon']" :size="21"/></span>
                            <span class="garage-layer-title">
                                <small>Layer {{ $layer['index'] }}</small>
                                <strong>{{ $layer['label'] }}</strong>
                            </span>
                            <span class="garage-layer-chevron" aria-hidden="true"><x-store-icon name="chevron" :size="15"/></span>
                        </summary>
                        <div class="garage-layer-copy">
                            <p>{{ $layer['description'] }}</p>
                            <ul class="garage-layer-tags" aria-label="{{ $layer['label'] }} focus areas">
                                @foreach($layer['tags'] as $tag)<li>{{ $tag }}</li>@endforeach
                            </ul>
                            @if($service)
                                <a class="garage-layer-cta" href="{{ route('service', $service->slug) }}">{{ $service->name }} <x-store-icon name="arrow" :size="15"/></a>
                            @else
                                <a class="garage-layer-cta" href="{{ route('booking') }}">Explore workshop services <x-store-icon name="arrow" :size="15"/></a>
                            @endif
                        </div>
                    </details>
                @endforeach
            </div>
        </div>
    </div>
</section>
