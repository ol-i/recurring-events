<?php

declare(strict_types=1);

namespace RecurringEvents\Expression;

use DateTimeInterface;
use RecurringEvents\TemporalExpression;
use InvalidArgumentException;

/**
 * Matches a specific day-of-year (1..366). Negative values count from the end of the year (-1 = last day).
 */
final class DayOfYearExpression implements TemporalExpression
{
    public function __construct(
        private readonly int $dayOfYear,
    ) {
        if ($this->dayOfYear === 0 || $this->dayOfYear < -366 || $this->dayOfYear > 366) {
            throw new InvalidArgumentException('Day-of-year must be in range -366..-1 or 1..366.');
        }
    }

    public function includes(DateTimeInterface $date): bool
    {
        $dayOfYear = ((int) $date->format('z')) + 1; // 1..366

        if ($this->dayOfYear > 0) {
            return $dayOfYear === $this->dayOfYear;
        }

        $daysInYear = (int) $date->format('L') === 1 ? 366 : 365;
        $daysLeftInYearIncludingToday = $daysInYear - $dayOfYear + 1;
        return abs($this->dayOfYear) === $daysLeftInYearIncludingToday;
    }
}
