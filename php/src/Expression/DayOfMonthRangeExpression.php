<?php

declare(strict_types=1);

namespace RecurringEvents\Expression;

use DateTimeInterface;
use RecurringEvents\TemporalExpression;
use InvalidArgumentException;

final class DayOfMonthRangeExpression implements TemporalExpression
{
    public function __construct(
        private readonly int $startDay,
        private readonly int $endDay,
    ) {
        if ($this->startDay < 1 || $this->startDay > 31) {
            throw new InvalidArgumentException('Start day must be in range 1..31.');
        }
        if ($this->endDay < 1 || $this->endDay > 31) {
            throw new InvalidArgumentException('End day must be in range 1..31.');
        }
    }

    public static function single(int $day): self
    {
        return new self($day, $day);
    }

    public function includes(DateTimeInterface $date): bool
    {
        $day = (int) $date->format('j');

        // Supports wrap-around ranges (e.g. 25..5).
        if ($this->startDay > $this->endDay) {
            return $day >= $this->startDay || $day <= $this->endDay;
        }

        return $day >= $this->startDay && $day <= $this->endDay;
    }
}

