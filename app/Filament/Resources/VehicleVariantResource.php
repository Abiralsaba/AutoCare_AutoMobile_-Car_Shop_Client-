<?php

namespace App\Filament\Resources;

use App\Filament\Pages\Lists\ListVehicleVariantRecords;
use App\Models\VehicleVariant;

final class VehicleVariantResource extends ManagedResource
{
    protected static ?string $model = VehicleVariant::class;

    protected static string $entity = 'vehicle_variants';

    public static function getPages(): array
    {
        return ['index' => ListVehicleVariantRecords::route('/')];
    }
}
