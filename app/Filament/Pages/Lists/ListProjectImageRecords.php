<?php

namespace App\Filament\Pages\Lists;

use App\Filament\Pages\ManageRecords;
use App\Filament\Resources\ProjectImageResource;

final class ListProjectImageRecords extends ManageRecords
{
    protected static string $resource = ProjectImageResource::class;
}
