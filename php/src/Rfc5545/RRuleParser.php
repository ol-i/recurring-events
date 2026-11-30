<?php

declare(strict_types=1);

namespace RecurringEvents\Rfc5545;

use InvalidArgumentException;

final class RRuleParser
{
    public function parse(string $rrule): RRule
    {
        $rrule = trim($rrule);
        if ($rrule === '') {
            throw new InvalidArgumentException('RRULE must not be empty.');
        }

        if (strtoupper(substr($rrule, 0, 6)) === 'RRULE:') {
            $rrule = substr($rrule, 6);
        }

        $parts = explode(';', $rrule);
        $kv = [];
        foreach ($parts as $part) {
            $part = trim($part);
            if ($part === '') {
                continue;
            }
            $eqPos = strpos($part, '=');
            if ($eqPos === false) {
                throw new InvalidArgumentException('Invalid RRULE part: ' . $part);
            }
            $name = strtoupper(trim(substr($part, 0, $eqPos)));
            $value = trim(substr($part, $eqPos + 1));
            $kv[$name] = $value;
        }

        if (!isset($kv['FREQ'])) {
            throw new InvalidArgumentException('RRULE must include FREQ.');
        }

        $rule = new RRule($kv['FREQ']);

        if (isset($kv['INTERVAL'])) {
            $rule->interval = max(1, (int) $kv['INTERVAL']);
        }
        if (isset($kv['UNTIL'])) {
            $rule->untilRaw = $kv['UNTIL'];
        }
        if (isset($kv['COUNT'])) {
            $rule->count = (int) $kv['COUNT'];
        }
        if (isset($kv['WKST'])) {
            $rule->wkst = strtoupper($kv['WKST']);
        }

        $rule->byMonth = self::parseIntList($kv['BYMONTH'] ?? null);
        $rule->byMonthDay = self::parseIntList($kv['BYMONTHDAY'] ?? null);
        $rule->byYearDay = self::parseIntList($kv['BYYEARDAY'] ?? null);
        $rule->byHour = self::parseIntList($kv['BYHOUR'] ?? null);
        $rule->byMinute = self::parseIntList($kv['BYMINUTE'] ?? null);
        $rule->bySecond = self::parseIntList($kv['BYSECOND'] ?? null);

        if (isset($kv['BYDAY'])) {
            $rule->byDay = self::parseStringList($kv['BYDAY']);
        }

        return $rule;
    }

    /** @return list<int> */
    private static function parseIntList(?string $value): array
    {
        if ($value === null || trim($value) === '') {
            return [];
        }

        $out = [];
        foreach (explode(',', $value) as $v) {
            $v = trim($v);
            if ($v === '') {
                continue;
            }
            $out[] = (int) $v;
        }
        return $out;
    }

    /** @return list<string> */
    private static function parseStringList(string $value): array
    {
        $out = [];
        foreach (explode(',', $value) as $v) {
            $v = strtoupper(trim($v));
            if ($v === '') {
                continue;
            }
            $out[] = $v;
        }
        return $out;
    }
}
