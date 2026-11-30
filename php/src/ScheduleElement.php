<?php

declare(strict_types=1);

namespace RecurringEvents;

use DateTimeInterface;

final class ScheduleElement
{
    private string $event;
    private TemporalExpression $when;

    public function __construct(string $event, TemporalExpression $when)
    {
        $this->event = $event;
        $this->when = $when;
    }

    public function isOccurring(string $event, DateTimeInterface $date): bool
    {
        if ($event !== $this->event) {
            return false;
        }

        return $this->when->includes($date);
    }
}
