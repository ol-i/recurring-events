<?php

declare(strict_types=1);

namespace RecurringEvents\Expression;

use DateTimeInterface;
use RecurringEvents\TemporalExpression;
use InvalidArgumentException;

final class DayOfWeekExpression implements TemporalExpression
{
    /** @var array<int,true> */
    private array $isoWeekdays;

    /**
     * @param int|list<int> $isoWeekdays ISO-8601 weekday numbers (1=Mon .. 7=Sun)
     */
    public function __construct(int|array $isoWeekdays)
    {
        $isoWeekdays = is_int($isoWeekdays) ? [$isoWeekdays] : array_values($isoWeekdays);
        if ($isoWeekdays === []) {
            throw new InvalidArgumentException('Expected at least one weekday.');
        }

        $set = [];
        foreach ($isoWeekdays as $weekday) {
            if (!is_int($weekday) || $weekday < 1 || $weekday > 7) {
                throw new InvalidArgumentException('Weekday must be an ISO-8601 integer in range 1..7.');
            }
            $set[$weekday] = true;
        }

        $this->isoWeekdays = $set;
    }

    public function includes(DateTimeInterface $date): bool
    {
        $weekday = (int) $date->format('N');
        return isset($this->isoWeekdays[$weekday]);
    }
}
