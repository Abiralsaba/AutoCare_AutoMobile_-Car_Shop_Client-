@extends('layouts.store')
@section('content')
<x-page-heading :title="$title" :description="$description" :parents="$parents ?? []"/>
<div class="container inner-section">
    @isset($search)
        <form method="get" class="form-stack mb-5 max-w-md">
            <label class="field">Find {{ request()->routeIs('categories') ? 'a category' : (request()->routeIs('cars') ? 'a vehicle make' : 'a parts brand') }}<input name="q" maxlength="100" type="search" value="{{ $search }}"></label>
            <div class="button-row"><button class="btn btn-dark">Search <x-store-icon name="search" :size="16"/></button>@if($search !== '')<a class="text-link" href="{{ url()->current() }}">Clear Search</a>@endif</div>
        </form>
    @endisset
    @if($links->isEmpty())
        <x-empty-state title="{{ !empty($search) ? 'No matching entries' : 'More information is on the way' }}" description="{{ !empty($search) ? 'Try another name or return to the full list.' : 'Contact us if you need help finding a specific part or verifying fitment.' }}"><a class="btn btn-primary" href="{{ route('contact') }}">Make an Enquiry</a><a class="btn btn-border" href="{{ route('shop') }}">Browse All Parts</a></x-empty-state>
    @else
        <div class="{{ request()->routeIs('categories') ? 'part-category-grid' : 'category-grid expanded' }}">
            @foreach($links as $link)
                @if(request()->routeIs('categories'))
                    <x-category-photo :name="$link['name']" :slug="$link['slug']" :url="$link['url']" :icon="$link['icon']"/>
                @else
                <a class="category-card" href="{{ $link['url'] }}"><span class="category-icon"><x-store-icon :name="$link['icon']" :size="28"/></span><strong>{{ $link['name'] }}</strong><x-store-icon name="up-right" :size="15" class="category-arrow"/></a>
                @endif
            @endforeach
        </div>
        @isset($items)<div class="pagination">{{ $items->links() }}</div>@endisset
    @endif
    @isset($browseLink)<a class="btn btn-primary mt-5" href="{{ $browseLink }}">View All Compatible Parts <x-store-icon name="arrow" :size="16"/></a>@endisset
</div>
@endsection
