<?php

declare(strict_types=1);

namespace RecurringEvents\Tests;

use DateTimeImmutable;
use DateTimeZone;
use RecurringEvents\DateRange;
use RecurringEvents\Expression\NthWeekdayOfMonthExpression;
use RecurringEvents\Expression\UnionExpression;
use RecurringEvents\Schedule;
use RecurringEvents\ScheduleElement;
use PHPUnit\Framework\TestCase;

final class ScheduleTest extends TestCase
{
    public function testIsOccurring(): void
    {
        $tz = new DateTimeZone('UTC');
        $firstMonday = new NthWeekdayOfMonthExpression(1, 1);
        $schedule = new Schedule([
            new ScheduleElement('gastro', $firstMonday),
        ]);

        self::assertTrue($schedule->isOccurring('gastro', new DateTimeImmutable('2026-04-06', $tz)));
        self::assertFalse($schedule->isOccurring('gastro', new DateTimeImmutable('2026-04-13', $tz)));
        self::assertFalse($schedule->isOccurring('other', new DateTimeImmutable('2026-04-06', $tz)));
    }

    public function testDatesAndNextOccurrence(): void
    {
        $tz = new DateTimeZone('UTC');
        $expr = new UnionExpression([
            new NthWeekdayOfMonthExpression(1, 1),
            new NthWeekdayOfMonthExpression(1, 3),
        ]);

        $schedule = new Schedule([
            new ScheduleElement('street', $expr),
        ]);

        $range = new DateRange(
            new DateTimeImmutable('2026-04-01', $tz),
            new DateTimeImmutable('2026-04-30', $tz)
        );

        $dates = $schedule->dates('street', $range);
        self::assertSame(['2026-04-06', '2026-04-20'], array_map(static fn ($d) => $d->format('Y-m-d'), $dates));

        $next = $schedule->nextOccurrence('street', new DateTimeImmutable('2026-04-06 12:00:00', $tz));
        self::assertNotNull($next);
        self::assertSame('2026-04-20', $next->format('Y-m-d'));
    }
}
