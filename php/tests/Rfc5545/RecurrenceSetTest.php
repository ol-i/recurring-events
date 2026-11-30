<?php

declare(strict_types=1);

namespace RecurringEvents\Tests\Rfc5545;

use DateTimeImmutable;
use DateTimeZone;
use RecurringEvents\Expression\NthWeekdayOfMonthExpression;
use RecurringEvents\Rfc5545\RecurrenceSet;
use PHPUnit\Framework\TestCase;

final class RecurrenceSetTest extends TestCase
{
    public function testRdateAndExdate(): void
    {
        $tz = new DateTimeZone('UTC');
        $base = new NthWeekdayOfMonthExpression(1, 1); // 1st Monday

        $rDates = [new DateTimeImmutable('2026-04-07', $tz)]; // add a Tuesday
        $exDates = [new DateTimeImmutable('2026-05-04', $tz)]; // remove a valid occurrence

        $set = new RecurrenceSet($base, $rDates, $exDates);

        self::assertTrue($set->includes(new DateTimeImmutable('2026-04-06', $tz)));
        self::assertTrue($set->includes(new DateTimeImmutable('2026-04-07', $tz)));
        self::assertFalse($set->includes(new DateTimeImmutable('2026-05-04', $tz)));
    }
}
