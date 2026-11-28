<?php

namespace App\Filament\Pages\Lists;

use App\Filament\Pages\ManageRecords;
use App\Filament\Resources\UserResource;

final class ListUserRecords extends ManageRecords
{
    protected static string $resource = UserResource::class;
}
