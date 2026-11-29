@extends('layouts.store')
@section('content')
<x-page-heading :title="$title"/>
<div class="container inner-section">
    <form class="panel form-stack max-w-lg" method="post" action="{{ route(match ($type) {'login' => 'login.submit', 'register' => 'register.submit', 'forgot-password' => 'password.email', default => 'password.update'}) }}" data-submit-once>
        @csrf
        @if($type === 'password.reset')<input type="hidden" name="token" value="{{ $token }}">@endif
        @if($type === 'register')<x-input name="name" label="Full name" required maxlength="120" autocomplete="name"/>@endif
        <x-input name="email" label="Email address" type="email" required maxlength="254" autocomplete="email" :value="$type === 'password.reset' ? request('email') : null"/>
        @if($type !== 'forgot-password')
            @php $creating = $type !== 'login'; @endphp
            <x-input name="password" label="Password" type="password" required :minlength="$creating ? 12 : null" maxlength="128" :autocomplete="$creating ? 'new-password' : 'current-password'" :hint="$creating ? 'Use at least 12 characters.' : null"/>
            @if($creating)<x-input name="password_confirmation" label="Confirm password" type="password" required minlength="12" maxlength="128" autocomplete="new-password"/>
            @else<label class="checkbox"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>@endif
        @endif
        <button type="submit" class="btn btn-primary">{{ match($type) {'forgot-password' => 'Request Reset Link', 'password.reset' => 'Reset Password', default => $title} }} <x-store-icon name="arrow" :size="16"/></button>
        <div class="button-row">
            @if($type === 'login')<a class="text-link" href="{{ route('register') }}">Create an Account</a><a class="text-link" href="{{ route('forgot-password') }}">Forgot Password?</a>
            @else<a class="text-link" href="{{ route('login') }}">Back to Sign In</a>@endif
        </div>
    </form>
</div>
@endsection
