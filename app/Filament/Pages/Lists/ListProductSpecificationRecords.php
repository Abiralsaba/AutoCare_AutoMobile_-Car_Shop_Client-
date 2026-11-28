<?php

namespace App\Filament\Pages\Lists;

use App\Filament\Pages\ManageRecords;
use App\Filament\Resources\ProductSpecificationResource;

final class ListProductSpecificationRecords extends ManageRecords
{
    protected static string $resource = ProductSpecificationResource::class;
}
