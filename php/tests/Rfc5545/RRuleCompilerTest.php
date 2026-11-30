<?php

declare(strict_types=1);

namespace RecurringEvents\Tests\Rfc5545;

use DateTimeImmutable;
use DateTimeZone;
use RecurringEvents\Rfc5545\RRuleCompiler;
use PHPUnit\Framework\TestCase;

final class RRuleCompilerTest extends TestCase
{
    public function testDailyIntervalAndUntil(): void
    {
        $tz = new DateTimeZone('Europe/Berlin');
        $dtStart = new DateTimeImmutable('2025-01-01 09:00:00', $tz);

        $expr = (new RRuleCompiler())->compile(
            $dtStart,
            'FREQ=DAILY;INTERVAL=2;UNTIL=20250106T080000Z'
        );

        self::assertTrue($expr->includes(new DateTimeImmutable('2025-01-01 09:00:00', $tz)));
        self::assertFalse($expr->includes(new DateTimeImmutable('2025-01-02 09:00:00', $tz)));
        self::assertTrue($expr->includes(new DateTimeImmutable('2025-01-03 09:00:00', $tz)));
    }

    public function testMonthlyOrdinalByDay(): void
    {
        $tz = new DateTimeZone('Europe/Berlin');
        $dtStart = new DateTimeImmutable('2025-01-01 09:00:00', $tz);

        $expr = (new RRuleCompiler())->compile(
            $dtStart,
            'FREQ=MONTHLY;BYDAY=1FR'
        );

        self::assertTrue($expr->includes(new DateTimeImmutable('2025-01-03 09:00:00', $tz)));
        self::assertTrue($expr->includes(new DateTimeImmutable('2025-02-07 09:00:00', $tz)));
        self::assertFalse($expr->includes(new DateTimeImmutable('2025-02-14 09:00:00', $tz)));
    }

    public function testCountLimitsOccurrences(): void
    {
        $tz = new DateTimeZone('Europe/Berlin');
        $dtStart = new DateTimeImmutable('2025-01-01 09:00:00', $tz);

        $expr = (new RRuleCompiler())->compile(
            $dtStart,
            'FREQ=DAILY;INTERVAL=2;COUNT=3'
        );

        self::assertTrue($expr->includes(new DateTimeImmutable('2025-01-01 09:00:00', $tz)));
        self::assertTrue($expr->includes(new DateTimeImmutable('2025-01-03 09:00:00', $tz)));
        self::assertTrue($expr->includes(new DateTimeImmutable('2025-01-05 09:00:00', $tz)));
        self::assertFalse($expr->includes(new DateTimeImmutable('2025-01-07 09:00:00', $tz)));
    }

    public function testCountAndUntilTogetherThrows(): void
    {
        $tz = new DateTimeZone('Europe/Berlin');
        $dtStart = new DateTimeImmutable('2025-01-01 09:00:00', $tz);

        $this->expectException(\InvalidArgumentException::class);

        (new RRuleCompiler())->compile(
            $dtStart,
            'FREQ=DAILY;COUNT=3;UNTIL=20250106T080000Z'
        );
    }

    public function testBySecondWithCount(): void
    {
        $tz = new DateTimeZone('Europe/Berlin');
        $dtStart = new DateTimeImmutable('2025-01-01 09:00:00', $tz);

        $expr = (new RRuleCompiler())->compile(
            $dtStart,
            'FREQ=MINUTELY;BYSECOND=0,30;COUNT=3'
        );

        self::assertTrue($expr->includes(new DateTimeImmutable('2025-01-01 09:00:00', $tz)));
        self::assertTrue($expr->includes(new DateTimeImmutable('2025-01-01 09:00:30', $tz)));
        self::assertTrue($expr->includes(new DateTimeImmutable('2025-01-01 09:01:00', $tz)));
        self::assertFalse($expr->includes(new DateTimeImmutable('2025-01-01 09:01:30', $tz)));
    }
}
