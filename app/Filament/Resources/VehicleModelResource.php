<?php

namespace App\Filament\Resources;

use App\Filament\Pages\Lists\ListVehicleModelRecords;
use App\Models\VehicleModel;

final class VehicleModelResource extends ManagedResource
{
    protected static ?string $model = VehicleModel::class;

    protected static string $entity = 'vehicle_models';

    public static function getPages(): array
    {
        return ['index' => ListVehicleModelRecords::route('/')];
    }
}
