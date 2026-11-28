@extends('layouts.store')
@section('content')
<x-page-heading :title="$title" :description="$description" :parents="$parents"/>
<div class="container inner-section columns">
    <form class="panel form-stack" method="post" action="{{ route($booking ? 'booking.submit' : 'quote.submit') }}" @if(!$booking) enctype="multipart/form-data" @endif data-submit-once>
        @csrf
        <input type="hidden" name="form_key" value="{{ old('form_key', $formKey) }}">
        <h2>{{ $booking ? 'Appointment details' : 'Quotation details' }}</h2>
        <div class="field-grid">
            <x-input name="name" label="Full name" required maxlength="120" autocomplete="name" :value="auth()->user()?->name"/>
            <x-input name="phone" label="Mobile number" type="tel" required maxlength="30" autocomplete="tel" :value="auth()->user()?->phone"/>
        </div>
        <x-input name="email" label="Email (optional)" type="email" maxlength="254" autocomplete="email" :value="auth()->user()?->email"/>
        <div class="field-grid">
            <x-input name="vehicle" label="Vehicle make and model" required maxlength="120" placeholder="e.g. Toyota Corolla"/>
            <x-input name="vehicle_year" label="Vehicle year (optional)" type="number" min="1886" :max="now()->year + 1"/>
        </div>
        @if($booking)
            <label class="field"><span>Requested service</span>
                <select name="workshop_service_id" required @if($errors->has('workshop_service_id')) aria-invalid="true" aria-describedby="service-error" @endif>
                    <option value="">Select a service</option>
                    @foreach($services as $service)<option value="{{ $service->id }}" @selected(old('workshop_service_id', $selected === $service->slug ? $service->id : null) == $service->id)>{{ $service->name }}</option>@endforeach
                </select>
                @error('workshop_service_id')<small id="service-error" class="field-error">{{ $message }}</small>@enderror
            </label>
            <div class="field-grid">
                <x-input name="preferred_date" label="Preferred date" type="date" required :min="now()->toDateString()" :max="now()->addYear()->toDateString()"/>
                <x-input name="preferred_time" label="Preferred time (optional)" type="time"/>
            </div>
            <x-input name="notes" label="Additional notes (optional)" type="textarea" maxlength="3000"/>
        @else
            <x-input name="notes" label="Tell us about the work" type="textarea" required maxlength="3000"/>
            <x-input name="photos[]" label="Photos (optional)" type="file" accept="image/jpeg,image/png,image/webp" multiple hint="Up to three JPEG, PNG or WebP images, 4 MB each."/>
            @foreach($errors->get('photos') as $message)<p class="form-error">{{ $message }}</p>@endforeach
            @foreach($errors->get('photos.*') as $messages)@foreach($messages as $message)<p class="form-error">{{ $message }}</p>@endforeach @endforeach
        @endif
        <label class="checkbox"><input type="checkbox" name="consent" value="1" @checked(old('consent'))> I agree to be contacted about this request.</label>
        <button class="btn btn-primary" type="submit">{{ $booking ? 'Request Appointment' : 'Send Quote Request' }} <x-store-icon name="arrow" :size="17"/></button>
    </form>
    <div class="stack"><x-contact-card/>
        @if($booking)<aside class="panel"><h2>Planning a project?</h2><p>Use the quotation form to share the scope and optional photos.</p><a class="text-link" href="{{ route('quote') }}">Request a Quote <x-store-icon name="arrow" :size="15"/></a></aside>@endif
    </div>
</div>
@endsection
