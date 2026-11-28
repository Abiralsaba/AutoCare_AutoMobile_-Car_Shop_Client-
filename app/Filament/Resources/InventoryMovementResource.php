<?php

namespace App\Filament\Resources;

use App\Filament\Pages\Lists\ListInventoryMovementRecords;
use App\Models\InventoryMovement;

final class InventoryMovementResource extends ManagedResource
{
    protected static ?string $model = InventoryMovement::class;

    protected static string $entity = 'inventory_movements';

    public static function getPages(): array
    {
        return ['index' => ListInventoryMovementRecords::route('/')];
    }
}
