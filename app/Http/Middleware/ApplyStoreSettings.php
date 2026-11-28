<?php

namespace App\Http\Middleware;

use App\Domain\StoreSettings;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class ApplyStoreSettings
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->is('admin', 'admin/*', 'livewire*', 'up')
            && (! $request->is('api/*') || $request->routeIs('api.bookings', 'api.quotations'))) {
            foreach (StoreSettings::publicValues() as $key => $value) {
                config(['autocare.'.$key => trim($value)]);
            }
        }
        if (! config('autocare.tracking_enabled') || app()->environment('testing')) {
            config(['autocare.analytics' => null, 'autocare.pixel' => null]);
        }

        return $next($request);
    }
}
