<?php

namespace App\Filament\Pages;

use Filament\Resources\Pages\ListRecords;

abstract class ManageRecords extends ListRecords
{
    protected function getHeaderActions(): array
    {
        return static::getResource()::canCreate() ? [static::getResource()::createAction()] : [];
    }
}
