<?php

declare(strict_types=1);

namespace RecurringEvents\Expression;

use DateTimeImmutable;
use DateTimeInterface;
use RecurringEvents\TemporalExpression;
use InvalidArgumentException;

/** Matches datetimes strictly between start and end (exclusive). */
final class DateInBetweenExpression implements TemporalExpression
{
    private DateTimeImmutable $start;
    private DateTimeImmutable $end;

    public function __construct(DateTimeInterface $start, DateTimeInterface $end)
    {
        $this->start = DateTimeImmutable::createFromInterface($start);
        $this->end = DateTimeImmutable::createFromInterface($end);

        if ($this->end <= $this->start) {
            throw new InvalidArgumentException('Start must be earlier than end.');
        }
    }

    public function includes(DateTimeInterface $date): bool
    {
        return $date > $this->start && $date < $this->end;
    }
}
