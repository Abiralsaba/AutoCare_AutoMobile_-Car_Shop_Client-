<?php

namespace App\Filament\Resources;

use App\Filament\Pages\Lists\ListBrandRecords;
use App\Models\Brand;

final class BrandResource extends ManagedResource
{
    protected static ?string $model = Brand::class;

    protected static string $entity = 'brands';

    public static function getPages(): array
    {
        return ['index' => ListBrandRecords::route('/')];
    }
}
