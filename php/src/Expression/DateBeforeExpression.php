<?php

declare(strict_types=1);

namespace RecurringEvents\Expression;

use DateTimeImmutable;
use DateTimeInterface;
use RecurringEvents\TemporalExpression;

/** Matches datetimes strictly before the reference (exclusive). */
final class DateBeforeExpression implements TemporalExpression
{
    private DateTimeImmutable $reference;

    public function __construct(DateTimeInterface $reference)
    {
        $this->reference = DateTimeImmutable::createFromInterface($reference);
    }

    public function includes(DateTimeInterface $date): bool
    {
        return $date < $this->reference;
    }
}
