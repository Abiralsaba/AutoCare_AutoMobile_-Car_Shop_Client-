<?php

namespace App\Filament\Pages\Lists;

use App\Filament\Pages\ManageRecords;
use App\Filament\Resources\ProductPartNumberResource;

final class ListProductPartNumberRecords extends ManageRecords
{
    protected static string $resource = ProductPartNumberResource::class;
}
