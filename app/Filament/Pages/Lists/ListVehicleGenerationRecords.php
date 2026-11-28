<?php

namespace App\Filament\Pages\Lists;

use App\Filament\Pages\ManageRecords;
use App\Filament\Resources\VehicleGenerationResource;

final class ListVehicleGenerationRecords extends ManageRecords
{
    protected static string $resource = VehicleGenerationResource::class;
}
