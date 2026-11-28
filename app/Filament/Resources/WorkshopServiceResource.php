<?php

namespace App\Filament\Resources;

use App\Filament\Pages\Lists\ListWorkshopServiceRecords;
use App\Models\WorkshopService;

final class WorkshopServiceResource extends ManagedResource
{
    protected static ?string $model = WorkshopService::class;

    protected static string $entity = 'workshop_services';

    public static function getPages(): array
    {
        return ['index' => ListWorkshopServiceRecords::route('/')];
    }
}
