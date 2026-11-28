<?php

namespace App\Filament\Pages\Lists;

use App\Filament\Pages\ManageRecords;
use App\Filament\Resources\ProductAttributeResource;

final class ListProductAttributeRecords extends ManageRecords
{
    protected static string $resource = ProductAttributeResource::class;
}
