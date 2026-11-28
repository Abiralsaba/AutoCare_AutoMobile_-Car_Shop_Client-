<?php

namespace App\Filament\Resources;

use App\Filament\Pages\Lists\ListPaymentRecords;
use App\Models\Payment;

final class PaymentResource extends ManagedResource
{
    protected static ?string $model = Payment::class;

    protected static string $entity = 'payments';

    public static function getPages(): array
    {
        return ['index' => ListPaymentRecords::route('/')];
    }
}
