<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Content-Security-Policy', "frame-ancestors 'none'; base-uri 'self'; object-src 'none'");
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        if ($request->isSecure() && app()->isProduction()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000');
        }
        if (! config('autocare.indexable') || $request->is('api/*', 'admin', 'admin/*', 'livewire*', 'account', 'account/*', 'cart', 'checkout', 'checkout/*', 'wishlist', 'track-order', 'login', 'register', 'forgot-password', 'reset-password/*')) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }
        if ($request->is('admin', 'admin/*', 'livewire*', 'account', 'account/*', 'cart', 'checkout', 'checkout/*', 'wishlist', 'track-order', 'login', 'register', 'forgot-password', 'reset-password/*', 'workshop/enquiry-attachment/*', 'api/v1/checkout', 'api/v1/workshop/*')) {
            $response->headers->set('Cache-Control', 'private, no-store');
        }

        return $response;
    }
}
