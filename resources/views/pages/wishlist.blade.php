@extends('layouts.store')
@section('content')
<x-page-heading :title="$title"/>
<div class="container inner-section">
    @if(!$items || $items->isEmpty())
        <x-empty-state title="{{ auth()->check() ? 'No saved parts yet' : 'Save your favourite parts' }}" icon="heart" description="{{ auth()->check() ? 'Use the wishlist button on a product to keep it here.' : 'Sign in to keep a list of the parts you want to come back to.' }}"><a class="btn btn-primary" href="{{ route(auth()->check() ? 'shop' : 'login') }}">{{ auth()->check() ? 'Shop Parts' : 'Sign In' }}</a></x-empty-state>
    @else
        <div class="products-grid">
            @foreach($items as $item)<article><x-product-card :product="$item"/><form class="mt-2" method="post" action="{{ route('wishlist.remove', $item->id) }}">@csrf @method('DELETE')<button class="danger-link">Remove {{ $item->name }}</button></form></article>@endforeach
        </div>
        <div class="pagination">{{ $items->links() }}</div>
    @endif
</div>
@endsection
