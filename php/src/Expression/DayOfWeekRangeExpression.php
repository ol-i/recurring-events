<?php

declare(strict_types=1);

namespace RecurringEvents\Expression;

use DateTimeInterface;
use RecurringEvents\TemporalExpression;
use InvalidArgumentException;

/**
 * Day-of-week range with optional wrap-around (e.g. Fri..Mon).
 * ISO weekday numbering: Mon=1 .. Sun=7.
 */
final class DayOfWeekRangeExpression implements TemporalExpression
{
    public function __construct(
        private readonly int $startWeekday,
        private readonly int $endWeekday,
    ) {
        if ($this->startWeekday < 1 || $this->startWeekday > 7) {
            throw new InvalidArgumentException('Start weekday must be in range 1..7 (Mon..Sun).');
        }
        if ($this->endWeekday < 1 || $this->endWeekday > 7) {
            throw new InvalidArgumentException('End weekday must be in range 1..7 (Mon..Sun).');
        }
    }

    public static function single(int $weekday): self
    {
        return new self($weekday, $weekday);
    }

    public function includes(DateTimeInterface $date): bool
    {
        $dow = (int) $date->format('N');

        if ($this->startWeekday > $this->endWeekday) {
            return $dow >= $this->startWeekday || $dow <= $this->endWeekday;
        }

        return $dow >= $this->startWeekday && $dow <= $this->endWeekday;
    }
}
