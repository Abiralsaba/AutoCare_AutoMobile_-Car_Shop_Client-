<?php

namespace App\Filament\Resources;

use App\Filament\Pages\Lists\ListServiceBookingRecords;
use App\Models\ServiceBooking;

final class ServiceBookingResource extends ManagedResource
{
    protected static ?string $model = ServiceBooking::class;

    protected static string $entity = 'service_bookings';

    public static function getPages(): array
    {
        return ['index' => ListServiceBookingRecords::route('/')];
    }
}
