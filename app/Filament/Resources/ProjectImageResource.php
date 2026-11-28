<?php

namespace App\Filament\Resources;

use App\Filament\Pages\Lists\ListProjectImageRecords;
use App\Models\ProjectImage;

final class ProjectImageResource extends ManagedResource
{
    protected static ?string $model = ProjectImage::class;

    protected static string $entity = 'project_images';

    public static function getPages(): array
    {
        return ['index' => ListProjectImageRecords::route('/')];
    }
}
