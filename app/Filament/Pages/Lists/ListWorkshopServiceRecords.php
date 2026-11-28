<?php

namespace App\Filament\Pages\Lists;

use App\Filament\Pages\ManageRecords;
use App\Filament\Resources\WorkshopServiceResource;

final class ListWorkshopServiceRecords extends ManageRecords
{
    protected static string $resource = WorkshopServiceResource::class;
}
