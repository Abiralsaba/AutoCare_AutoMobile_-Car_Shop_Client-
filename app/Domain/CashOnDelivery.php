<?php

namespace App\Domain;

use Illuminate\Support\Facades\DB;

final class CashOnDelivery implements PaymentMethod
{
    public function initialize(int $orderId, int $amountMinor): void
    {
        DB::table('payments')->insert([
            'order_id' => $orderId, 'method' => 'cash_on_delivery', 'status' => 'pending',
            'amount_minor' => $amountMinor, 'created_at' => now(), 'updated_at' => now(),
        ]);
    }
}
