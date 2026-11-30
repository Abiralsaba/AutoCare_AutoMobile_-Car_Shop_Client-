<?php

namespace Tests\Feature;

use Database\Seeders\DemoCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_routes_and_empty_catalogue(): void
    {
        $this->seed();
        foreach ([
            '/' => 'The right part.', '/shop' => 'Parts are on the way', '/offers' => 'No offers at the moment',
            '/cars' => 'Shop by Car', '/brands' => 'Shop by Brand', '/categories' => 'Shop by Category',
            '/categories/brakes' => 'Brakes', '/workshop' => 'Workshop.', '/workshop/services' => 'Vehicle Repair',
            '/workshop/services/detailing' => 'Request Detailing', '/workshop/booking' => 'Appointment details',
            '/workshop/quote' => 'Quotation details', '/workshop/projects' => 'Workshop projects will appear here',
            '/about' => 'Complete Auto Solution', '/contact' => 'Send an enquiry', '/privacy-policy' => 'Policy awaiting publication',
            '/cart' => 'Your cart is empty', '/checkout' => 'Add parts to check out', '/wishlist' => 'Save your favourite parts',
            '/login' => 'Sign In', '/register' => 'Create an Account', '/forgot-password' => 'Forgot Password',
            '/track-order' => 'Track an Order', '/admin/login' => 'Auto Care Administration', '/sitemap.xml' => '/categories/brakes',
        ] as $url => $expected) {
            $this->get($url)->assertOk()->assertSee($expected);
        }
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/products/missing-part')->assertNotFound();
        $this->get('/robots.txt')->assertSee('Disallow: /')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->get('/catalogue-feed.csv')->assertNotFound();
        $this->getJson('/api/v1/products')->assertOk()->assertJsonPath('total', 0);
    }

    public function test_opt_in_demo_catalogue_publishes_two_clearly_labelled_samples(): void
    {
        $this->seed();
        $this->seed(DemoCatalogSeeder::class);

        $this->get('/')->assertOk()->assertSee('Featured parts')->assertSee('Sample listing')
            ->assertSee('Performance Brake Disc Assembly')->assertSee('Adjustable Suspension Strut Set')
            ->assertSee('Add to Cart')->assertSee('Buy Now');
        $this->get('/shop')->assertOk()->assertSee('2 parts')->assertSee('Sample listing')->assertSee('Buy Now');
        $this->get('/products/sample-brake-disc-assembly')->assertOk()->assertSee('Fitment is unverified');
        $this->getJson('/api/v1/products')->assertOk()->assertJsonPath('total', 2);
    }

    public function test_search_facets_and_fitment_use_the_same_verified_records(): void
    {
        $brandId = DB::table('brands')->insertGetId(['name' => 'Test Brand', 'slug' => 'test-brand']);
        $category = DB::table('categories')->insertGetId(['name' => 'Test Category', 'slug' => 'test-category']);
        $child = DB::table('categories')->insertGetId(['name' => 'Test Child', 'slug' => 'test-child', 'parent_id' => $category]);
        $make = DB::table('vehicle_makes')->insertGetId(['name' => 'Fixture A', 'slug' => 'fixture-a']);
        $otherMake = DB::table('vehicle_makes')->insertGetId(['name' => 'Fixture B', 'slug' => 'fixture-b']);
        $model = DB::table('vehicle_models')->insertGetId(['name' => 'Fixture Model', 'slug' => 'fixture-model', 'vehicle_make_id' => $make]);
        $otherModel = DB::table('vehicle_models')->insertGetId(['name' => 'Fixture Other', 'slug' => 'fixture-other', 'vehicle_make_id' => $otherMake]);
        $generation = DB::table('vehicle_generations')->insertGetId(['name' => 'Fixture Gen', 'vehicle_model_id' => $model, 'year_from' => 2012, 'year_to' => 2020]);
        $variant = DB::table('vehicle_variants')->insertGetId(['name' => 'Fixture Variant', 'vehicle_generation_id' => $generation]);
        $alpha = $this->part('Alpha Brake Pad', 'alpha-pad', 'TEST-A', $brandId, 190000);
        $beta = $this->part('Beta Brake Pad', 'beta-pad', 'TEST-B', $brandId, 150000);
        $unknown = $this->part('Unknown Brake Pad', 'unknown-pad', 'TEST-C', $brandId, 220000);
        $blocked = $this->part('Blocked Brake Pad', 'blocked-pad', 'TEST-D', $brandId, 135000, universal: true);
        $draft = $this->part('Draft Brake Pad', 'draft-pad', 'TEST-E', $brandId, 100000, published: false);
        foreach ([$alpha, $beta, $unknown, $blocked, $draft] as $id) {
            DB::table('product_categories')->insert(['product_id' => $id, 'category_id' => $child]);
        }
        foreach ([$alpha => 'compatible', $beta => 'compatible', $blocked => 'incompatible'] as $id => $status) {
            DB::table('product_fitments')->insert(['product_id' => $id, 'vehicle_variant_id' => $variant, 'status' => $status, 'source' => 'Test fixture']);
        }
        DB::table('product_part_numbers')->insert(['product_id' => $alpha, 'number' => 'OEM-123', 'type' => 'oem']);

        $query = '?q=brake&make=fixture-a&model=fixture-model&generation='.$generation.'&variant='.$variant.'&year=2018&brand=test-brand&category=test-category&min=1000&max=2500&stock=in&sort=price_asc';
        $this->getJson('/api/v1/search'.$query)->assertOk()->assertJsonPath('total', 2)
            ->assertJsonPath('data.0.slug', 'beta-pad')->assertJsonPath('data.1.slug', 'alpha-pad');
        $this->get('/shop'.$query)->assertOk()->assertSee('2 parts')->assertDontSee('Unknown Brake Pad');
        $this->getJson('/api/v1/catalog/facets'.$query)->assertOk()->assertJsonPath('data.brands.0.count', 2)
            ->assertJsonPath('data.categories.0.count', 2);
        $this->getJson('/api/v1/search/suggestions?q=OEM-123')->assertOk()->assertJsonPath('data.0.name', 'Alpha Brake Pad');
        $this->getJson('/api/v1/search/suggestions?q=OEM123')->assertOk()->assertJsonPath('data.0.name', 'Alpha Brake Pad');
        $this->getJson('/api/v1/products?sort=best_selling')->assertUnprocessable()->assertJsonValidationErrors('sort');
        $this->getJson('/api/v1/products?q=%25')->assertOk()->assertJsonPath('total', 0);
        $this->getJson('/api/v1/products?make=fixture-a&model=fixture-other')->assertUnprocessable()->assertJsonValidationErrors('model');
        $this->getJson('/api/v1/products?make=fixture-a&model=fixture-model&generation='.$generation.'&year=2021')->assertUnprocessable();
        $this->getJson('/api/v1/products?min=8&max=2&sort=random')->assertUnprocessable()->assertJsonValidationErrors('sort');
        $this->getJson('/api/v1/products?per_page=50')->assertUnprocessable();
        $this->get('/shop?min=8&max=2')->assertUnprocessable()->assertSee('Maximum price');
        $this->get('/brands/test-brand')->assertOk()->assertSee('4 parts');
        $this->get('/categories/test-category')->assertOk()->assertSee('4 parts');
        $this->get('/cars/fixture-a/fixture-model')->assertOk()->assertSee('2 parts');
        $this->get('/cars/fixture-a/fixture-other')->assertNotFound();
        $this->getJson('/api/v1/vehicles/models?make='.$otherMake)->assertJsonPath('data.0.id', $otherModel);
        $this->get('/products/alpha-pad?variant='.$variant)->assertOk()->assertSee('Compatible with the selected variant.');
        $this->get('/products/blocked-pad?variant='.$variant)->assertOk()->assertSee('Incompatible with the selected variant.');
        $this->get('/products/unknown-pad?variant='.$variant)->assertOk()->assertSee('Fitment is unverified');
        $this->get('/products/draft-pad')->assertNotFound();
        $this->get('/sitemap.xml')->assertSee('alpha-pad')->assertDontSee('draft-pad');
    }

    public function test_seo_metadata_structured_data_and_indexing_rules(): void
    {
        $this->seed();
        $this->seed(DemoCatalogSeeder::class);
        config(['autocare.indexable' => true]);

        $this->get('/')->assertOk()
            ->assertSee('twitter:card', false)
            ->assertSee('og:site_name', false)
            ->assertSee('"SearchAction"', false)
            ->assertSee('"AutoRepair"', false);

        $this->get('/workshop')->assertOk()
            ->assertSee('"FAQPage"', false)
            ->assertSee('rel="preload" as="image"', false);

        $this->get('/workshop/services/detailing')->assertOk()
            ->assertSee('"@type":"Service"', false);

        $this->get('/products/sample-brake-disc-assembly')->assertOk()
            ->assertSee('NewCondition', false)
            ->assertSee('sample-brake-disc-v2.webp', false);

        $this->get('/categories?q=brake')->assertOk()
            ->assertSee('content="noindex,follow"', false);

        $this->get('/sitemap.xml')->assertOk()
            ->assertSee('<lastmod>', false)
            ->assertHeader('Cache-Control', 'max-age=300, public');
    }

    private function part(string $name, string $slug, string $sku, int $brand, int $price, bool $universal = false, bool $published = true): int
    {
        return DB::table('products')->insertGetId([
            'name' => $name, 'slug' => $slug, 'sku' => $sku, 'brand_id' => $brand, 'price_minor' => $price, 'stock' => 8,
            'universal' => $universal, 'published_at' => $published ? now()->subMinute() : null,
        ]);
    }
}
