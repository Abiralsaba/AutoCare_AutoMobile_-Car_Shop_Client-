<?php

namespace App\Filament\Pages\Lists;

use App\Filament\Pages\ManageRecords;
use App\Filament\Resources\ContactMessageResource;

final class ListContactMessageRecords extends ManageRecords
{
    protected static string $resource = ContactMessageResource::class;
}
