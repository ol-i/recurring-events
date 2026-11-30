<?php

declare(strict_types=1);

namespace RecurringEvents\Expression;

use DateTimeInterface;
use RecurringEvents\TemporalExpression;

final class AlwaysExpression implements TemporalExpression
{
    public function includes(DateTimeInterface $date): bool
    {
        return true;
    }
}
