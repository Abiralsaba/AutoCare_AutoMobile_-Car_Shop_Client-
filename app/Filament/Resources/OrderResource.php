<?php

namespace App\Filament\Resources;

use App\Filament\Pages\Lists\ListOrderRecords;
use App\Models\Order;

final class OrderResource extends ManagedResource
{
    protected static ?string $model = Order::class;

    protected static string $entity = 'orders';

    public static function getPages(): array
    {
        return ['index' => ListOrderRecords::route('/')];
    }
}
