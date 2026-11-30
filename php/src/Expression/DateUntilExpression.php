<?php

declare(strict_types=1);

namespace RecurringEvents\Expression;

use DateTimeImmutable;
use DateTimeInterface;
use RecurringEvents\TemporalExpression;
use InvalidArgumentException;

/** Inclusive upper bound: date <= until. */
final class DateUntilExpression implements TemporalExpression
{
    private DateTimeImmutable $until;

    public function __construct(DateTimeInterface $until)
    {
        if ($until === null) {
            throw new InvalidArgumentException('Expected DateTimeInterface but received null.');
        }

        $this->until = DateTimeImmutable::createFromInterface($until);
    }

    public function includes(DateTimeInterface $date): bool
    {
        return DateTimeImmutable::createFromInterface($date) <= $this->until;
    }
}
