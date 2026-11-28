<?php

namespace App\Filament\Resources;

use App\Filament\Pages\Lists\ListProductAttributeRecords;
use App\Models\ProductAttribute;

final class ProductAttributeResource extends ManagedResource
{
    protected static ?string $model = ProductAttribute::class;

    protected static string $entity = 'product_attributes';

    public static function getPages(): array
    {
        return ['index' => ListProductAttributeRecords::route('/')];
    }
}
