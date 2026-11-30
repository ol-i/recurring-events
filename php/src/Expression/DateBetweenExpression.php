<?php

declare(strict_types=1);

namespace RecurringEvents\Expression;

use DateTimeImmutable;
use DateTimeInterface;
use RecurringEvents\TemporalExpression;
use InvalidArgumentException;

/** Inclusive range: start <= date <= end. */
final class DateBetweenExpression implements TemporalExpression
{
    private DateTimeImmutable $start;
    private DateTimeImmutable $end;

    public function __construct(DateTimeInterface $start, DateTimeInterface $end)
    {
        if ($start === null || $end === null) {
            throw new InvalidArgumentException('Start and end must not be null.');
        }

        $this->start = DateTimeImmutable::createFromInterface($start);
        $this->end = DateTimeImmutable::createFromInterface($end);

        if ($this->start > $this->end) {
            throw new InvalidArgumentException('Start must be <= end.');
        }
    }

    public function includes(DateTimeInterface $date): bool
    {
        $d = DateTimeImmutable::createFromInterface($date);
        return $d >= $this->start && $d <= $this->end;
    }
}
