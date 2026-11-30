@php $workshopTheme = request()->is('workshop', 'workshop/*'); @endphp
<!doctype html>
<html lang="en-BD">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php $pageTitle = ($title ?? 'Automotive Parts & Workshop in Dhaka').' | Auto Care'; @endphp
    @php $summary = $description ?? 'Auto Care brings automotive parts, vehicle repair, customization, detailing and car wash together in Baridhara, Dhaka.'; @endphp
    @php $socialImage = $ogImage ?? asset($workshopTheme ? 'images/workshop-hero.webp' : 'images/storefront/hero.webp'); @endphp
    @php $socialImageAlt = $ogImageAlt ?? ($title ?? 'Auto Care automotive parts and workshop in Dhaka'); @endphp
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $summary }}">
    <link rel="canonical" href="{{ url()->current() }}">
    @if(!empty($paginator) && method_exists($paginator, 'previousPageUrl') && $paginator->previousPageUrl())<link rel="prev" href="{{ $paginator->previousPageUrl() }}">@endif
    @if(!empty($paginator) && method_exists($paginator, 'nextPageUrl') && $paginator->nextPageUrl())<link rel="next" href="{{ $paginator->nextPageUrl() }}">@endif
    <meta name="robots" content="{{ config('autocare.indexable') && empty($noindex) ? 'index,follow' : 'noindex,follow' }}">
    <meta property="og:site_name" content="Auto Care">
    <meta property="og:locale" content="en_BD">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $summary }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $socialImage }}">
    <meta property="og:image:alt" content="{{ $socialImageAlt }}">
    <meta property="og:type" content="{{ $ogType ?? 'website' }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $summary }}">
    <meta name="twitter:image" content="{{ $socialImage }}">
    <meta name="theme-color" content="#131316">
    @if(config('autocare.search_console'))<meta name="google-site-verification" content="{{ config('autocare.search_console') }}">@endif
    @isset($structured)
        <script type="application/ld+json">{!! json_encode($structured, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) !!}</script>
    @endisset
    @yield('head')
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.ts'])
    @if($workshopTheme)@vite('resources/css/workshop.css')@endif
    @if(request()->routeIs('home', 'categories'))@vite('resources/css/storefront.css')@endif
</head>
<body @class(['workshop-theme' => $workshopTheme])>
<a class="skip-link" href="#content">Skip to content</a>
<header class="site-header">
    <div class="container header-main">
        <button data-menu-open class="icon-action mobile-toggle" aria-label="Open navigation" aria-controls="mobile-menu" aria-expanded="false"><x-store-icon name="menu" :size="24"/></button>
        <a class="wordmark" href="{{ route('home') }}">
            @if(config('autocare.logo'))
                <img class="business-logo" src="{{ asset(config('autocare.logo')) }}" alt="Auto Care">
            @else
                <span><strong>AUTO</strong> CARE<span class="wordmark-dot"></span></span>
                <small>COMPLETE AUTO SOLUTION</small>
            @endif
        </a>
        <div class="header-search">
            <form action="{{ route('search') }}" class="search" data-search-fallback>
                <label for="site-search" class="sr-only">Search parts</label>
                <input id="site-search" name="q" type="search" value="{{ is_string(request()->query('q')) ? request()->query('q') : '' }}" placeholder="Search parts, OEM numbers, brands..." maxlength="100" required>
                <button aria-label="Search parts"><x-store-icon name="search" :size="20"/></button>
            </form>
            <div data-search-island data-endpoint="{{ route('api.suggestions') }}" data-action="{{ route('search') }}"></div>
        </div>
        <div class="header-actions">
            <a class="icon-action account-action" aria-label="Account" href="{{ route(auth()->check() ? 'account' : 'login') }}"><x-store-icon name="user"/><span>Account</span></a>
            <a class="icon-action wishlist-action" aria-label="Wishlist" href="{{ route('wishlist') }}"><x-store-icon name="heart"/><span>Wishlist</span></a>
            <a class="icon-action cart-action" href="{{ route('cart') }}" aria-label="Cart, {{ session('cart_count', 0) }} items"><x-store-icon name="cart"/><span>Cart</span><b>{{ session('cart_count', 0) }}</b></a>
        </div>
    </div>
    <nav class="nav-strip" aria-label="Main navigation">
        <div class="container nav-inner">
            <div class="nav-group">
                <a class="nav-primary {{ request()->routeIs('shop') ? 'active' : '' }}" href="{{ route('shop') }}" @if(request()->routeIs('shop')) aria-current="page" @endif><x-store-icon name="grid" :size="16"/> All Parts</a>
                <div class="nav-disclosure">
                    <button data-disclosure aria-expanded="false" aria-controls="nav-cars">Shop by Car <x-store-icon name="chevron" :size="13"/></button>
                    <div class="nav-flyout" id="nav-cars" hidden><a href="{{ route('cars') }}">Browse vehicle makes <x-store-icon name="arrow" :size="15"/></a><a href="{{ route('home') }}#part-finder">Find parts by vehicle</a></div>
                </div>
                <div class="nav-disclosure">
                    <button data-disclosure aria-expanded="false" aria-controls="nav-brands">Shop by Brand <x-store-icon name="chevron" :size="13"/></button>
                    <div class="nav-flyout" id="nav-brands" hidden><a href="{{ route('brands') }}">Browse parts manufacturers <x-store-icon name="arrow" :size="15"/></a></div>
                </div>
                <div class="nav-disclosure">
                    <button data-disclosure aria-expanded="false" aria-controls="nav-categories">Shop by Category <x-store-icon name="chevron" :size="13"/></button>
                    <div class="nav-flyout" id="nav-categories" hidden><a href="{{ route('categories') }}">View all categories <x-store-icon name="arrow" :size="15"/></a><a href="{{ route('category', 'brakes') }}">Brakes</a><a href="{{ route('category', 'engine-filters') }}">Engine &amp; Filters</a></div>
                </div>
                <a href="{{ route('workshop') }}" @if($workshopTheme) aria-current="{{ request()->routeIs('workshop') ? 'page' : 'true' }}" @endif>Workshop</a>
                <a href="{{ route('offers') }}">Offers</a>
            </div>
            <div class="nav-utility">
                <div class="nav-meta">
                    <a class="nav-phone" href="tel:{{ config('autocare.phone') }}"><x-store-icon name="phone" :size="14"/> {{ config('autocare.phone') }}</a>
                    <a href="{{ route('track') }}"><x-store-icon name="truck" :size="16"/> Track Order</a>
                </div>
                <a href="{{ route('booking') }}" class="nav-book"><x-store-icon name="calendar" :size="17"/> Book a Service</a>
            </div>
        </div>
    </nav>
</header>
<dialog id="mobile-menu" class="mobile-menu" aria-labelledby="mobile-menu-heading">
    <div class="drawer-head"><strong id="mobile-menu-heading">Auto Care</strong><button class="icon-action" data-menu-close aria-label="Close navigation"><x-store-icon name="close" :size="23"/></button></div>
    <nav aria-label="Mobile navigation">
        @foreach(['home' => 'Home', 'shop' => 'All Parts', 'cars' => 'Shop by Car', 'brands' => 'Shop by Brand', 'categories' => 'Shop by Category', 'workshop' => 'Workshop', 'booking' => 'Book a Service', 'offers' => 'Offers', 'contact' => 'Contact & Support', 'track' => 'Track Order', 'wishlist' => 'Wishlist', (auth()->check() ? 'account' : 'login') => 'Account'] as $route => $label)
            <a href="{{ route($route) }}">{{ $label }}<x-store-icon name="arrow" :size="16"/></a>
        @endforeach
    </nav>
    <a class="drawer-phone" href="tel:{{ config('autocare.phone') }}"><x-store-icon name="phone" :size="17"/> {{ config('autocare.phone') }}</a>
</dialog>
<main id="content">
    @if(session('status') || $errors->has('form'))
        <div class="container notice-wrap">
            @if(session('status'))<p class="notice" role="status">{{ session('status') }}</p>@endif
            @if($errors->has('form'))<p class="notice error" role="alert">{{ $errors->first('form') }}</p>@endif
        </div>
    @endif
    @yield('content')
</main>
<footer class="footer">
    <div class="container footer-grid">
        <div>
            <a class="wordmark" href="{{ route('home') }}">
                @if(config('autocare.logo'))<img class="business-logo" src="{{ asset(config('autocare.logo')) }}" alt="Auto Care" loading="lazy">
                @else<span><strong>AUTO</strong> CARE<span class="wordmark-dot"></span></span><small>COMPLETE AUTO SOLUTION</small>@endif
            </a>
            <p>Automotive parts and workshop services in Baridhara, Dhaka.</p>
            <a class="footer-phone" href="tel:{{ config('autocare.phone') }}"><x-store-icon name="phone" :size="16"/> {{ config('autocare.phone') }}</a>
        </div>
        <div><h2>Shop</h2><a href="{{ route('shop') }}">All Parts</a><a href="{{ route('cars') }}">Shop by Car</a><a href="{{ route('brands') }}">Shop by Brand</a><a href="{{ route('categories') }}">Shop by Category</a></div>
        <div><h2>Workshop</h2><a href="{{ route('services') }}">Our Services</a><a href="{{ route('booking') }}">Book a Service</a><a href="{{ route('quote') }}">Get a Quote</a><a href="{{ route('projects') }}">Workshop Projects</a></div>
        <div><h2>Support</h2><a href="{{ route('about') }}">About Auto Care</a><a href="{{ route('track') }}">Track Order</a><a href="{{ route('contact') }}">Contact Us</a><a href="{{ route('shipping') }}">Shipping</a><a href="{{ route('photo-credits') }}">Photo Credits</a></div>
    </div>
    <div class="container footer-end"><span>© {{ now()->year }} Auto Care</span><div><a href="{{ route('privacy') }}">Privacy</a><a href="{{ route('terms') }}">Terms</a><a href="{{ route('returns') }}">Returns</a>@if(config('autocare.analytics') || config('autocare.pixel'))<button data-consent-open>Privacy choices</button>@endif</div></div>
</footer>
@if(config('autocare.analytics') || config('autocare.pixel'))
    <div data-consent data-ga="{{ config('autocare.analytics') }}" data-pixel="{{ config('autocare.pixel') }}" data-event="{{ json_encode(session('marketing_event', $marketingEvent ?? null)) }}"></div>
@endif
</body>
</html>
