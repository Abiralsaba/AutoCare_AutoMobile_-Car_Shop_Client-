<?php

namespace App\Filament\Resources;

use App\Filament\Pages\Lists\ListAuditLogRecords;
use App\Models\AuditLog;

final class AuditLogResource extends ManagedResource
{
    protected static ?string $model = AuditLog::class;

    protected static string $entity = 'audit_logs';

    public static function getPages(): array
    {
        return ['index' => ListAuditLogRecords::route('/')];
    }
}
