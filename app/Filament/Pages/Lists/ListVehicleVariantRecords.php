<?php

namespace App\Filament\Pages\Lists;

use App\Filament\Pages\ManageRecords;
use App\Filament\Resources\VehicleVariantResource;

final class ListVehicleVariantRecords extends ManageRecords
{
    protected static string $resource = VehicleVariantResource::class;
}
