<?php

namespace App\Filament\Resources;

use App\Filament\Pages\Lists\ListProductPartNumberRecords;
use App\Models\ProductPartNumber;

final class ProductPartNumberResource extends ManagedResource
{
    protected static ?string $model = ProductPartNumber::class;

    protected static string $entity = 'product_part_numbers';

    public static function getPages(): array
    {
        return ['index' => ListProductPartNumberRecords::route('/')];
    }
}
