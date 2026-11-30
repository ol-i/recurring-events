<?php

declare(strict_types=1);

namespace RecurringEvents\Expression;

use DateTimeImmutable;
use DateTimeInterface;
use RecurringEvents\TemporalExpression;
use InvalidArgumentException;

/**
 * Matches dates inside a month/day range each year (with optional day precision).
 */
final class RangeEachYearExpression implements TemporalExpression
{
    private int $startMonth;
    private int $endMonth;
    private int $startDay;
    private int $endDay;

    public function __construct(int $startMonth, int $endMonth, int $startDay = 0, int $endDay = 0)
    {
        if ($startMonth < 1 || $startMonth > 12 || $endMonth < 1 || $endMonth > 12) {
            throw new InvalidArgumentException('Months must be in range 1..12.');
        }
        if ($startDay < 0 || $startDay > 31 || $endDay < 0 || $endDay > 31) {
            throw new InvalidArgumentException('Days must be 0..31 (0 means "any").');
        }

        $this->startMonth = $startMonth;
        $this->endMonth = $endMonth;
        $this->startDay = $startDay;
        $this->endDay = $endDay;
    }

    public function includes(DateTimeInterface $date): bool
    {
        $d = DateTimeImmutable::createFromInterface($date);
        $month = (int) $d->format('n');
        $day = (int) $d->format('j');

        $wrapsYear = $this->startMonth > $this->endMonth;
        $monthIncluded = $wrapsYear
            ? ($month >= $this->startMonth || $month <= $this->endMonth)
            : ($month >= $this->startMonth && $month <= $this->endMonth);

        if (!$monthIncluded) {
            return false;
        }

        if ($month === $this->startMonth && $this->startDay !== 0 && $day < $this->startDay) {
            return false;
        }

        if ($month === $this->endMonth && $this->endDay !== 0 && $day > $this->endDay) {
            return false;
        }

        return true;
    }
}
