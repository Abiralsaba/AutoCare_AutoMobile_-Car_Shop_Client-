<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

final class OperationsOverview extends StatsOverviewWidget
{
    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        $stats = [
            Stat::make('Pending appointments', DB::table('service_bookings')->where('status', 'pending')->count()),
            Stat::make('Pending quotations', DB::table('quotation_requests')->where('status', 'pending')->count()),
        ];
        if (auth()->user()?->role === 'admin') {
            $stats[] = Stat::make('Pending orders', DB::table('orders')->where('status', 'pending')->count());
            $stats[] = Stat::make('Published products', DB::table('products')->whereNotNull('published_at')->where('published_at', '<=', now())->count());
        }

        return $stats;
    }
}
