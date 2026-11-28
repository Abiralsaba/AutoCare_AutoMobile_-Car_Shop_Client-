@extends('layouts.store')
@section('content')
<x-page-heading :title="$title" :description="$description" :parents="['Workshop' => route('workshop')]"/>
<div class="container inner-section"><x-service-grid :services="$services"/></div>
@endsection
