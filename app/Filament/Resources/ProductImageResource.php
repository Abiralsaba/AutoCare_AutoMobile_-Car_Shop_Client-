<?php

namespace App\Filament\Resources;

use App\Filament\Pages\Lists\ListProductImageRecords;
use App\Models\ProductImage;

final class ProductImageResource extends ManagedResource
{
    protected static ?string $model = ProductImage::class;

    protected static string $entity = 'product_images';

    public static function getPages(): array
    {
        return ['index' => ListProductImageRecords::route('/')];
    }
}
