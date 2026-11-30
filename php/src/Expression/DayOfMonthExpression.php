<?php

declare(strict_types=1);

namespace RecurringEvents\Expression;

use DateTimeInterface;
use RecurringEvents\TemporalExpression;
use InvalidArgumentException;

final class DayOfMonthExpression implements TemporalExpression
{
    public function __construct(
        private readonly int $day,
    ) {
        if ($this->day === 0 || $this->day < -31 || $this->day > 31) {
            throw new InvalidArgumentException('Day must be in range -31..-1 or 1..31.');
        }
    }

    public function includes(DateTimeInterface $date): bool
    {
        $dayOfMonth = (int) $date->format('j');

        if ($this->day > 0) {
            return $dayOfMonth === $this->day;
        }

        $daysInMonth = (int) $date->format('t');
        $daysLeftInMonthIncludingToday = $daysInMonth - $dayOfMonth + 1;
        return abs($this->day) === $daysLeftInMonthIncludingToday;
    }
}
