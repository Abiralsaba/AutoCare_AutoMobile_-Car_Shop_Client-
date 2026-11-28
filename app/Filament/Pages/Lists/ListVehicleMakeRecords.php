<?php

namespace App\Filament\Pages\Lists;

use App\Filament\Pages\ManageRecords;
use App\Filament\Resources\VehicleMakeResource;

final class ListVehicleMakeRecords extends ManageRecords
{
    protected static string $resource = VehicleMakeResource::class;
}
