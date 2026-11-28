<?php

namespace App\Filament\Resources;

use App\Filament\Pages\Lists\ListProductFitmentRecords;
use App\Models\ProductFitment;

final class ProductFitmentResource extends ManagedResource
{
    protected static ?string $model = ProductFitment::class;

    protected static string $entity = 'product_fitments';

    public static function getPages(): array
    {
        return ['index' => ListProductFitmentRecords::route('/')];
    }
}
