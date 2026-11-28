<?php

namespace App\Filament\Resources;

use App\Filament\Pages\Lists\ListQuotationRequestRecords;
use App\Models\QuotationRequest;

final class QuotationRequestResource extends ManagedResource
{
    protected static ?string $model = QuotationRequest::class;

    protected static string $entity = 'quotation_requests';

    public static function getPages(): array
    {
        return ['index' => ListQuotationRequestRecords::route('/')];
    }
}
