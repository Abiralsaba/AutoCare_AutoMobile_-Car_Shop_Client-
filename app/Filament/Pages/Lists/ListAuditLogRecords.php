<?php

namespace App\Filament\Pages\Lists;

use App\Filament\Pages\ManageRecords;
use App\Filament\Resources\AuditLogResource;

final class ListAuditLogRecords extends ManageRecords
{
    protected static string $resource = AuditLogResource::class;
}
