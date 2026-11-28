<?php

namespace App\Filament\Pages\Lists;

use App\Filament\Pages\ManageRecords;
use App\Filament\Resources\CategoryResource;

final class ListCategoryRecords extends ManageRecords
{
    protected static string $resource = CategoryResource::class;
}
