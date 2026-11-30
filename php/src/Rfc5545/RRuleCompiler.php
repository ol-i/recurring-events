<?php

declare(strict_types=1);

namespace RecurringEvents\Rfc5545;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use DateInterval;
use RecurringEvents\Expression\DayOfMonthExpression;
use RecurringEvents\Expression\DayOfWeekExpression;
use RecurringEvents\Expression\DayOfYearExpression;
use RecurringEvents\Expression\DateUntilExpression;
use RecurringEvents\Expression\FrequencyExpression;
use RecurringEvents\Expression\IntersectionExpression;
use RecurringEvents\Expression\MonthExpression;
use RecurringEvents\Expression\NthWeekdayOfMonthExpression;
use RecurringEvents\Expression\TimeHourExpression;
use RecurringEvents\Expression\TimeMinuteExpression;
use RecurringEvents\Expression\TimeSecondExpression;
use RecurringEvents\Expression\UnionExpression;
use RecurringEvents\TemporalExpression;
use InvalidArgumentException;

/**
 * Minimal RFC 5545 RRULE -> TemporalExpression compiler.
 * Supported: FREQ, INTERVAL, UNTIL, COUNT, BYMONTH, BYMONTHDAY, BYYEARDAY, BYDAY, BYHOUR, BYMINUTE, BYSECOND.
 * Not supported (throws): BYSETPOS, BYWEEKNO.
 */
final class RRuleCompiler
{
    public function compile(
        DateTimeInterface $dtStart,
        string $rrule,
        iterable $rDates = [],
        iterable $exDates = [],
    ): TemporalExpression {
        $rule = (new RRuleParser())->parse($rrule);

        if ($rule->count !== null && $rule->untilRaw !== null) {
            // RFC 5545: COUNT and UNTIL MUST NOT occur together in the same RRULE.
            throw new InvalidArgumentException('RRULE must not contain both COUNT and UNTIL.');
        }

        if ($rule->count !== null && $rule->count < 1) {
            throw new InvalidArgumentException('RRULE COUNT must be a positive integer.');
        }

        $expr = new FrequencyExpression($dtStart, $rule->freq, $rule->interval);

        $filters = [];

        if ($rule->untilRaw !== null) {
            $filters[] = new DateUntilExpression($this->parseUntil($rule->untilRaw, $dtStart));
        }

        if ($rule->byMonth !== []) {
            $filters[] = $this->unionOfInts($rule->byMonth, fn (int $m) => new MonthExpression($m));
        }

        if ($rule->byMonthDay !== []) {
            $filters[] = $this->unionOfInts($rule->byMonthDay, fn (int $d) => new DayOfMonthExpression($d));
        }

        if ($rule->byYearDay !== []) {
            $filters[] = $this->unionOfInts($rule->byYearDay, fn (int $d) => new DayOfYearExpression($d));
        }

        if ($rule->byDay !== []) {
            $filters[] = $this->compileByDay($rule);
        }

        if ($rule->byHour !== []) {
            $filters[] = $this->unionOfInts($rule->byHour, fn (int $h) => new TimeHourExpression($h));
        }

        if ($rule->byMinute !== []) {
            $filters[] = $this->unionOfInts($rule->byMinute, fn (int $m) => new TimeMinuteExpression($m));
        }

        if ($rule->bySecond !== []) {
            $filters[] = $this->unionOfInts($rule->bySecond, fn (int $s) => new TimeSecondExpression($s));
        }

        if ($filters !== []) {
            $expr = new IntersectionExpression(array_merge([$expr], $filters));
        }

        if ($rule->count !== null) {
            $until = $this->computeUntilForCount($dtStart, $expr, $rule);
            $expr = new IntersectionExpression([
                $expr,
                new DateUntilExpression($until),
            ]);
        }

        $precision = ($rule->byHour !== [] || $rule->byMinute !== [] || $rule->bySecond !== [] || $this->hasTimeComponent($dtStart))
            ? 'date-time'
            : 'date';

        return new RecurrenceSet($expr, $rDates, $exDates, $precision);
    }

    private function computeUntilForCount(DateTimeInterface $dtStart, TemporalExpression $exprWithoutCount, RRule $rule): DateTimeImmutable
    {
        $count = $rule->count;
        if ($count === null) {
            throw new InvalidArgumentException('Expected COUNT to be set.');
        }

        // Safety cap to prevent runaway iteration.
        if ($count > 10000) {
            throw new InvalidArgumentException('RRULE COUNT is too large for this compiler (max 10000).');
        }

        $start = DateTimeImmutable::createFromInterface($dtStart);

        // RFC 5545 says DTSTART counts as the first occurrence; in practice DTSTART should
        // be synchronized with the rule, otherwise the set is undefined. We enforce sync.
        if (!$exprWithoutCount->includes($start)) {
            throw new InvalidArgumentException('DTSTART does not match the RRULE filters; COUNT evaluation is undefined.');
        }

        $step = $this->countScanStep($rule);

        $occurrences = 0;
        $cursor = $start;

        // Hard guardrails: limit iterations and time horizon.
        $maxIterations = 2_000_000;
        $maxEnd = $start->add(new DateInterval('P200Y'));

        for ($i = 0; $i < $maxIterations; $i++) {
            if ($exprWithoutCount->includes($cursor)) {
                $occurrences++;
                if ($occurrences === $count) {
                    return $cursor;
                }
            }

            $cursor = $cursor->add($step);
            if ($cursor > $maxEnd) {
                break;
            }
        }

        throw new InvalidArgumentException('Unable to evaluate RRULE COUNT within safety limits.');
    }

    private function countScanStep(RRule $rule): DateInterval
    {
        // Choose a step small enough to not skip potential occurrences.
        // This remains a pragmatic implementation (not a full RFC expansion engine).
        if ($rule->bySecond !== []) {
            return new DateInterval('PT1S');
        }

        if ($rule->freq === FrequencyExpression::SECONDLY) {
            return new DateInterval('PT1S');
        }

        if ($rule->freq === FrequencyExpression::MINUTELY || $rule->byMinute !== []) {
            return new DateInterval('PT1M');
        }

        if ($rule->freq === FrequencyExpression::HOURLY || $rule->byHour !== []) {
            return new DateInterval('PT1H');
        }

        // For daily/weekly/monthly/yearly, day stepping is sufficient for this library's
        // current supported rule parts.
        return new DateInterval('P1D');
    }

    private function parseUntil(string $until, DateTimeInterface $dtStart): DateTimeImmutable
    {
        $until = trim($until);
        if ($until === '') {
            throw new InvalidArgumentException('UNTIL must not be empty.');
        }

        $startTz = $dtStart->getTimezone() ?? new DateTimeZone('UTC');

        // DATE
        if (strpos($until, 'T') === false) {
            $dt = DateTimeImmutable::createFromFormat('Ymd', $until, $startTz);
            if ($dt === false) {
                throw new InvalidArgumentException('Invalid UNTIL date: ' . $until);
            }
            // Inclusive bound for dates.
            return $dt->setTime(23, 59, 59);
        }

        // DATE-TIME, usually UTC with trailing Z.
        if (str_ends_with($until, 'Z')) {
            $dt = DateTimeImmutable::createFromFormat('Ymd\\THis\\Z', $until, new DateTimeZone('UTC'));
            if ($dt === false) {
                throw new InvalidArgumentException('Invalid UNTIL UTC date-time: ' . $until);
            }
            return $dt;
        }

        // Local time (floating/local DTSTART)
        $dt = DateTimeImmutable::createFromFormat('Ymd\\THis', $until, $startTz);
        if ($dt === false) {
            throw new InvalidArgumentException('Invalid UNTIL local date-time: ' . $until);
        }
        return $dt;
    }

    private function hasTimeComponent(DateTimeInterface $dt): bool
    {
        return $dt->format('His') !== '000000';
    }

    private function compileByDay(RRule $rule): TemporalExpression
    {
        $hasOrdinal = false;
        foreach ($rule->byDay as $v) {
            if (preg_match('/^[+-]?\\d+/', $v) === 1) {
                $hasOrdinal = true;
                break;
            }
        }

        if ($hasOrdinal) {
            if ($rule->freq !== FrequencyExpression::MONTHLY) {
                throw new InvalidArgumentException('Ordinal BYDAY is only supported for FREQ=MONTHLY.');
            }

            $exprs = [];
            foreach ($rule->byDay as $v) {
                if (!preg_match('/^([+-]?\\d+)?(SU|MO|TU|WE|TH|FR|SA)$/', $v, $m)) {
                    throw new InvalidArgumentException('Invalid BYDAY value: ' . $v);
                }
                $ord = isset($m[1]) && $m[1] !== '' ? (int) $m[1] : null;
                $weekday = $this->weekdayTokenToIso($m[2]);

                if ($ord === null) {
                    throw new InvalidArgumentException('Mixed ordinal and non-ordinal BYDAY is not supported.');
                }

                $exprs[] = new NthWeekdayOfMonthExpression($weekday, $ord);
            }

            return $this->unionOfExpressions($exprs);
        }

        $weekdays = [];
        foreach ($rule->byDay as $v) {
            if (!preg_match('/^(SU|MO|TU|WE|TH|FR|SA)$/', $v, $m)) {
                throw new InvalidArgumentException('Invalid BYDAY value: ' . $v);
            }
            $weekdays[] = $this->weekdayTokenToIso($m[1]);
        }

        return new DayOfWeekExpression($weekdays);
    }

    private function weekdayTokenToIso(string $token): int
    {
        return match ($token) {
            'MO' => 1,
            'TU' => 2,
            'WE' => 3,
            'TH' => 4,
            'FR' => 5,
            'SA' => 6,
            'SU' => 7,
            default => throw new InvalidArgumentException('Invalid weekday token: ' . $token),
        };
    }

    /** @param list<int> $values */
    private function unionOfInts(array $values, callable $factory): TemporalExpression
    {
        $exprs = [];
        foreach ($values as $v) {
            $exprs[] = $factory($v);
        }
        return $this->unionOfExpressions($exprs);
    }

    /** @param list<TemporalExpression> $exprs */
    private function unionOfExpressions(array $exprs): TemporalExpression
    {
        if ($exprs === []) {
            throw new InvalidArgumentException('Expected at least one expression.');
        }
        if (count($exprs) === 1) {
            return $exprs[0];
        }
        return new UnionExpression($exprs);
    }
}
