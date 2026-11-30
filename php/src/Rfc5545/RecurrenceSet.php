<?php

declare(strict_types=1);

namespace RecurringEvents\Rfc5545;

use DateTimeInterface;
use RecurringEvents\TemporalExpression;
use RecurringEvents\Util\DateUtil;

/**
 * Minimal “recurrence set” helper:
 * (base expression OR RDATEs) AND NOT EXDATEs.
 */
final class RecurrenceSet implements TemporalExpression
{
    private TemporalExpression $base;

    /** @var array<string, true> */
    private array $rDates;

    /** @var array<string, true> */
    private array $exDates;

    /** @var 'date'|'date-time' */
    private string $precision;

    /**
     * @param iterable<DateTimeInterface> $rDates
     * @param iterable<DateTimeInterface> $exDates
     */
    public function __construct(TemporalExpression $base, iterable $rDates = [], iterable $exDates = [], string $precision = 'date')
    {
        $this->base = $base;
        $this->precision = $precision === 'date-time' ? 'date-time' : 'date';
        $this->rDates = self::toSet($rDates, $this->precision);
        $this->exDates = self::toSet($exDates, $this->precision);
    }

    public function includes(DateTimeInterface $date): bool
    {
        $key = $this->precision === 'date-time'
            ? DateUtil::toDateTimeKey($date)
            : DateUtil::toDateKey($date);

        if (isset($this->exDates[$key])) {
            return false;
        }

        return $this->base->includes($date) || isset($this->rDates[$key]);
    }

    /**
     * @param iterable<DateTimeInterface> $dates
     * @return array<string, true>
     */
    private static function toSet(iterable $dates, string $precision): array
    {
        $out = [];
        foreach ($dates as $date) {
            $key = $precision === 'date-time'
                ? DateUtil::toDateTimeKey($date)
                : DateUtil::toDateKey($date);
            $out[$key] = true;
        }
        return $out;
    }
}

