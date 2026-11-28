<?php

namespace App\Filament\Pages\Lists;

use App\Filament\Pages\ManageRecords;
use App\Filament\Resources\WorkshopProjectResource;

final class ListWorkshopProjectRecords extends ManageRecords
{
    protected static string $resource = WorkshopProjectResource::class;
}
