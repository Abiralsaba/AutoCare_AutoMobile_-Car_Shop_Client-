<?php

namespace App\Filament\Pages\Lists;

use App\Filament\Pages\ManageRecords;
use App\Filament\Resources\InventoryMovementResource;

final class ListInventoryMovementRecords extends ManageRecords
{
    protected static string $resource = InventoryMovementResource::class;
}
