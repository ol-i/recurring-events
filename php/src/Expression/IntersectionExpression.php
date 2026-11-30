<?php

declare(strict_types=1);

namespace RecurringEvents\Expression;

use DateTimeInterface;
use RecurringEvents\TemporalExpression;
use InvalidArgumentException;

final class IntersectionExpression implements TemporalExpression
{
    /** @var non-empty-list<TemporalExpression> */
    private array $expressions;

    /**
     * @param non-empty-list<TemporalExpression> $expressions
     */
    public function __construct(array $expressions)
    {
        if ($expressions === []) {
            throw new InvalidArgumentException('IntersectionExpression requires at least one expression.');
        }
        $this->expressions = array_values($expressions);
    }

    public function includes(DateTimeInterface $date): bool
    {
        foreach ($this->expressions as $expr) {
            if (!$expr->includes($date)) {
                return false;
            }
        }

        return true;
    }
}
