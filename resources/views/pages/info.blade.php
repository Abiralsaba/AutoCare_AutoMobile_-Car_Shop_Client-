@extends('layouts.store')
@section('content')
<x-page-heading :title="$title" :description="$description ?? null" :parents="$parents ?? []"/>
<div class="container inner-section">
    <article class="prose-card">
        <h2>{{ $heading }}</h2>
        <p class="whitespace-pre-line">{{ $body }}</p>
        <a class="btn btn-primary" href="{{ $link }}">{{ $linkLabel }} <x-store-icon name="arrow" :size="17"/></a>
    </article>
</div>
@endsection
