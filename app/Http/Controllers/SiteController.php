<?php

namespace App\Http\Controllers;

use App\Domain\BangladeshPhone;
use App\Domain\Catalogue;
use App\Domain\Commerce;
use App\Domain\FormKey;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

final class SiteController
{
    public function home(Catalogue $catalogue)
    {
        return view('pages.home', [
            'categories' => DB::table('categories')->whereNull('parent_id')->orderBy('id')->get(['slug', 'name', 'icon']),
            'services' => DB::table('workshop_services')->where('active', true)->orderBy('id')->get(),
            'vehicleMakes' => DB::table('vehicle_makes')->orderBy('name')->get(['id', 'name', 'slug']),
            'featured' => $catalogue->listings(['sort' => 'newest'])->limit(4)->get(),
            'structured' => [
                '@context' => 'https://schema.org',
                '@graph' => [
                    [
                        '@type' => 'AutoRepair',
                        '@id' => route('home').'#business',
                        'name' => 'Autocare Automobile Workshop',
                        'alternateName' => 'Auto Care',
                        'slogan' => 'Complete Auto Solution',
                        'url' => route('home'),
                        'image' => asset('images/storefront/hero.webp'),
                        'telephone' => '+88'.config('autocare.phone'),
                        'priceRange' => 'BDT',
                        'hasMap' => config('autocare.map_url'),
                        'geo' => ['@type' => 'GeoCoordinates', 'latitude' => config('autocare.map_lat'), 'longitude' => config('autocare.map_lng')],
                        'areaServed' => ['@type' => 'City', 'name' => 'Dhaka'],
                        'address' => ['@type' => 'PostalAddress', 'streetAddress' => config('autocare.address'), 'addressLocality' => 'Dhaka', 'addressCountry' => 'BD'],
                    ],
                    [
                        '@type' => 'WebSite',
                        '@id' => route('home').'#website',
                        'url' => route('home'),
                        'name' => 'Auto Care',
                        'publisher' => ['@id' => route('home').'#business'],
                        'potentialAction' => [
                            '@type' => 'SearchAction',
                            'target' => route('search').'?q={search_term_string}',
                            'query-input' => 'required name=search_term_string',
                        ],
                    ],
                ],
            ],
        ]);
    }

    public function photoCredits()
    {
        return view('pages.photo-credits', [
            'title' => 'Photo Credits',
            'description' => 'Sources and licenses for photography on the Auto Care storefront.',
            'photos' => config('storefront.photos'),
        ]);
    }

    public function about()
    {
        return view('pages.info', [
            'title' => 'About Auto Care',
            'description' => 'Autocare Automobile Workshop brings automotive parts and vehicle care together in Baridhara, Dhaka.',
            'heading' => 'Complete Auto Solution',
            'body' => 'Auto Care serves drivers who need help finding automotive parts or planning work for their vehicles. Our Baridhara workshop handles vehicle repair, customization, detailing and car wash enquiries.',
            'link' => route('workshop'), 'linkLabel' => 'Explore the Workshop',
        ]);
    }

    public function policy(Request $request)
    {
        $title = match ($request->route()->getName()) {
            'privacy' => 'Privacy Policy', 'terms' => 'Terms of Service', 'returns' => 'Return Policy', default => 'Shipping Policy',
        };
        $body = DB::table('site_settings')->where('key', $request->route()->getName().'_policy')->value('value');

        return view('pages.info', [
            'title' => $title, 'description' => $body ? null : 'Contact Auto Care for questions about this policy.',
            'heading' => $body ? $title : 'Policy awaiting publication',
            'body' => $body ?: 'Contact Auto Care if you have questions while this policy is being prepared.',
            'link' => route('contact'), 'linkLabel' => 'Contact Auto Care', 'noindex' => ! $body,
        ]);
    }

    public function contact()
    {
        return view('pages.contact', ['title' => 'Contact Auto Care', 'description' => 'Get help with parts, workshop requests and directions to Auto Care in Baridhara.']);
    }

    public function sendContact(Request $request)
    {
        BangladeshPhone::prepare($request);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => BangladeshPhone::rules(),
            'email' => ['nullable', 'email:rfc', 'max:254'],
            'message' => ['required', 'string', 'min:5', 'max:3000'],
        ]);
        DB::table('contact_messages')->insert($data + ['created_at' => now(), 'updated_at' => now()]);

        return to_route('contact')->with('status', 'Your message was received.');
    }

    public function robots()
    {
        $rules = config('autocare.indexable')
            ? "User-agent: *\nDisallow: /admin\nDisallow: /api/\nDisallow: /account\nDisallow: /cart\nDisallow: /checkout\nDisallow: /search\nSitemap: ".route('sitemap')."\n"
            : "User-agent: *\nDisallow: /\n";

        return response($rules)->header('Content-Type', 'text/plain');
    }

    public function sitemap(Catalogue $catalogue)
    {
        $urls = collect(['home', 'shop', 'cars', 'brands', 'categories', 'workshop', 'services', 'projects', 'contact', 'about'])
            ->map(fn ($name) => ['loc' => route($name), 'lastmod' => null]);
        foreach (['categories' => 'category', 'brands' => 'brand', 'vehicle_makes' => 'car.make', 'workshop_services' => 'service'] as $table => $name) {
            DB::table($table)->when($table === 'workshop_services', fn ($query) => $query->where('active', true))
                ->orderBy('id')->limit(10000)->get(['slug', 'updated_at'])
                ->each(fn ($row) => $urls->push(['loc' => route($name, $row->slug), 'lastmod' => $row->updated_at ? Carbon::parse($row->updated_at)->toAtomString() : null]));
        }
        $catalogue->published()->orderBy('p.id')->limit(max(1, 50000 - $urls->count()))->get(['p.slug', 'p.updated_at'])
            ->each(fn ($row) => $urls->push(['loc' => route('product', $row->slug), 'lastmod' => $row->updated_at ? Carbon::parse($row->updated_at)->toAtomString() : null]));

        $response = response()->view('pages.sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml')
            ->header('X-Robots-Tag', config('autocare.indexable') ? 'follow' : 'noindex');

        return config('autocare.indexable') ? $response->header('Cache-Control', 'public, max-age=300') : $response;
    }

    public function feed(Catalogue $catalogue)
    {
        abort_unless(config('autocare.feed_enabled') && config('autocare.indexable'), 404);

        return response()->streamDownload(function () use ($catalogue) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['id', 'title', 'description', 'availability', 'condition', 'price', 'link', 'image_link', 'brand'], escape: '');
            $catalogue->published()->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
                ->select(['p.*', 'b.name as brand'])
                ->selectSub(DB::table('product_images as pi')->select('pi.path')->whereColumn('pi.product_id', 'p.id')->orderBy('pi.position')->limit(1), 'cover')
                ->whereNotNull('p.description')->whereNotNull('b.name')->chunkById(250, function ($items) use ($file) {
                    foreach ($items as $item) {
                        if (! $item->cover || ! $item->description) {
                            continue;
                        }
                        $clean = fn (string $value) => preg_match('/^[\t\r\n ]*[=+@-]/', $value) ? "'".$value : $value;
                        fputcsv($file, [
                            $clean($item->sku), $clean($item->name), $clean($item->description), $item->stock ? 'in stock' : 'out of stock',
                            $item->condition, Commerce::money($item->price_minor, false).' BDT', route('product', $item->slug),
                            url(Storage::url($item->cover)), $clean($item->brand),
                        ], escape: '');
                    }
                }, 'p.id', 'id');
            fclose($file);
        }, 'autocare-products.csv', ['Content-Type' => 'text/csv', 'X-Robots-Tag' => 'noindex']);
    }

    public function formKey(Request $request, string $purpose)
    {
        return response()->json([
            'data' => [
                'form_key' => FormKey::issue($request, $purpose),
                'csrf_token' => $request->session()->token(),
            ],
        ])->header('Cache-Control', 'private, no-store');
    }

    public static function breadcrumb(string $name, array $parents = []): array
    {
        $list = [];
        foreach (['Home' => route('home')] + $parents + [$name => url()->current()] as $title => $url) {
            $list[] = ['@type' => 'ListItem', 'position' => count($list) + 1, 'name' => $title, 'item' => $url];
        }

        return ['@type' => 'BreadcrumbList', 'itemListElement' => $list];
    }
}
