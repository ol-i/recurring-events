<?php

declare(strict_types=1);

namespace RecurringEvents\Expression;

use DateTimeInterface;
use RecurringEvents\TemporalExpression;
use InvalidArgumentException;

final class MinuteRangeExpression implements TemporalExpression
{
    public function __construct(
        private readonly int $startMinute,
        private readonly int $endMinute,
    ) {
        if ($this->startMinute < 0 || $this->startMinute > 59) {
            throw new InvalidArgumentException('Start minute must be in range 0..59.');
        }
        if ($this->endMinute < 0 || $this->endMinute > 59) {
            throw new InvalidArgumentException('End minute must be in range 0..59.');
        }
    }

    public static function single(int $minute): self
    {
        return new self($minute, $minute);
    }

    public function includes(DateTimeInterface $date): bool
    {
        $minute = (int) $date->format('i');

        if ($this->startMinute <= $this->endMinute) {
            return $minute >= $this->startMinute && $minute <= $this->endMinute;
        }

        return $minute >= $this->startMinute || $minute <= $this->endMinute;
    }
}
