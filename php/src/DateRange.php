<?php

declare(strict_types=1);

namespace RecurringEvents;

use DateTimeImmutable;
use DateTimeInterface;
use InvalidArgumentException;

final class DateRange
{
    private DateTimeImmutable $start;
    private DateTimeImmutable $end;

    public function __construct(DateTimeInterface $start, DateTimeInterface $end)
    {
        $this->start = DateTimeImmutable::createFromInterface($start);
        $this->end = DateTimeImmutable::createFromInterface($end);

        if ($this->start > $this->end) {
            throw new InvalidArgumentException('Start must be <= end.');
        }
    }

    public function start(): DateTimeImmutable
    {
        return $this->start;
    }

    public function end(): DateTimeImmutable
    {
        return $this->end;
    }
}
