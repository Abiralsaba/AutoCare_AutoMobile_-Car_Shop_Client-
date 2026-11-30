<?php

namespace App\Http\Controllers;

use App\Domain\Catalogue;
use App\Domain\Commerce;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

final class CatalogueController
{
    public function __construct(private Catalogue $catalogue) {}

    public function index(Request $request)
    {
        $title = match ($request->route()->getName()) {
            'search' => 'Search Parts',
            'offers' => 'Offers',
            default => 'Shop Parts',
        };

        return $this->results($request, $title, $title === 'Offers' ? ['offer' => true] : []);
    }

    public function brand(Request $request, string $slug)
    {
        $brand = DB::table('brands')->where('slug', $slug)->first();
        abort_unless($brand, 404);

        return $this->results($request, $brand->name, ['brand' => $brand->slug], ['Brands' => route('brands')]);
    }

    public function category(Request $request, string $slug)
    {
        $category = DB::table('categories')->where('slug', $slug)->first();
        abort_unless($category, 404);

        $children = DB::table('categories')->where('parent_id', $category->id)->orderBy('name')->limit(48)->get(['name', 'slug']);

        return $this->results($request, $category->name, ['category' => $category->slug], ['Categories' => route('categories')], $children);
    }

    public function make(Request $request, string $make)
    {
        $vehicle = DB::table('vehicle_makes')->where('slug', $make)->first();
        abort_unless($vehicle, 404);
        $models = DB::table('vehicle_models')->where('vehicle_make_id', $vehicle->id)->orderBy('name')->get(['slug', 'name']);

        return view('pages.taxonomy', [
            'title' => $vehicle->name, 'description' => 'Choose a '.$vehicle->name.' model to browse compatible parts.',
            'parents' => ['Vehicles' => route('cars')],
            'links' => $models->map(fn ($model) => ['name' => $model->name, 'url' => route('car.model', [$make, $model->slug]), 'icon' => 'car']),
            'browseLink' => route('shop', ['make' => $make]),
            'structured' => ['@context' => 'https://schema.org', '@graph' => [
                ['@type' => 'CollectionPage', 'name' => $vehicle->name.' Parts', 'url' => url()->current()],
                SiteController::breadcrumb($vehicle->name, ['Vehicles' => route('cars')]),
            ]],
        ]);
    }

    public function model(Request $request, string $make, string $model)
    {
        $vehicle = DB::table('vehicle_models as m')->join('vehicle_makes as k', 'k.id', '=', 'm.vehicle_make_id')
            ->where('k.slug', $make)->where('m.slug', $model)->first(['m.name', 'm.id', 'k.name as make']);
        abort_unless($vehicle, 404);

        return $this->results($request, $vehicle->make.' '.$vehicle->name, ['make' => $make, 'model' => $model], [
            'Vehicles' => route('cars'), $vehicle->make => route('car.make', $make),
        ]);
    }

    public function taxonomy(Request $request)
    {
        $name = $request->route()->getName();
        [$title, $description, $table, $route, $icon] = match ($name) {
            'cars' => ['Shop by Car', 'Choose a vehicle make to find parts with verified fitment.', 'vehicle_makes', 'car.make', 'car'],
            'brands' => ['Shop by Brand', 'Browse automotive parts manufacturers.', 'brands', 'brand', 'tag'],
            default => ['Shop by Category', 'Explore automotive systems and part types.', 'categories', 'category', 'package'],
        };
        $search = $request->validate(['q' => ['nullable', 'string', 'max:100']])['q'] ?? '';
        $items = DB::table($table)->when($search, fn ($query) => $query->whereRaw("name LIKE ? ESCAPE '!'", [$this->catalogue->pattern($search)]))
            ->orderBy('name')->paginate(48)->withQueryString();

        return view('pages.taxonomy', [
            'title' => $title, 'description' => $description, 'search' => $search, 'items' => $items, 'paginator' => $items,
            'noindex' => $request->query() !== [],
            'structured' => ['@context' => 'https://schema.org', '@graph' => [
                ['@type' => 'CollectionPage', 'name' => $title, 'description' => $description, 'url' => url()->current()],
                SiteController::breadcrumb($title),
            ]],
            'links' => $items->getCollection()->map(fn ($item) => ['name' => $item->name, 'slug' => $item->slug, 'url' => route($route, $item->slug), 'icon' => $item->icon ?? $icon]),
        ]);
    }

    public function product(Request $request, string $slug)
    {
        $product = $this->catalogue->published()->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
            ->where('p.slug', $slug)->first(['p.*', 'b.name as brand', 'b.slug as brand_slug']);
        abort_unless($product, 404);

        $variant = $request->validate(['variant' => ['nullable', 'integer', 'exists:vehicle_variants,id']])['variant'] ?? null;
        $images = DB::table('product_images')->where('product_id', $product->id)->orderBy('position')->orderBy('id')->get();
        $category = DB::table('product_categories as pc')->join('categories as c', 'c.id', '=', 'pc.category_id')
            ->where('pc.product_id', $product->id)->first(['c.name', 'c.slug']);
        $parents = ['Shop Parts' => route('shop')] + ($category ? [$category->name => route('category', $category->slug)] : []);
        $related = $category ? $this->catalogue->listings(['category' => [$category->slug]])->where('p.id', '<>', $product->id)->limit(4)->get() : collect();
        $numbers = DB::table('product_part_numbers')->where('product_id', $product->id)->get();
        $conditionUrl = match ($product->condition) {
            'reconditioned' => 'https://schema.org/RefurbishedCondition',
            'used' => 'https://schema.org/UsedCondition',
            default => 'https://schema.org/NewCondition',
        };
        $structured = [
            '@type' => 'Product', 'name' => $product->name, 'sku' => $product->sku,
            'offers' => [
                '@type' => 'Offer', 'priceCurrency' => 'BDT', 'price' => Commerce::money($product->price_minor, false),
                'itemCondition' => $conditionUrl,
                'availability' => 'https://schema.org/'.($product->stock > 0 ? 'InStock' : 'OutOfStock'),
                'url' => route('product', $slug),
            ],
        ];
        if ($product->description) {
            $structured['description'] = $product->description;
        }
        if ($category) {
            $structured['category'] = $category->name;
        }
        if ($mpn = $numbers->first()?->number) {
            $structured['mpn'] = $mpn;
        }
        if ($product->brand) {
            $structured['brand'] = ['@type' => 'Brand', 'name' => $product->brand];
        }
        if ($images->isNotEmpty()) {
            $structured['image'] = $images->map(fn ($image) => url(Storage::url($image->path)))->all();
        }
        $primaryImage = $images->first();

        return view('pages.product', [
            'title' => $product->name,
            'description' => $product->description ?: ($product->name.' — '.($product->brand ? $product->brand.' ' : '').'automotive part at Auto Care, Dhaka.'),
            'ogType' => 'product',
            'ogImage' => $primaryImage ? url(Storage::url($primaryImage->path)) : null,
            'ogImageAlt' => $primaryImage->alt ?? $product->name,
            'product' => $product, 'images' => $images, 'parents' => $parents, 'related' => $related,
            'numbers' => $numbers,
            'attributes' => DB::table('product_attribute_values as av')->join('product_attributes as a', 'a.id', '=', 'av.product_attribute_id')
                ->where('av.product_id', $product->id)->orderBy('a.name')->get(['a.name', 'av.value']),
            'fitmentStatus' => $this->catalogue->fitmentStatus($product, $variant === null ? null : (int) $variant),
            'structured' => ['@context' => 'https://schema.org', '@graph' => [$structured, SiteController::breadcrumb($product->name, $parents)]],
            'marketingEvent' => Commerce::productEvent('ViewContent', $product),
        ]);
    }

    public function api(Request $request)
    {
        $filters = $this->catalogue->filters($request);

        if ($request->routeIs('api.facets')) {
            return response()->json(['data' => $this->catalogue->facets($filters)]);
        }

        $limit = $request->validate(['per_page' => ['nullable', 'integer', 'between:1,48']])['per_page'] ?? 24;
        $result = $this->catalogue->listings($filters)->paginate((int) $limit)->withQueryString();
        $result->through(fn ($product) => (array) $product + [
            'url' => route('product', $product->slug),
            'image' => $product->cover ? url(Storage::url($product->cover)) : null,
        ]);

        return response()->json($result);
    }

    public function suggestions(Request $request)
    {
        $q = $request->validate(['q' => ['required', 'string', 'min:2', 'max:100']])['q'];
        $data = $this->catalogue->listings(['q' => $q])->limit(6)->get()
            ->map(fn ($item) => ['name' => $item->name, 'url' => route('product', $item->slug)]);

        return response()->json(['data' => $data]);
    }

    public function choices(Request $request, string $level)
    {
        [$table, $columns, $scope, $parent] = match ($level) {
            'makes' => ['vehicle_makes', ['id', 'name', 'slug'], null, null],
            'models' => ['vehicle_models', ['id', 'name', 'slug'], 'vehicle_make_id', 'make'],
            'generations' => ['vehicle_generations', ['id', 'name', 'year_from', 'year_to'], 'vehicle_model_id', 'model'],
            'variants' => ['vehicle_variants', ['id', 'name', 'engine_code', 'chassis_code'], 'vehicle_generation_id', 'generation'],
            default => abort(404),
        };
        $query = DB::table($table)->orderBy('name');
        if ($parent) {
            $parentTable = match ($parent) {
                'make' => 'vehicle_makes', 'model' => 'vehicle_models', default => 'vehicle_generations',
            };
            $id = $request->validate([$parent => ['required', 'integer', 'exists:'.$parentTable.',id']])[$parent];
            $query->where($scope, $id);
        }

        return response()->json(['data' => $query->get($columns)]);
    }

    public function taxonomyApi(string $level)
    {
        $table = match ($level) {
            'brands' => 'brands', 'categories' => 'categories', default => abort(404),
        };
        $items = DB::table($table)->orderBy('name')->paginate(48);

        return response()->json($items);
    }

    private function results(Request $request, string $title, array $fixed, array $parents = [], $children = null)
    {
        $errors = [];
        try {
            $filters = $this->catalogue->filters($request, $fixed);
        } catch (ValidationException $exception) {
            $errors = Arr::flatten($exception->errors());
            $filters = $this->catalogue->filters(new Request, $fixed);
        }

        $base = url()->current();
        $selected = Arr::except($filters, ['offer', 'page', ...array_keys($fixed)]);
        $products = $this->catalogue->listings($filters)->paginate(24, page: $filters['page'] ?? 1)->appends($selected);
        $facets = $this->catalogue->facets($filters);
        $description = match ($request->route()->getName()) {
            'offers' => 'Browse current Auto Care parts offers.',
            'search' => 'Search the parts catalogue by name, brand, SKU or manufacturer part number.',
            default => 'Browse parts, then narrow your results by vehicle, manufacturer, category or price.',
        };

        return response()->view('pages.catalogue', [
            'title' => $title, 'description' => $description, 'parents' => $parents, 'filters' => $filters,
            'selected' => $selected, 'validationErrors' => $errors, 'fixed' => $fixed, 'products' => $products, 'paginator' => $products,
            'facets' => $facets, 'base' => $base, 'children' => $children, 'sorts' => $this->catalogue->sorts(), 'vehicleChoices' => $this->vehicleChoices($filters),
            'structured' => ['@context' => 'https://schema.org'] + SiteController::breadcrumb($title, $parents), 'noindex' => $request->routeIs('search') || $request->query() !== [],
            'marketingEvent' => empty($filters['q']) ? null : ['name' => 'Search', 'params' => ['result_count' => $products->total()]],
        ], $errors ? 422 : 200);
    }

    private function vehicleChoices(array $filters): array
    {
        $makes = DB::table('vehicle_makes')->orderBy('name')->get(['id', 'slug', 'name']);
        $make = $makes->firstWhere('slug', $filters['make'] ?? '');
        $models = $make ? DB::table('vehicle_models')->where('vehicle_make_id', $make->id)->orderBy('name')->get() : collect();
        $model = $models->firstWhere('slug', $filters['model'] ?? '');
        $generations = $model ? DB::table('vehicle_generations')->where('vehicle_model_id', $model->id)->orderBy('year_from')->get() : collect();
        $variants = isset($filters['generation']) ? DB::table('vehicle_variants')->where('vehicle_generation_id', $filters['generation'])->orderBy('name')->get() : collect();

        return compact('makes', 'models', 'generations', 'variants');
    }
}
