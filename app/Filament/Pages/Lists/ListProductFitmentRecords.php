<?php

namespace App\Filament\Pages\Lists;

use App\Filament\Pages\ManageRecords;
use App\Filament\Resources\ProductFitmentResource;

final class ListProductFitmentRecords extends ManageRecords
{
    protected static string $resource = ProductFitmentResource::class;
}
