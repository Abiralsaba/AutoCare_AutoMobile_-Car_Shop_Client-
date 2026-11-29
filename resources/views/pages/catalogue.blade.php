@extends('layouts.store')
@section('content')
<x-page-heading :title="$title" :description="$description" :parents="$parents"/>
<div class="container inner-section catalogue-layout">
    <aside class="panel catalogue-filters">
        <details open>
            <summary>Filter &amp; sort</summary>
            <form action="{{ $base }}" method="get" data-catalogue-filters>
                <label class="field">Search parts<input type="search" name="q" maxlength="100" value="{{ $filters['q'] ?? '' }}" placeholder="Name, SKU, OEM number"></label>
                @if(empty($fixed['make']))<label class="field">Vehicle make<select name="make"><option value="">Any make</option>@foreach($vehicleChoices['makes'] as $make)<option value="{{ $make->slug }}" @selected(($filters['make'] ?? '') === $make->slug)>{{ $make->name }}</option>@endforeach</select></label>@endif
                @if(isset($filters['make']) && empty($fixed['model']))<label class="field">Vehicle model<select name="model"><option value="">Any model</option>@foreach($vehicleChoices['models'] as $model)<option value="{{ $model->slug }}" @selected(($filters['model'] ?? '') === $model->slug)>{{ $model->name }}</option>@endforeach</select></label>@endif
                @if(isset($filters['model']))
                    <label class="field">Generation<select name="generation"><option value="">Any generation</option>@foreach($vehicleChoices['generations'] as $generation)<option value="{{ $generation->id }}" @selected(($filters['generation'] ?? null) == $generation->id)>{{ $generation->name }} ({{ $generation->year_from }}–{{ $generation->year_to ?? 'present' }})</option>@endforeach</select></label>
                    <label class="field">Vehicle year<input type="number" name="year" min="1886" max="2100" value="{{ $filters['year'] ?? '' }}"></label>
                @endif
                @if(isset($filters['generation']))<label class="field">Engine / variant<select name="variant"><option value="">Any variant</option>@foreach($vehicleChoices['variants'] as $variant)<option value="{{ $variant->id }}" @selected(($filters['variant'] ?? null) == $variant->id)>{{ $variant->name }}</option>@endforeach</select></label>@endif
                @foreach(['brand' => ['Parts brands', $facets['brands']], 'category' => ['Categories', $facets['categories']], 'condition' => ['Condition', \App\Domain\Catalogue::CONDITIONS], 'authenticity' => ['Authenticity', \App\Domain\Catalogue::AUTHENTICITY]] as $field => [$label, $options])
                    @if(!isset($fixed[$field]) && count($options))
                        <fieldset><legend>{{ $label }}</legend>
                            @foreach($options as $value => $option)
                                @php $value = is_object($option) ? $option->slug : $value; @endphp
                                <label class="checkbox"><input type="checkbox" name="{{ $field }}[]" value="{{ $value }}" @checked(in_array($value, $filters[$field] ?? [], true))> {{ is_object($option) ? $option->name.' ('.$option->count.')' : $option }}</label>
                            @endforeach
                        </fieldset>
                    @endif
                @endforeach
                <div class="field-grid">
                    <label class="field">Min ৳<input name="min" type="number" min="0" max="99999999" step=".01" value="{{ $filters['min'] ?? '' }}"></label>
                    <label class="field">Max ৳<input name="max" type="number" min="0" max="99999999" step=".01" value="{{ $filters['max'] ?? '' }}"></label>
                </div>
                <label class="field">Availability<select name="stock"><option value="">Any</option><option value="in" @selected(($filters['stock'] ?? '') === 'in')>In stock</option><option value="out" @selected(($filters['stock'] ?? '') === 'out')>Out of stock</option></select></label>
                <label class="field">Sort by<select name="sort"><option value="">Relevance</option>@foreach($sorts as $value => $label)@if($value !== 'relevance')<option value="{{ $value }}" @selected(($filters['sort'] ?? '') === $value)>{{ $label }}</option>@endif @endforeach</select></label>
                <button class="btn btn-dark">Apply Filters <x-store-icon name="arrow" :size="16"/></button>
            </form>
        </details>
    </aside>
    <div>
        @if($children?->isNotEmpty())
            <nav class="chips" aria-label="Subcategories">
                @foreach($children as $child)<a class="chip" href="{{ route('category', $child->slug) }}">{{ $child->name }}</a>@endforeach
            </nav>
        @endif
        @if($validationErrors)<div class="notice error mb-3" role="alert">{{ implode(' ', $validationErrors) }}</div>@endif
        <div class="result-bar"><span>{{ $products->total() }} {{ Str::plural('part', $products->total()) }}{{ isset($filters['q']) ? ' for “'.$filters['q'].'”' : '' }}</span>@if($selected)<a class="text-link" href="{{ $base }}">Clear Filters</a>@endif</div>
        @if($selected)
            <div class="chips" aria-label="Active filters">
                @foreach($selected as $key => $selection)
                    @foreach((array) $selection as $choice)
                        @php
                            $query = $selected;
                            if (is_array($selection) && count($selection) > 1) {
                                $query[$key] = array_values(array_diff($selection, [$choice]));
                            } else {
                                unset($query[$key]);
                            }
                            $dependent = match ($key) {'make' => ['model', 'generation', 'variant', 'year'], 'model' => ['generation', 'variant', 'year'], 'generation' => ['variant'], default => []};
                            $query = Arr::except($query, $dependent);
                            $label = match($key) {
                                'brand' => $facets['brands']->firstWhere('slug', $choice)?->name ?? $choice,
                                'category' => $facets['categories']->firstWhere('slug', $choice)?->name ?? $choice,
                                'stock' => $choice === 'in' ? 'In stock' : 'Out of stock',
                                'sort' => $sorts[$choice] ?? $choice,
                                default => ucfirst($key).': '.$choice,
                            };
                        @endphp
                        <a class="chip" href="{{ $base.($query ? '?'.http_build_query($query) : '') }}" aria-label="Remove {{ $label }}">{{ $label }} ×</a>
                    @endforeach
                @endforeach
            </div>
        @endif
        @if($products->isEmpty())
            @php $emptyTitle = request()->routeIs('offers') ? 'No offers at the moment' : ($selected ? 'No parts match these filters' : 'Parts are on the way'); @endphp
            <x-empty-state :title="$emptyTitle" description="Share the part number or your vehicle details with Auto Care if you need help with a parts enquiry.">
                <a class="btn btn-primary" href="{{ route('contact') }}">Make a Parts Enquiry <x-store-icon name="arrow" :size="16"/></a>
                @if($selected)<a class="btn btn-border" href="{{ $base }}">Clear Filters</a>@endif
            </x-empty-state>
        @else
            <div class="products-grid">@foreach($products as $product)<x-product-card :product="$product" :index="$loop->index"/>@endforeach</div>
            <div class="pagination">{{ $products->links() }}</div>
        @endif
    </div>
</div>
@endsection
