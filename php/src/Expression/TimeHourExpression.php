<?php

declare(strict_types=1);

namespace RecurringEvents\Expression;

use DateTimeInterface;
use RecurringEvents\TemporalExpression;
use InvalidArgumentException;

final class TimeHourExpression implements TemporalExpression
{
    public function __construct(
        private readonly int $hour,
    ) {
        if ($this->hour < 0 || $this->hour > 23) {
            throw new InvalidArgumentException('Hour must be in range 0..23.');
        }
    }

    public function includes(DateTimeInterface $date): bool
    {
        return (int) $date->format('G') === $this->hour;
    }
}
