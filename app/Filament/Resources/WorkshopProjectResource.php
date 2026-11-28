<?php

namespace App\Filament\Resources;

use App\Filament\Pages\Lists\ListWorkshopProjectRecords;
use App\Models\WorkshopProject;

final class WorkshopProjectResource extends ManagedResource
{
    protected static ?string $model = WorkshopProject::class;

    protected static string $entity = 'workshop_projects';

    public static function getPages(): array
    {
        return ['index' => ListWorkshopProjectRecords::route('/')];
    }
}
