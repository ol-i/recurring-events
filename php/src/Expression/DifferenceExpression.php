<?php

declare(strict_types=1);

namespace RecurringEvents\Expression;

use DateTimeInterface;
use RecurringEvents\TemporalExpression;

final class DifferenceExpression implements TemporalExpression
{
    private TemporalExpression $included;
    private TemporalExpression $excluded;

    public function __construct(TemporalExpression $included, TemporalExpression $excluded)
    {
        $this->included = $included;
        $this->excluded = $excluded;
    }

    public function includes(DateTimeInterface $date): bool
    {
        return $this->included->includes($date) && !$this->excluded->includes($date);
    }
}
