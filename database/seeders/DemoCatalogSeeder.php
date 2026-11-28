<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

final class DemoCatalogSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            DB::table('products')->where('sku', 'SAMPLE-FLT-001')->delete();
            DB::table('brands')->updateOrInsert(
                ['slug' => 'auto-care-sample'],
                ['name' => 'Auto Care Sample', 'updated_at' => now(), 'created_at' => now()],
            );
            $brandId = DB::table('brands')->where('slug', 'auto-care-sample')->value('id');

            $this->product([
                'name' => 'Brake Disc Assembly — Sample Listing',
                'slug' => 'sample-brake-disc-assembly',
                'sku' => 'SAMPLE-BRK-001',
                'description' => 'A local sample listing used to review the Auto Care catalogue design. Product specification, price, inventory and vehicle fitment must be confirmed before launch.',
                'price_minor' => 420000,
                'stock' => 6,
                'image' => 'products/sample-brake-disc.webp',
                'alt' => 'Performance brake disc assembly',
                'category' => 'brakes',
            ], $brandId);

            $this->product([
                'name' => 'Suspension Strut Set — Sample Listing',
                'slug' => 'sample-suspension-strut-set',
                'sku' => 'SAMPLE-SUS-001',
                'description' => 'A local sample listing used to review the Auto Care catalogue design. Product specification, price, inventory and vehicle fitment must be confirmed before launch.',
                'price_minor' => 680000,
                'stock' => 8,
                'image' => 'products/sample-suspension-strut.webp',
                'alt' => 'Suspension strut set',
                'category' => 'suspension',
            ], $brandId);
        });
    }

    private function product(array $data, int $brandId): void
    {
        DB::table('products')->updateOrInsert(
            ['sku' => $data['sku']],
            [
                'brand_id' => $brandId,
                'name' => $data['name'],
                'slug' => $data['slug'],
                'description' => $data['description'],
                'price_minor' => $data['price_minor'],
                'stock' => $data['stock'],
                'condition' => 'new',
                'authenticity' => 'unverified',
                'universal' => false,
                'is_offer' => false,
                'published_at' => now(),
                'updated_at' => now(),
                'created_at' => now(),
            ],
        );

        $productId = DB::table('products')->where('sku', $data['sku'])->value('id');
        $categoryId = DB::table('categories')->where('slug', $data['category'])->value('id');
        DB::table('product_categories')->insertOrIgnore(['product_id' => $productId, 'category_id' => $categoryId]);
        DB::table('product_images')->updateOrInsert(
            ['product_id' => $productId, 'position' => 0],
            ['path' => $data['image'], 'alt' => $data['alt'], 'updated_at' => now(), 'created_at' => now()],
        );
    }
}
