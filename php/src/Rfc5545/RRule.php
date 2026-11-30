<?php

declare(strict_types=1);

namespace RecurringEvents\Rfc5545;

final class RRule
{
    public string $freq;
    public int $interval = 1;
    public ?string $untilRaw = null;
    public ?int $count = null;
    /** @var list<int> */
    public array $byMonth = [];
    /** @var list<int> */
    public array $byMonthDay = [];
    /** @var list<int> */
    public array $byYearDay = [];
    /** @var list<string> */
    public array $byDay = [];
    /** @var list<int> */
    public array $byHour = [];
    /** @var list<int> */
    public array $byMinute = [];
    /** @var list<int> */
    public array $bySecond = [];
    public string $wkst = 'MO';

    public function __construct(string $freq)
    {
        $this->freq = strtoupper($freq);
    }
}
