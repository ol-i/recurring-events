<?php

declare(strict_types=1);

namespace RecurringEvents\Expression;

use DateTimeInterface;
use RecurringEvents\TemporalExpression;
use InvalidArgumentException;

final class TimeSecondExpression implements TemporalExpression
{
    public function __construct(
        private readonly int $second,
    ) {
        // RFC 5545 allows 0..60, but PHP typically reports 0..59.
        if ($this->second < 0 || $this->second > 60) {
            throw new InvalidArgumentException('Second must be in range 0..60.');
        }
    }

    public function includes(DateTimeInterface $date): bool
    {
        return (int) $date->format('s') === $this->second;
    }
}
