<?php

declare(strict_types=1);

namespace RecurringEvents\Tests\Expression;

use DateTimeImmutable;
use DateTimeZone;
use RecurringEvents\Expression\AlwaysExpression;
use RecurringEvents\Expression\DayOfMonthRangeExpression;
use RecurringEvents\Expression\DayOfWeekRangeExpression;
use RecurringEvents\Expression\DayOfYearExpression;
use RecurringEvents\Expression\DateAfterExpression;
use RecurringEvents\Expression\DateBetweenExpression;
use RecurringEvents\Expression\DateBeforeExpression;
use RecurringEvents\Expression\DateEqualsExpression;
use RecurringEvents\Expression\DateFromExpression;
use RecurringEvents\Expression\DateInBetweenExpression;
use RecurringEvents\Expression\DateUntilExpression;
use RecurringEvents\Expression\DayOfMonthExpression;
use RecurringEvents\Expression\DayOfWeekExpression;
use RecurringEvents\Expression\FrequencyExpression;
use RecurringEvents\Expression\HourRangeExpression;
use RecurringEvents\Expression\MinuteRangeExpression;
use RecurringEvents\Expression\MonthExpression;
use RecurringEvents\Expression\MonthRangeExpression;
use RecurringEvents\Expression\NeverExpression;
use RecurringEvents\Expression\NotExpression;
use RecurringEvents\Expression\TimeHourExpression;
use RecurringEvents\Expression\TimeMinuteExpression;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class BasicExpressionsTest extends TestCase
{
    private DateTimeZone $tz;

    protected function setUp(): void
    {
        $this->tz = new DateTimeZone('Europe/Berlin');
    }

    public function testAlwaysAndNever(): void
    {
        $dt = new DateTimeImmutable('2025-01-01 12:34:56', $this->tz);

        self::assertTrue((new AlwaysExpression())->includes($dt));
        self::assertFalse((new NeverExpression())->includes($dt));
        self::assertTrue((new NotExpression(new NeverExpression()))->includes($dt));
    }

    public function testDayOfWeek(): void
    {
        $monday = new DateTimeImmutable('2025-01-06 10:00:00', $this->tz); // Monday
        $tuesday = new DateTimeImmutable('2025-01-07 10:00:00', $this->tz);

        $expr = new DayOfWeekExpression(1);
        self::assertTrue($expr->includes($monday));
        self::assertFalse($expr->includes($tuesday));

        $multi = new DayOfWeekExpression([2, 7]);
        self::assertTrue($multi->includes($tuesday));
    }

    public function testDayOfWeekRejectsInvalid(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new DayOfWeekExpression(0);
    }

    public function testDayOfMonthPositiveAndNegative(): void
    {
        $d1 = new DateTimeImmutable('2025-02-01 10:00:00', $this->tz);
        $dLastNonLeap = new DateTimeImmutable('2025-02-28 10:00:00', $this->tz);
        $dSecondLastNonLeap = new DateTimeImmutable('2025-02-27 10:00:00', $this->tz);
        $dLastLeap = new DateTimeImmutable('2024-02-29 10:00:00', $this->tz);

        self::assertTrue((new DayOfMonthExpression(1))->includes($d1));
        self::assertFalse((new DayOfMonthExpression(2))->includes($d1));

        self::assertTrue((new DayOfMonthExpression(-1))->includes($dLastNonLeap));
        self::assertTrue((new DayOfMonthExpression(-2))->includes($dSecondLastNonLeap));
        self::assertTrue((new DayOfMonthExpression(-1))->includes($dLastLeap));
    }

    public function testMonthRange(): void
    {
        $april = new DateTimeImmutable('2025-04-10 10:00:00', $this->tz);
        $october = new DateTimeImmutable('2025-10-10 10:00:00', $this->tz);
        $january = new DateTimeImmutable('2025-01-10 10:00:00', $this->tz);

        self::assertTrue((new MonthRangeExpression(3, 5))->includes($april));
        self::assertFalse((new MonthRangeExpression(3, 5))->includes($october));

        // wrap-around: Nov..Feb
        self::assertTrue((new MonthRangeExpression(11, 2))->includes($january));
        self::assertFalse((new MonthRangeExpression(11, 2))->includes($april));

        self::assertTrue((new MonthExpression(4))->includes($april));
        self::assertFalse((new MonthExpression(4))->includes($january));
    }

    public function testDayOfMonthRange(): void
    {
        $d = new DateTimeImmutable('2025-01-15 10:00:00', $this->tz);

        self::assertTrue((new DayOfMonthRangeExpression(10, 20))->includes($d));
        self::assertFalse((new DayOfMonthRangeExpression(16, 20))->includes($d));
        self::assertTrue((new DayOfMonthRangeExpression(15, 15))->includes($d));

        // wrap-around: 25..5
        $wrap = new DayOfMonthRangeExpression(25, 5);
        self::assertTrue($wrap->includes(new DateTimeImmutable('2025-01-26 10:00:00', $this->tz)));
        self::assertTrue($wrap->includes(new DateTimeImmutable('2025-01-05 10:00:00', $this->tz)));
        self::assertFalse($wrap->includes(new DateTimeImmutable('2025-01-15 10:00:00', $this->tz)));
    }

    public function testDayOfWeekRange(): void
    {
        $mon = new DateTimeImmutable('2025-01-06 10:00:00', $this->tz);
        $fri = new DateTimeImmutable('2025-01-10 10:00:00', $this->tz);
        $sun = new DateTimeImmutable('2025-01-12 10:00:00', $this->tz);

        self::assertTrue((new DayOfWeekRangeExpression(1, 5))->includes($mon));
        self::assertTrue((new DayOfWeekRangeExpression(1, 5))->includes($fri));
        self::assertFalse((new DayOfWeekRangeExpression(1, 5))->includes($sun));

        // wrap-around: Fri..Mon
        $wrap = new DayOfWeekRangeExpression(5, 1);
        self::assertTrue($wrap->includes($fri));
        self::assertTrue($wrap->includes($sun));
        self::assertTrue($wrap->includes($mon));
        self::assertFalse($wrap->includes(new DateTimeImmutable('2025-01-08 10:00:00', $this->tz))); // Wed
    }

    public function testDateFromUntilBetweenInclusive(): void
    {
        $start = new DateTimeImmutable('2025-01-01 00:00:00', $this->tz);
        $mid = new DateTimeImmutable('2025-01-02 00:00:00', $this->tz);
        $end = new DateTimeImmutable('2025-01-03 00:00:00', $this->tz);

        self::assertTrue((new DateFromExpression($mid))->includes($mid));
        self::assertFalse((new DateFromExpression($mid))->includes($start));

        self::assertTrue((new DateUntilExpression($mid))->includes($mid));
        self::assertFalse((new DateUntilExpression($mid))->includes($end));

        $between = new DateBetweenExpression($start, $end);
        self::assertTrue($between->includes($start));
        self::assertTrue($between->includes($mid));
        self::assertTrue($between->includes($end));
        self::assertFalse($between->includes($end->modify('+1 second')));
    }

    public function testFrequencyExpressionDailyInterval(): void
    {
        $start = new DateTimeImmutable('2025-01-01 10:00:00', $this->tz);
        $expr = new FrequencyExpression($start, FrequencyExpression::DAILY, 2);

        self::assertTrue($expr->includes($start));
        self::assertFalse($expr->includes($start->modify('+1 day')));
        self::assertTrue($expr->includes($start->modify('+2 days')));
    }

    public function testFrequencyExpressionMonthlyInterval(): void
    {
        $start = new DateTimeImmutable('2025-01-15 10:00:00', $this->tz);
        $expr = new FrequencyExpression($start, FrequencyExpression::MONTHLY, 3);

        self::assertTrue($expr->includes($start));
        self::assertFalse($expr->includes($start->modify('+2 months')));
        self::assertTrue($expr->includes($start->modify('+3 months')));
    }


    public function testDayOfYearPositiveAndNegative(): void
    {
        $jan1 = new DateTimeImmutable('2025-01-01 00:00:00', $this->tz);
        $dec31 = new DateTimeImmutable('2025-12-31 23:59:59', $this->tz);

        self::assertTrue((new DayOfYearExpression(1))->includes($jan1));
        self::assertTrue((new DayOfYearExpression(-1))->includes($dec31));

        // leap year: 2024 has 366 days
        $dec31Leap = new DateTimeImmutable('2024-12-31 23:59:59', $this->tz);
        self::assertTrue((new DayOfYearExpression(366))->includes($dec31Leap));
        self::assertTrue((new DayOfYearExpression(-1))->includes($dec31Leap));
    }

    public function testDateAfterBeforeEqualsAndInBetween(): void
    {
        $ref = new DateTimeImmutable('2025-01-01 00:00:00', $this->tz);

        self::assertFalse((new DateAfterExpression($ref))->includes($ref));
        self::assertTrue((new DateAfterExpression($ref))->includes($ref->modify('+1 minute')));

        self::assertFalse((new DateBeforeExpression($ref))->includes($ref));
        self::assertTrue((new DateBeforeExpression($ref))->includes($ref->modify('-1 minute')));

        self::assertTrue((new DateEqualsExpression($ref))->includes($ref));
        self::assertFalse((new DateEqualsExpression($ref))->includes($ref->modify('+1 second')));

        $between = new DateInBetweenExpression($ref, $ref->modify('+1 day'));
        self::assertFalse($between->includes($ref));
        self::assertTrue($between->includes($ref->modify('+12 hours')));
        self::assertFalse($between->includes($ref->modify('+1 day')));
    }

    public function testHourRange(): void
    {
        $dt = new DateTimeImmutable('2025-01-01 16:00:00', $this->tz);
        self::assertTrue((new HourRangeExpression(9, 17))->includes($dt));
        self::assertFalse((new HourRangeExpression(9, 17))->includes($dt->setTime(8, 0)));

        // wrap-around: 22..2
        $wrap = new HourRangeExpression(22, 2);
        self::assertTrue($wrap->includes($dt->setTime(23, 0)));
        self::assertTrue($wrap->includes($dt->setTime(1, 0)));
        self::assertFalse($wrap->includes($dt->setTime(12, 0)));
    }

    public function testMinuteRange(): void
    {
        $dt = new DateTimeImmutable('2025-01-01 10:15:00', $this->tz);
        self::assertTrue((new MinuteRangeExpression(10, 20))->includes($dt));
        self::assertFalse((new MinuteRangeExpression(10, 20))->includes($dt->setTime(10, 9)));

        // wrap-around: 50..10
        $wrap = new MinuteRangeExpression(50, 10);
        self::assertTrue($wrap->includes($dt->setTime(10, 55)));
        self::assertTrue($wrap->includes($dt->setTime(10, 5)));
        self::assertFalse($wrap->includes($dt->setTime(10, 30)));
    }

    public function testTimeHourAndMinute(): void
    {
        $dt = new DateTimeImmutable('2025-01-01 10:15:00', $this->tz);
        self::assertTrue((new TimeHourExpression(10))->includes($dt));
        self::assertFalse((new TimeHourExpression(11))->includes($dt));

        self::assertTrue((new TimeMinuteExpression(15))->includes($dt));
        self::assertFalse((new TimeMinuteExpression(16))->includes($dt));
    }
}
