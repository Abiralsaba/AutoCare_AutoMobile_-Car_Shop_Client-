<?php

namespace App\Filament\Pages\Lists;

use App\Filament\Pages\ManageRecords;
use App\Filament\Resources\ProductResource;

final class ListProductRecords extends ManageRecords
{
    protected static string $resource = ProductResource::class;
}
