<?php

namespace Tests\Unit;

use App\Domain\Commerce;
use PHPUnit\Framework\TestCase;

final class MoneyTest extends TestCase
{
    public function test_formats_poisha_without_using_floating_point(): void
    {
        self::assertSame('0.00', Commerce::money(0));
        self::assertSame('0.09', Commerce::money(9));
        self::assertSame('1,250.05', Commerce::money(125005));
        self::assertSame('1250.05', Commerce::money(125005, false));
        self::assertSame('99,999,999.00', Commerce::money(9999999900));
        self::assertSame('-0.50', Commerce::money(-50));
        self::assertSame('-1,250.05', Commerce::money(-125005));
    }
}
