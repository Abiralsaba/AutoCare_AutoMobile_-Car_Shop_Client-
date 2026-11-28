<?php

namespace App\Filament\Pages\Lists;

use App\Filament\Pages\ManageRecords;
use App\Filament\Resources\PaymentResource;

final class ListPaymentRecords extends ManageRecords
{
    protected static string $resource = PaymentResource::class;
}
