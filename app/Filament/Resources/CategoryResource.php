<?php

namespace App\Filament\Resources;

use App\Filament\Pages\Lists\ListCategoryRecords;
use App\Models\Category;

final class CategoryResource extends ManagedResource
{
    protected static ?string $model = Category::class;

    protected static string $entity = 'categories';

    public static function getPages(): array
    {
        return ['index' => ListCategoryRecords::route('/')];
    }
}
