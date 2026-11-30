<?php

namespace App\Domain;

use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

final class Catalogue
{
    public const CONDITIONS = ['new' => 'New', 'used' => 'Used', 'refurbished' => 'Refurbished'];

    public const AUTHENTICITY = ['unverified' => 'Unverified', 'genuine' => 'Genuine', 'aftermarket' => 'Aftermarket'];

    public const SORTS = ['relevance' => 'Relevance', 'newest' => 'Newest', 'price_asc' => 'Price low to high', 'price_desc' => 'Price high to low', 'name' => 'Product name'];

    public function filters(Request $request, array $fixed = []): array
    {
        $input = array_replace($request->query(), $fixed);
        foreach (['brand', 'category', 'condition', 'authenticity'] as $field) {
            if (isset($input[$field])) {
                $input[$field] = array_values(array_filter(
                    is_string($input[$field]) ? explode(',', $input[$field]) : (array) $input[$field],
                    fn ($value) => $value !== '',
                ));
            }
        }

        $filters = Validator::make($input, [
            'q' => ['nullable', 'string', 'max:100'],
            'make' => ['nullable', 'string', 'max:120', 'exists:vehicle_makes,slug'],
            'model' => ['nullable', 'required_with:generation,variant,year', 'string', 'max:120'],
            'generation' => ['nullable', 'required_with:variant', 'integer', 'exists:vehicle_generations,id'],
            'variant' => ['nullable', 'integer', 'exists:vehicle_variants,id'],
            'year' => ['nullable', 'integer', 'between:1886,2100'],
            'brand' => ['array', 'max:15'],
            'brand.*' => ['string', 'max:120', 'exists:brands,slug'],
            'category' => ['array', 'max:15'],
            'category.*' => ['string', 'max:120', 'exists:categories,slug'],
            'condition' => ['array', 'max:3'],
            'condition.*' => [Rule::in(array_keys(self::CONDITIONS))],
            'authenticity' => ['array', 'max:3'],
            'authenticity.*' => [Rule::in(array_keys(self::AUTHENTICITY))],
            'min' => ['nullable', 'numeric', 'decimal:0,2', 'between:0,99999999'],
            'max' => ['nullable', 'numeric', 'decimal:0,2', 'between:0,99999999'],
            'stock' => ['nullable', Rule::in(['in', 'out'])],
            'sort' => ['nullable', Rule::in(array_keys(($input['sort'] ?? null) === 'best_selling' ? $this->sorts() : self::SORTS))],
            'page' => ['nullable', 'integer', 'between:1,10000'],
        ])->validate();

        if (isset($filters['min'], $filters['max']) && (float) $filters['max'] < (float) $filters['min']) {
            throw ValidationException::withMessages(['max' => 'Maximum price must be at least the minimum price.']);
        }

        if (! empty($filters['model'])) {
            $model = DB::table('vehicle_models as m')
                ->join('vehicle_makes as k', 'k.id', '=', 'm.vehicle_make_id')
                ->where('m.slug', $filters['model'])->where('k.slug', $filters['make'] ?? '')
                ->value('m.id');

            if (! $model) {
                throw ValidationException::withMessages(['model' => 'Choose a model from the selected make.']);
            }

            if (! empty($filters['generation']) && ! DB::table('vehicle_generations')
                ->where('id', $filters['generation'])->where('vehicle_model_id', $model)
                ->when(isset($filters['year']), fn (Builder $query) => $query
                    ->where('year_from', '<=', $filters['year'])
                    ->where(fn (Builder $end) => $end->whereNull('year_to')->orWhere('year_to', '>=', $filters['year'])))
                ->exists()) {
                throw ValidationException::withMessages(['generation' => 'Choose a generation for the selected model and year.']);
            }

            if (! empty($filters['variant']) && ! DB::table('vehicle_variants')->where('id', $filters['variant'])
                ->where('vehicle_generation_id', $filters['generation'] ?? 0)->exists()) {
                throw ValidationException::withMessages(['variant' => 'Choose a variant for the selected generation.']);
            }
        }

        return array_filter($filters + array_intersect_key($fixed, ['offer' => true]), fn ($value) => $value !== null && $value !== '' && $value !== []);
    }

    public function sorts(): array
    {
        $hasSales = DB::table('orders')->where('status', 'delivered')->exists();

        return self::SORTS + ($hasSales ? ['best_selling' => 'Best-selling'] : []);
    }

    public function published(): Builder
    {
        return DB::table('products as p')->whereNotNull('p.published_at')->where('p.published_at', '<=', now());
    }

    public function query(array $filters): Builder
    {
        $query = $this->published()->leftJoin('brands as b', 'b.id', '=', 'p.brand_id');

        if (isset($filters['q'])) {
            foreach (array_slice(preg_split('/\s+/', $filters['q'], -1, PREG_SPLIT_NO_EMPTY) ?: [], 0, 8) as $term) {
                $pattern = $this->pattern($term);
                $normalized = $this->normalizeNumber($term);
                $query->where(fn (Builder $match) => $match->whereRaw("p.name LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("p.sku LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("b.name LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("p.description LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereExists(fn (Builder $numbers) => $numbers->selectRaw('1')->from('product_part_numbers as pn')
                        ->whereColumn('pn.product_id', 'p.id')->where(fn (Builder $match) => $match
                        ->whereRaw("pn.number LIKE ? ESCAPE '!'", [$pattern])
                        ->when($normalized !== '', fn (Builder $exact) => $exact->orWhere('pn.normalized_number', $normalized))))
                    ->orWhereExists(fn (Builder $cats) => $cats->selectRaw('1')->from('product_categories as pc')
                        ->join('categories as c', 'c.id', '=', 'pc.category_id')->whereColumn('pc.product_id', 'p.id')
                        ->whereRaw("c.name LIKE ? ESCAPE '!'", [$pattern])));
            }
        }

        if (isset($filters['brand'])) {
            $query->whereIn('b.slug', $filters['brand']);
        }
        if (isset($filters['category'])) {
            $query->whereExists(fn (Builder $categories) => $categories->selectRaw('1')->from('product_categories as pc')
                ->whereColumn('pc.product_id', 'p.id')->whereIn('pc.category_id', $this->categoryIds($filters['category'])));
        }
        foreach (['condition', 'authenticity'] as $field) {
            if (isset($filters[$field])) {
                $query->whereIn('p.'.$field, $filters[$field]);
            }
        }
        foreach (['min' => '>=', 'max' => '<='] as $field => $operator) {
            if (isset($filters[$field])) {
                $query->where('p.price_minor', $operator, $this->toMinor($filters[$field]));
            }
        }
        if (isset($filters['stock'])) {
            $query->where('p.stock', $filters['stock'] === 'in' ? '>' : '=', 0);
        }
        if (isset($filters['offer'])) {
            $query->where('p.is_offer', true);
        }
        if (isset($filters['make'])) {
            $query->where(fn (Builder $parts) => $parts->whereExists(fn (Builder $fitment) => $this->fitmentQuery($fitment, $filters, 'compatible'))
                ->orWhere(fn (Builder $universal) => $universal->where('p.universal', true)
                    ->whereNotExists(fn (Builder $fitment) => $this->fitmentQuery($fitment, $filters, 'incompatible'))));
        }

        return $query;
    }

    public function listings(array $filters): Builder
    {
        $query = $this->query($filters)->select([
            'p.id', 'p.name', 'p.slug', 'p.sku', 'p.price_minor', 'p.stock', 'p.condition', 'p.authenticity',
            'p.published_at', 'b.name as brand',
        ])->selectSub(DB::table('product_images as pi')->select('pi.path')->whereColumn('pi.product_id', 'p.id')
            ->orderBy('pi.position')->orderBy('pi.id')->limit(1), 'cover');

        $sort = $filters['sort'] ?? 'relevance';
        if ($sort === 'relevance' && isset($filters['q'])) {
            $query->orderByRaw("CASE WHEN LOWER(p.sku) = ? THEN 0 WHEN EXISTS (SELECT 1 FROM product_part_numbers ranked WHERE ranked.product_id = p.id AND ranked.normalized_number = ?) THEN 1 WHEN LOWER(p.name) = ? THEN 2 WHEN LOWER(p.name) LIKE ? ESCAPE '!' THEN 3 ELSE 4 END", [
                Str::lower($filters['q']), $this->normalizeNumber($filters['q']), Str::lower($filters['q']), $this->pattern(Str::lower($filters['q']), false),
            ]);
        }

        match ($sort) {
            'price_asc' => $query->orderBy('p.price_minor'),
            'price_desc' => $query->orderByDesc('p.price_minor'),
            'name' => $query->orderBy('p.name'),
            'best_selling' => $query->selectSub(DB::table('order_items as i')->join('orders as o', 'o.id', '=', 'i.order_id')
                ->whereColumn('i.product_id', 'p.id')->where('o.status', 'delivered')->selectRaw('COALESCE(SUM(i.quantity), 0)'), 'sold_units')
                ->orderByDesc('sold_units'),
            default => $query->orderByDesc('p.published_at'),
        };

        return $query->orderBy('p.id');
    }

    public function facets(array $filters): array
    {
        $brands = DB::table('brands')->orderBy('name')->get(['id', 'slug', 'name']);
        $categories = DB::table('categories')->orderBy('name')->get(['id', 'parent_id', 'slug', 'name']);
        $brandCounts = $this->query(collect($filters)->except('brand')->all())->whereNotNull('p.brand_id')
            ->selectRaw('p.brand_id, COUNT(*) AS total')->groupBy('p.brand_id')->pluck('total', 'p.brand_id');
        $categoryProducts = $this->query(collect($filters)->except('category')->all())->select('p.id');
        $brands->each(fn ($brand) => $brand->count = (int) ($brandCounts[$brand->id] ?? 0));

        $parentMap = $categories->pluck('parent_id', 'id')->all();
        $hasParents = $categories->contains(fn ($category) => $category->parent_id !== null);
        if (! $hasParents) {
            $categoryCounts = DB::table('product_categories as pivot')->joinSub($categoryProducts, 'matches', 'matches.id', '=', 'pivot.product_id')
                ->selectRaw('pivot.category_id, COUNT(DISTINCT pivot.product_id) AS total')->groupBy('pivot.category_id')->pluck('total', 'pivot.category_id');
            $categories->each(fn ($category) => $category->count = (int) ($categoryCounts[$category->id] ?? 0));
        } else {
            $pairs = DB::table('product_categories as pivot')->joinSub($categoryProducts, 'matches', 'matches.id', '=', 'pivot.product_id')
                ->get(['pivot.product_id', 'pivot.category_id']);
            $members = [];
            foreach ($pairs as $pair) {
                $current = (int) $pair->category_id;
                $seen = [];
                while ($current && ! isset($seen[$current])) {
                    $seen[$current] = true;
                    $members[$current][(int) $pair->product_id] = true;
                    $current = (int) ($parentMap[$current] ?? 0);
                }
            }
            $categories->each(fn ($category) => $category->count = isset($members[$category->id]) ? count($members[$category->id]) : 0);
        }

        return ['brands' => $brands, 'categories' => $categories];
    }

    public function fitmentStatus(object $product, ?int $variant): string
    {
        if ($variant) {
            $status = DB::table('product_fitments')->where('product_id', $product->id)
                ->where('vehicle_variant_id', $variant)->value('status');

            if ($status) {
                return $status;
            }
        }

        return $product->universal ? 'universal' : 'unknown';
    }

    public function pattern(string $value, bool $contains = true): string
    {
        return ($contains ? '%' : '').strtr($value, ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
    }

    private function normalizeNumber(string $number): string
    {
        return Str::upper(str_replace([' ', '-', '/', '.'], '', $number));
    }

    private function categoryIds(array $slugs, $categories = null): array
    {
        $categories ??= DB::table('categories')->get(['id', 'parent_id', 'slug']);
        $ids = $categories->whereIn('slug', $slugs)->pluck('id')->all();
        $byParent = $categories->groupBy('parent_id');
        $seen = array_fill_keys($ids, true);

        for ($index = 0; $index < count($ids); $index++) {
            foreach ($byParent->get($ids[$index], []) as $child) {
                if (! isset($seen[$child->id])) {
                    $seen[$child->id] = true;
                    $ids[] = $child->id;
                }
            }
        }

        return $ids;
    }

    private function fitmentQuery(Builder $query, array $filters, string $status): Builder
    {
        return $query->selectRaw('1')->from('product_fitments as f')
            ->join('vehicle_variants as v', 'v.id', '=', 'f.vehicle_variant_id')
            ->join('vehicle_generations as g', 'g.id', '=', 'v.vehicle_generation_id')
            ->join('vehicle_models as m', 'm.id', '=', 'g.vehicle_model_id')
            ->join('vehicle_makes as k', 'k.id', '=', 'm.vehicle_make_id')
            ->whereColumn('f.product_id', 'p.id')->where('f.status', $status)->where('k.slug', $filters['make'])
            ->when(isset($filters['model']), fn (Builder $q) => $q->where('m.slug', $filters['model']))
            ->when(isset($filters['generation']), fn (Builder $q) => $q->where('g.id', $filters['generation']))
            ->when(isset($filters['variant']), fn (Builder $q) => $q->where('v.id', $filters['variant']))
            ->when(isset($filters['year']), fn (Builder $q) => $q->where('g.year_from', '<=', $filters['year'])
                ->where(fn (Builder $end) => $end->whereNull('g.year_to')->orWhere('g.year_to', '>=', $filters['year'])));
    }

    private function toMinor(string|int|float $amount): int
    {
        [$units, $fraction] = array_pad(explode('.', (string) $amount, 2), 2, '');

        return (int) $units * 100 + (int) str_pad($fraction, 2, '0');
    }
}
