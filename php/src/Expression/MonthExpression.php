<?php

declare(strict_types=1);

namespace RecurringEvents\Expression;

use DateTimeInterface;
use RecurringEvents\TemporalExpression;
use InvalidArgumentException;

final class MonthExpression implements TemporalExpression
{
    public function __construct(
        private readonly int $month,
    ) {
        if ($this->month < 1 || $this->month > 12) {
            throw new InvalidArgumentException('Month must be in range 1..12.');
        }
    }

    public function includes(DateTimeInterface $date): bool
    {
        return (int) $date->format('n') === $this->month;
    }
}
