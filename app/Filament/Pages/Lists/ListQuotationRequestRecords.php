<?php

namespace App\Filament\Pages\Lists;

use App\Filament\Pages\ManageRecords;
use App\Filament\Resources\QuotationRequestResource;

final class ListQuotationRequestRecords extends ManageRecords
{
    protected static string $resource = QuotationRequestResource::class;
}
