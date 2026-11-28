<?php

namespace App\Filament\Pages\Lists;

use App\Filament\Pages\ManageRecords;
use App\Filament\Resources\ProductImageResource;

final class ListProductImageRecords extends ManageRecords
{
    protected static string $resource = ProductImageResource::class;
}
