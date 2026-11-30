<?php

declare(strict_types=1);

namespace RecurringEvents;

use DateTimeInterface;

interface TemporalExpression
{
    public function includes(DateTimeInterface $date): bool;
}
