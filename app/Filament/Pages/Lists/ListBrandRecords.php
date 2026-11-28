<?php

namespace App\Filament\Pages\Lists;

use App\Filament\Pages\ManageRecords;
use App\Filament\Resources\BrandResource;

final class ListBrandRecords extends ManageRecords
{
    protected static string $resource = BrandResource::class;
}
