<?php

namespace App\Filament\Resources;

use App\Filament\Pages\Lists\ListUserRecords;
use App\Models\User;

final class UserResource extends ManagedResource
{
    protected static ?string $model = User::class;

    protected static string $entity = 'users';

    public static function getPages(): array
    {
        return ['index' => ListUserRecords::route('/')];
    }
}
