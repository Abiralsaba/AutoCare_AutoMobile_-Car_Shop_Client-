@extends('layouts.store')

@section('content')
<x-page-heading :title="$title" :description="$description"/>
<div class="container inner-section">
    <div class="prose-card">
        <p>Storefront images are used as category illustrations. Cropping, color adjustment and WebP compression were applied for this site.</p>
        <dl class="data-list">
            @foreach($photos as $photo)
                <div>
                    <dt><a class="text-link" href="{{ $photo['source'] }}">{{ $photo['title'] }}</a><br>{{ $photo['credit'] }}</dt>
                    <dd><a class="text-link" href="{{ $photo['license_url'] }}">{{ $photo['license'] }}</a></dd>
                </div>
            @endforeach
        </dl>
    </div>
</div>
@endsection
