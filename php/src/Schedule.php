<?php

declare(strict_types=1);

namespace RecurringEvents;

use DateInterval;
use DateTimeImmutable;
use DateTimeInterface;
use InvalidArgumentException;

final class Schedule
{
    /** @var list<ScheduleElement> */
    private array $elements;

    /**
     * @param list<ScheduleElement> $elements
     */
    public function __construct(array $elements = [])
    {
        $this->elements = array_values($elements);
    }

    public function add(ScheduleElement $element): self
    {
        $clone = clone $this;
        $clone->elements[] = $element;
        return $clone;
    }

    public function isOccurring(string $event, DateTimeInterface $date): bool
    {
        foreach ($this->elements as $element) {
            if ($element->isOccurring($event, $date)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Returns occurrences at a *day granularity* (midnight, same timezone as $range->start()).
     *
     * @return list<DateTimeImmutable>
     */
    public function dates(string $event, DateRange $range, int $limit = 10000): array
    {
        if ($limit <= 0) {
            throw new InvalidArgumentException('Limit must be > 0.');
        }

        $tz = $range->start()->getTimezone();
        $cursor = $range->start()->setTimezone($tz)->setTime(0, 0, 0);
        $end = $range->end()->setTimezone($tz)->setTime(0, 0, 0);

        $out = [];
        while ($cursor <= $end) {
            if ($this->isOccurring($event, $cursor)) {
                $out[] = $cursor;
                if (count($out) >= $limit) {
                    break;
                }
            }

            $cursor = $cursor->add(new DateInterval('P1D'));
        }

        return $out;
    }

    public function nextOccurrence(string $event, DateTimeInterface $after, int $lookAheadDays = 3660): ?DateTimeImmutable
    {
        if ($lookAheadDays <= 0) {
            throw new InvalidArgumentException('lookAheadDays must be > 0.');
        }

        $afterImmutable = DateTimeImmutable::createFromInterface($after);
        $tz = $afterImmutable->getTimezone();
        $cursor = $afterImmutable->setTimezone($tz)->setTime(0, 0, 0)->add(new DateInterval('P1D'));
        $end = $cursor->add(new DateInterval('P' . $lookAheadDays . 'D'));

        while ($cursor <= $end) {
            if ($this->isOccurring($event, $cursor)) {
                return $cursor;
            }
            $cursor = $cursor->add(new DateInterval('P1D'));
        }

        return null;
    }
}
