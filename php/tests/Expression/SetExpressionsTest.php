<?php

declare(strict_types=1);

namespace RecurringEvents\Tests\Expression;

use DateTimeImmutable;
use DateTimeZone;
use RecurringEvents\Expression\DifferenceExpression;
use RecurringEvents\Expression\IntersectionExpression;
use RecurringEvents\Expression\NthWeekdayOfMonthExpression;
use RecurringEvents\Expression\RangeEachYearExpression;
use RecurringEvents\Expression\UnionExpression;
use PHPUnit\Framework\TestCase;

final class SetExpressionsTest extends TestCase
{
    public function testUnion(): void
    {
        $tz = new DateTimeZone('UTC');
        $firstMonday = new NthWeekdayOfMonthExpression(1, 1);
        $thirdMonday = new NthWeekdayOfMonthExpression(1, 3);
        $expr = new UnionExpression([$firstMonday, $thirdMonday]);

        self::assertTrue($expr->includes(new DateTimeImmutable('2026-04-06', $tz)));
        self::assertTrue($expr->includes(new DateTimeImmutable('2026-04-20', $tz)));
        self::assertFalse($expr->includes(new DateTimeImmutable('2026-04-13', $tz)));
    }

    public function testIntersection(): void
    {
        $tz = new DateTimeZone('UTC');
        $lastMonday = new NthWeekdayOfMonthExpression(1, -1);
        $may = new RangeEachYearExpression(5, 5);
        $expr = new IntersectionExpression([$lastMonday, $may]);

        self::assertTrue($expr->includes(new DateTimeImmutable('2026-05-25', $tz)));
        self::assertFalse($expr->includes(new DateTimeImmutable('2026-04-27', $tz)));
    }

    public function testDifference(): void
    {
        $tz = new DateTimeZone('UTC');
        $allAprilToOct = new RangeEachYearExpression(4, 10);
        $july = new RangeEachYearExpression(7, 7);
        $expr = new DifferenceExpression($allAprilToOct, $july);

        self::assertTrue($expr->includes(new DateTimeImmutable('2026-06-01', $tz)));
        self::assertFalse($expr->includes(new DateTimeImmutable('2026-07-01', $tz)));
        self::assertFalse($expr->includes(new DateTimeImmutable('2026-11-01', $tz)));
    }
}
