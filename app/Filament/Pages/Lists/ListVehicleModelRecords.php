<?php

namespace App\Filament\Pages\Lists;

use App\Filament\Pages\ManageRecords;
use App\Filament\Resources\VehicleModelResource;

final class ListVehicleModelRecords extends ManageRecords
{
    protected static string $resource = VehicleModelResource::class;
}
