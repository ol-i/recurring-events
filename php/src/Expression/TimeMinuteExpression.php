<?php

declare(strict_types=1);

namespace RecurringEvents\Expression;

use DateTimeInterface;
use RecurringEvents\TemporalExpression;
use InvalidArgumentException;

final class TimeMinuteExpression implements TemporalExpression
{
    public function __construct(
        private readonly int $minute,
    ) {
        if ($this->minute < 0 || $this->minute > 59) {
            throw new InvalidArgumentException('Minute must be in range 0..59.');
        }
    }

    public function includes(DateTimeInterface $date): bool
    {
        return (int) $date->format('i') === $this->minute;
    }
}
