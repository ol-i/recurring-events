<?php

declare(strict_types=1);

namespace RecurringEvents\Expression;

use DateTimeInterface;
use RecurringEvents\TemporalExpression;
use InvalidArgumentException;

final class HourRangeExpression implements TemporalExpression
{
    public function __construct(
        private readonly int $startHour,
        private readonly int $endHour,
    ) {
        if ($this->startHour < 0 || $this->startHour > 23) {
            throw new InvalidArgumentException('Start hour must be in range 0..23.');
        }
        if ($this->endHour < 0 || $this->endHour > 23) {
            throw new InvalidArgumentException('End hour must be in range 0..23.');
        }
    }

    public static function single(int $hour): self
    {
        return new self($hour, $hour);
    }

    public function includes(DateTimeInterface $date): bool
    {
        $hour = (int) $date->format('G');

        if ($this->startHour <= $this->endHour) {
            return $hour >= $this->startHour && $hour <= $this->endHour;
        }

        return $hour >= $this->startHour || $hour <= $this->endHour;
    }
}
