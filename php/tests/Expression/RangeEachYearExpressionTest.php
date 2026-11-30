<?php

declare(strict_types=1);

namespace RecurringEvents\Tests\Expression;

use DateTimeImmutable;
use DateTimeZone;
use RecurringEvents\Expression\RangeEachYearExpression;
use PHPUnit\Framework\TestCase;

final class RangeEachYearExpressionTest extends TestCase
{
    public function testAprilToOctoberInclusive(): void
    {
        $expr = new RangeEachYearExpression(4, 10);
        $tz = new DateTimeZone('UTC');

        self::assertTrue($expr->includes(new DateTimeImmutable('2026-04-01', $tz)));
        self::assertTrue($expr->includes(new DateTimeImmutable('2026-10-31', $tz)));
        self::assertFalse($expr->includes(new DateTimeImmutable('2026-03-31', $tz)));
        self::assertFalse($expr->includes(new DateTimeImmutable('2026-11-01', $tz)));
    }

    public function testWrapAcrossYear(): void
    {
        $expr = new RangeEachYearExpression(11, 2);
        $tz = new DateTimeZone('UTC');

        self::assertTrue($expr->includes(new DateTimeImmutable('2026-11-01', $tz)));
        self::assertTrue($expr->includes(new DateTimeImmutable('2027-01-15', $tz)));
        self::assertTrue($expr->includes(new DateTimeImmutable('2027-02-28', $tz)));
        self::assertFalse($expr->includes(new DateTimeImmutable('2027-03-01', $tz)));
    }
}
