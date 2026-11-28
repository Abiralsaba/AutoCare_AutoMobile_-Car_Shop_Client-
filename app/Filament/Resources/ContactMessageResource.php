<?php

namespace App\Filament\Resources;

use App\Filament\Pages\Lists\ListContactMessageRecords;
use App\Models\ContactMessage;

final class ContactMessageResource extends ManagedResource
{
    protected static ?string $model = ContactMessage::class;

    protected static string $entity = 'contact_messages';

    public static function getPages(): array
    {
        return ['index' => ListContactMessageRecords::route('/')];
    }
}
