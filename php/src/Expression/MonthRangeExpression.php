<?php

declare(strict_types=1);

namespace RecurringEvents\Expression;

use DateTimeInterface;
use RecurringEvents\TemporalExpression;
use InvalidArgumentException;

final class MonthRangeExpression implements TemporalExpression
{
    public function __construct(
        private readonly int $startMonth,
        private readonly int $endMonth,
    ) {
        if ($this->startMonth < 1 || $this->startMonth > 12) {
            throw new InvalidArgumentException('Start month must be in range 1..12.');
        }
        if ($this->endMonth < 1 || $this->endMonth > 12) {
            throw new InvalidArgumentException('End month must be in range 1..12.');
        }
    }

    public static function single(int $month): self
    {
        return new self($month, $month);
    }

    public function includes(DateTimeInterface $date): bool
    {
        $month = (int) $date->format('n');

        if ($this->startMonth <= $this->endMonth) {
            return $month >= $this->startMonth && $month <= $this->endMonth;
        }

        return $month >= $this->startMonth || $month <= $this->endMonth;
    }
}
