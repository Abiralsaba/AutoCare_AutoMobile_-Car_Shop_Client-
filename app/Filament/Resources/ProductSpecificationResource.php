<?php

namespace App\Filament\Resources;

use App\Filament\Pages\Lists\ListProductSpecificationRecords;
use App\Models\ProductSpecification;

final class ProductSpecificationResource extends ManagedResource
{
    protected static ?string $model = ProductSpecification::class;

    protected static string $entity = 'product_attribute_values';

    public static function getPages(): array
    {
        return ['index' => ListProductSpecificationRecords::route('/')];
    }
}
