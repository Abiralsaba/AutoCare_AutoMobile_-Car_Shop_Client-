<?php

namespace App\Filament\Pages\Lists;

use App\Filament\Pages\ManageRecords;
use App\Filament\Resources\SiteSettingResource;

final class ListSiteSettingRecords extends ManageRecords
{
    protected static string $resource = SiteSettingResource::class;
}
