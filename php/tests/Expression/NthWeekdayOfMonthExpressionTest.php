<?php

declare(strict_types=1);

namespace RecurringEvents\Tests\Expression;

use DateTimeImmutable;
use DateTimeZone;
use RecurringEvents\Expression\NthWeekdayOfMonthExpression;
use PHPUnit\Framework\TestCase;

final class NthWeekdayOfMonthExpressionTest extends TestCase
{
    public function testSecondMonday(): void
    {
        $expr = new NthWeekdayOfMonthExpression(1, 2);
        $tz = new DateTimeZone('UTC');

        self::assertTrue($expr->includes(new DateTimeImmutable('2024-05-13', $tz))); // 2nd Monday
        self::assertFalse($expr->includes(new DateTimeImmutable('2024-05-06', $tz))); // 1st Monday
        self::assertFalse($expr->includes(new DateTimeImmutable('2024-05-20', $tz))); // 3rd Monday
    }

    public function testLastFriday(): void
    {
        $expr = new NthWeekdayOfMonthExpression(5, -1);
        $tz = new DateTimeZone('UTC');

        self::assertTrue($expr->includes(new DateTimeImmutable('2024-05-31', $tz))); // last Friday
        self::assertFalse($expr->includes(new DateTimeImmutable('2024-05-24', $tz)));
    }
}
