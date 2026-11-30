<?php

declare(strict_types=1);

namespace RecurringEvents\Expression;

use DateTimeInterface;
use RecurringEvents\TemporalExpression;

final class NotExpression implements TemporalExpression
{
    public function __construct(
        private readonly TemporalExpression $expression,
    ) {
    }

    public function includes(DateTimeInterface $date): bool
    {
        return !$this->expression->includes($date);
    }
}
