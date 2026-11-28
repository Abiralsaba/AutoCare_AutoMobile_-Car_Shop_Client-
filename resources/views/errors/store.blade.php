@php
    [$heading, $message] = match($code) {
        403 => ['Access restricted', 'This area is available to authorized users.'],
        404 => ['Page unavailable', 'The page may have moved or the item may be unpublished.'],
        419 => ['Session expired', 'Reload the form and try again.'],
        429 => ['Too many requests', 'Wait a moment and try again.'],
        503 => ['We’ll be right back', 'Auto Care is temporarily unavailable.'],
        default => ['Something went wrong', 'Try again in a moment or call Auto Care for help.'],
    };
@endphp
<!doctype html>
<html lang="en-BD">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow">
<title>{{ $heading }} | Auto Care</title>
<style>
body{margin:0;background:#17171b;color:#f7f7f8;font:16px/1.6 system-ui,sans-serif;min-height:100vh;display:grid;place-items:center}
main{width:min(620px,calc(100% - 44px));padding:32px 0;border-top:3px solid #ea2441}small{color:#ff5069;font-weight:800;letter-spacing:.15em}h1{font-size:clamp(36px,7vw,64px);line-height:1;margin:.3em 0}p{color:#ddd}a{display:inline-block;background:#cf142e;color:#fff;text-decoration:none;padding:9px 15px;border-radius:3px;font-weight:750;margin:5px 7px 0 0}a:focus-visible{outline:2px solid white;outline-offset:3px}
</style>
</head>
<body><main><small>AUTO CARE / {{ $code }}</small><h1>{{ $heading }}</h1><p>{{ $message }}</p><a href="{{ url('/') }}">Auto Care Home</a><a href="tel:{{ config('autocare.phone') }}">Call Auto Care</a></main></body>
</html>
