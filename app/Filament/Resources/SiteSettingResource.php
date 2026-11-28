<?php

namespace App\Filament\Resources;

use App\Filament\Pages\Lists\ListSiteSettingRecords;
use App\Models\SiteSetting;

final class SiteSettingResource extends ManagedResource
{
    protected static ?string $model = SiteSetting::class;

    protected static string $entity = 'site_settings';

    public static function getPages(): array
    {
        return ['index' => ListSiteSettingRecords::route('/')];
    }
}
