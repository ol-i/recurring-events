<?php

declare(strict_types=1);

namespace RecurringEvents\Expression;

use DateTimeImmutable;
use DateTimeInterface;
use RecurringEvents\TemporalExpression;
use InvalidArgumentException;

/** Inclusive lower bound: date >= from. */
final class DateFromExpression implements TemporalExpression
{
    private DateTimeImmutable $from;

    public function __construct(DateTimeInterface $from)
    {
        if ($from === null) {
            throw new InvalidArgumentException('Expected DateTimeInterface but received null.');
        }

        $this->from = DateTimeImmutable::createFromInterface($from);
    }

    public function includes(DateTimeInterface $date): bool
    {
        return DateTimeImmutable::createFromInterface($date) >= $this->from;
    }
}
