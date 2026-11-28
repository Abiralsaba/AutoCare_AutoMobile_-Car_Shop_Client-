<?php

namespace App\Filament\Resources;

use App\Filament\Pages\Lists\ListVehicleGenerationRecords;
use App\Models\VehicleGeneration;

final class VehicleGenerationResource extends ManagedResource
{
    protected static ?string $model = VehicleGeneration::class;

    protected static string $entity = 'vehicle_generations';

    public static function getPages(): array
    {
        return ['index' => ListVehicleGenerationRecords::route('/')];
    }
}
