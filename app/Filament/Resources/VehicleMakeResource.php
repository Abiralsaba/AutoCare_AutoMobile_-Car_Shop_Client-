<?php

namespace App\Filament\Resources;

use App\Filament\Pages\Lists\ListVehicleMakeRecords;
use App\Models\VehicleMake;

final class VehicleMakeResource extends ManagedResource
{
    protected static ?string $model = VehicleMake::class;

    protected static string $entity = 'vehicle_makes';

    public static function getPages(): array
    {
        return ['index' => ListVehicleMakeRecords::route('/')];
    }
}
