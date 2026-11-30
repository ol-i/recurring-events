<?php

declare(strict_types=1);

namespace RecurringEvents\Expression;

use DateTimeImmutable;
use DateTimeInterface;
use RecurringEvents\TemporalExpression;

/** Matches exactly the same instant as the reference (timestamp equality). */
final class DateEqualsExpression implements TemporalExpression
{
    private DateTimeImmutable $reference;

    public function __construct(DateTimeInterface $reference)
    {
        $this->reference = DateTimeImmutable::createFromInterface($reference);
    }

    public function includes(DateTimeInterface $date): bool
    {
        return $date == $this->reference;
    }
}
