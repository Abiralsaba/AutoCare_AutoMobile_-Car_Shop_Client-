<?php

namespace App\Filament\Pages\Lists;

use App\Filament\Pages\ManageRecords;
use App\Filament\Resources\OrderResource;

final class ListOrderRecords extends ManageRecords
{
    protected static string $resource = OrderResource::class;
}
