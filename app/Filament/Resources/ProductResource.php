<?php

namespace App\Filament\Resources;

use App\Filament\Pages\Lists\ListProductRecords;
use App\Models\Product;

final class ProductResource extends ManagedResource
{
    protected static ?string $model = Product::class;

    protected static string $entity = 'products';

    public static function getPages(): array
    {
        return ['index' => ListProductRecords::route('/')];
    }
}
