@props(['services'])

@php
    $layers = [
        'bodywork' => [
            'label' => 'Bodywork',
            'icon' => 'car',
            'description' => 'The outer body and finish shape how your car looks and feels. Explore detailing options or tell us what you have in mind for a customization.',
            'service' => 'detailing',
        ],
        'powertrain' => [
            'label' => 'Powertrain',
            'icon' => 'engine',
            'description' => 'The engine and drivetrain deliver power to the wheels. Tell the workshop about changes in power, sounds or warning lights you have noticed.',
            'service' => 'vehicle-repair',
        ],
        'wheels' => [
            'label' => 'Wheels & chassis',
            'icon' => 'wheel',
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
            </div>
        </div>
        <div class="garage-breakdown" data-breakdown>
            <figure class="garage-diagram" data-garage-reveal>
                <div class="garage-diagram-stage" data-breakdown-stage>
                    <img src="{{ asset('images/workshop-breakdown.webp') }}" alt="Exploded illustration of a car body, powertrain, chassis and wheels" width="1200" height="800" loading="lazy" decoding="async">
                    <div class="garage-hotspots" hidden>
                        @foreach($layers as $key => $layer)
                            <button type="button" class="garage-hotspot" data-breakdown-point="{{ $key }}" aria-label="View {{ strtolower($layer['label']) }}" aria-controls="garage-layer-{{ $key }}" aria-pressed="false">
                                <span aria-hidden="true"></span>
                            </button>
                        @endforeach
                    </div>
                </div>
                <figcaption>Illustrative vehicle layout</figcaption>
            </figure>
            <div class="garage-layer-stack" aria-label="Vehicle layers" data-garage-reveal>
                @foreach($layers as $key => $layer)
                    @php $service = $services->firstWhere('slug', $layer['service']); @endphp
                    <details class="garage-layer" id="garage-layer-{{ $key }}" data-breakdown-layer="{{ $key }}" name="garage-layer" @if($loop->first) open @endif>
                        <summary>
                            <span class="garage-layer-icon"><x-store-icon :name="$layer['icon']" :size="21"/></span>
                            {{ $layer['label'] }}
                            <x-store-icon name="chevron" :size="16" class="garage-layer-chevron"/>
                        </summary>
                        <div class="garage-layer-copy">
                            <p>{{ $layer['description'] }}</p>
                            @if($service)
                                <a class="text-link" href="{{ route('service', $service->slug) }}">{{ $service->name }} <x-store-icon name="arrow" :size="15"/></a>
                            @else
                                <a class="text-link" href="{{ route('booking') }}">Explore workshop services <x-store-icon name="arrow" :size="15"/></a>
                            @endif
                        </div>
                    </details>
                @endforeach
            </div>
        </div>
    </div>
</section>
