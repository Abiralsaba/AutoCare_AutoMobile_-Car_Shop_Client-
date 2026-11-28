<?php

namespace App\Filament\Pages\Lists;

use App\Filament\Pages\ManageRecords;
use App\Filament\Resources\ServiceBookingResource;

final class ListServiceBookingRecords extends ManageRecords
{
    protected static string $resource = ServiceBookingResource::class;
}
