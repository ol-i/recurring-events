<?php

declare(strict_types=1);

namespace RecurringEvents\Expression;

use DateTimeImmutable;
use DateTimeInterface;
use RecurringEvents\TemporalExpression;
use InvalidArgumentException;

/**
 * Matches dates like "2nd Monday of the month" or "last Friday of the month".
 *
 * Uses ISO-8601 weekday numbers: 1 (Mon) .. 7 (Sun).
 */
final class NthWeekdayOfMonthExpression implements TemporalExpression
{
    private int $isoWeekday;
    private int $nth;

    public function __construct(int $isoWeekday, int $nth)
    {
        if ($isoWeekday < 1 || $isoWeekday > 7) {
            throw new InvalidArgumentException('isoWeekday must be in range 1..7.');
        }
        if ($nth === 0 || $nth < -5 || $nth > 5) {
            throw new InvalidArgumentException('nth must be in range -5..-1 or 1..5.');
        }

        $this->isoWeekday = $isoWeekday;
        $this->nth = $nth;
    }

    public function includes(DateTimeInterface $date): bool
    {
        $d = DateTimeImmutable::createFromInterface($date);
        if ((int) $d->format('N') !== $this->isoWeekday) {
            return false;
        }

        $dayOfMonth = (int) $d->format('j');
        $tz = $d->getTimezone();
        $firstOfMonth = new DateTimeImmutable($d->format('Y-m-01'), $tz);
        $firstDow = (int) $firstOfMonth->format('N');

        if ($this->nth > 0) {
            $offset = (7 + $this->isoWeekday - $firstDow) % 7;
            $firstOccurrenceDay = 1 + $offset;
            if ($dayOfMonth < $firstOccurrenceDay) {
                return false;
            }
            $occurrence = intdiv($dayOfMonth - $firstOccurrenceDay, 7) + 1;
            return $occurrence === $this->nth;
        }

        $lastOfMonth = $firstOfMonth->modify('last day of this month');
        $lastDay = (int) $lastOfMonth->format('j');
        $lastDow = (int) $lastOfMonth->format('N');
        $offsetBack = (7 + $lastDow - $this->isoWeekday) % 7;
        $lastOccurrenceDay = $lastDay - $offsetBack;
        if ($dayOfMonth > $lastOccurrenceDay) {
            return false;
        }
        $occurrenceFromEnd = intdiv($lastOccurrenceDay - $dayOfMonth, 7) + 1;
        return $occurrenceFromEnd === abs($this->nth);
    }
}
