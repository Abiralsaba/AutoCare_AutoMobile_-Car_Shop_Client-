@extends('layouts.store')
@section('content')
<x-page-heading :title="$title" :description="$description"/>
<div class="container inner-section columns">
    <form class="panel form-stack" action="{{ route('contact.submit') }}" method="post" data-submit-once>
        @csrf
        <h2>Send an enquiry</h2>
        <div class="field-grid">
            <x-input name="name" label="Name" required maxlength="120" autocomplete="name"/>
            <x-input name="phone" label="Mobile number" type="tel" required maxlength="30" autocomplete="tel"/>
        </div>
        <x-input name="email" label="Email (optional)" type="email" maxlength="254" autocomplete="email"/>
        <x-input name="message" label="How can we help?" type="textarea" required minlength="5" maxlength="3000"/>
        <button type="submit" class="btn btn-primary">Send Enquiry <x-store-icon name="arrow" :size="17"/></button>
    </form>
    <x-contact-card/>
</div>
@endsection
