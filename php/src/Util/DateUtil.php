<?php

declare(strict_types=1);

namespace RecurringEvents\Util;

use DateTimeImmutable;
use DateTimeInterface;

final class DateUtil
{
    private function __construct()
    {
    }

    public static function toDateKey(DateTimeInterface $date): string
    {
        $d = DateTimeImmutable::createFromInterface($date);
        return $d->format('Y-m-d');
    }

    public static function toDateTimeKey(DateTimeInterface $date): string
    {
        $d = DateTimeImmutable::createFromInterface($date)
            ->setTimezone(new \DateTimeZone('UTC'));
        return $d->format('Y-m-d\\TH:i:s\\Z');
    }

    public static function dayDifference(DateTimeInterface $a, DateTimeInterface $b): int
    {
        return abs(self::julianDay($a) - self::julianDay($b));
    }

    public static function weekDifference(DateTimeInterface $a, DateTimeInterface $b): int
    {
        return (int) floor(self::julianDay($b) / 7) - (int) floor(self::julianDay($a) / 7);
    }

    public static function monthDifference(DateTimeInterface $a, DateTimeInterface $b): int
    {
        $y1 = (int) $a->format('Y');
        $m1 = (int) $a->format('n');
        $y2 = (int) $b->format('Y');
        $m2 = (int) $b->format('n');

        return abs(($y2 - $y1) * 12 + ($m2 - $m1));
    }

    public static function yearDifference(DateTimeInterface $a, DateTimeInterface $b): int
    {
        return abs((int) $b->format('Y') - (int) $a->format('Y'));
    }

    public static function hourDifference(DateTimeInterface $a, DateTimeInterface $b): int
    {
        $idxA = self::julianDay($a) * 24 + (int) $a->format('G');
        $idxB = self::julianDay($b) * 24 + (int) $b->format('G');
        return abs($idxB - $idxA);
    }

    public static function minuteDifference(DateTimeInterface $a, DateTimeInterface $b): int
    {
        $idxA = (self::julianDay($a) * 24 + (int) $a->format('G')) * 60 + (int) $a->format('i');
        $idxB = (self::julianDay($b) * 24 + (int) $b->format('G')) * 60 + (int) $b->format('i');
        return abs($idxB - $idxA);
    }

    public static function secondDifference(DateTimeInterface $a, DateTimeInterface $b): int
    {
        $idxA = ((self::julianDay($a) * 24 + (int) $a->format('G')) * 60 + (int) $a->format('i')) * 60 + (int) $a->format('s');
        $idxB = ((self::julianDay($b) * 24 + (int) $b->format('G')) * 60 + (int) $b->format('i')) * 60 + (int) $b->format('s');
        return abs($idxB - $idxA);
    }

    private static function julianDay(DateTimeInterface $date): int
    {
        $y = (int) $date->format('Y');
        $m = (int) $date->format('n');
        $d = (int) $date->format('j');

        // Julian Day Number (JDN) algorithm for Gregorian dates.
        // Avoids dependency on ext-calendar.
        $a = intdiv(14 - $m, 12);
        $y2 = $y + 4800 - $a;
        $m2 = $m + 12 * $a - 3;

        return $d
            + intdiv(153 * $m2 + 2, 5)
            + 365 * $y2
            + intdiv($y2, 4)
            - intdiv($y2, 100)
            + intdiv($y2, 400)
            - 32045;
    }
}

