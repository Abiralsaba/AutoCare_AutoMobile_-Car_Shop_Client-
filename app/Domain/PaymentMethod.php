<?php

namespace App\Domain;

interface PaymentMethod
{
    public function initialize(int $orderId, int $amountMinor): void;
}
