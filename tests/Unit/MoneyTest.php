<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Support\Money;
use PHPUnit\Framework\TestCase;

final class MoneyTest extends TestCase
{
    public function test_commissions_keep_the_currencies_precision_and_integer_value(): void
    {
        self::assertSame('CAD 1.00', Money::format(100, 'CAD'));
        self::assertSame('JPY 412', Money::format(412, 'JPY'));
        self::assertSame('KWD -0.412', Money::format(-412, 'KWD'));
        self::assertSame('CAD 90,071,992,547,409.93', Money::format('9007199254740993', 'CAD'));
        self::assertSame('ISK 123', Money::format(12300, 'ISK'));
        self::assertSame('UGX -123', Money::format('-12300', 'ugx'));
        self::assertSame('UGX 0', Money::format(0, 'UGX'));
        self::assertSame('MGA 123', Money::format(123, 'MGA'));
        self::assertSame('CLF 0.0001', Money::format(1, 'CLF'));
        self::assertSame('Unavailable', Money::format(12301, 'ISK'));
        self::assertSame('Unavailable', Money::format(123, 'XXX'));
        self::assertSame('Unavailable', Money::format(123, 'ZZZ'));
        self::assertSame('Unavailable', Money::format(null, 'CAD'));
    }
}
