<?php

declare(strict_types=1);

namespace RecurringEvents\Expression;

use DateTimeImmutable;
use DateTimeInterface;
use RecurringEvents\TemporalExpression;
use RecurringEvents\Util\DateUtil;
use InvalidArgumentException;

/**
 * Calendar-style frequency/interval expression.
 * Matches dates that fall exactly on every Nth unit from a start date.
 */
final class FrequencyExpression implements TemporalExpression
{
    public const SECONDLY = 'SECONDLY';
    public const MINUTELY = 'MINUTELY';
    public const HOURLY = 'HOURLY';
    public const DAILY = 'DAILY';
    public const WEEKLY = 'WEEKLY';
    public const MONTHLY = 'MONTHLY';
    public const YEARLY = 'YEARLY';

    private DateTimeImmutable $start;
    private string $frequency;
    private int $interval;

    public function __construct(DateTimeInterface $start, string $frequency, int $interval = 1)
    {
        $frequency = strtoupper($frequency);
        $allowed = [
            self::SECONDLY,
            self::MINUTELY,
            self::HOURLY,
            self::DAILY,
            self::WEEKLY,
            self::MONTHLY,
            self::YEARLY,
        ];

        if (!in_array($frequency, $allowed, true)) {
            throw new InvalidArgumentException('Invalid frequency argument.');
        }
        if ($interval < 1) {
            throw new InvalidArgumentException('Interval must be a positive integer.');
        }

        $this->start = DateTimeImmutable::createFromInterface($start);
        $this->frequency = $frequency;
        $this->interval = $interval;
    }

    public function includes(DateTimeInterface $date): bool
    {
        $d = DateTimeImmutable::createFromInterface($date);

        if ($d < $this->start) {
            return false;
        }

        $diff = match ($this->frequency) {
            self::YEARLY => DateUtil::yearDifference($this->start, $d),
            self::MONTHLY => DateUtil::monthDifference($this->start, $d),
            self::WEEKLY => DateUtil::weekDifference($this->start, $d),
            self::DAILY => DateUtil::dayDifference($this->start, $d),
            self::HOURLY => DateUtil::hourDifference($this->start, $d),
            self::MINUTELY => DateUtil::minuteDifference($this->start, $d),
            self::SECONDLY => DateUtil::secondDifference($this->start, $d),
            default => throw new InvalidArgumentException('Invalid frequency.'),
        };

        return $diff % $this->interval === 0;
    }
}
