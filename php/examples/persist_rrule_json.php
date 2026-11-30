<?php

declare(strict_types=1);

use RecurringEvents\Rfc5545\RRuleCompiler;

require __DIR__ . '/../vendor/autoload.php';

// Minimal persistence demo:
// Persist DTSTART + TZID + RRULE + (optional) RDATE/EXDATE as JSON, then load and compile.

$payload = [
    'tzid' => 'Europe/Berlin',
    'dtStart' => '2025-01-01T09:00:00',
    'rrule' => 'FREQ=DAILY;COUNT=5',
    'rDates' => [
        '2025-01-10T09:00:00',
    ],
    'exDates' => [
        '2025-01-03T09:00:00',
    ],
];

$json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
if ($json === false) {
    throw new RuntimeException('Unable to encode JSON payload.');
}

$tmpPath = rtrim(sys_get_temp_dir(), '/\\') . '/recurring-events-rule.json';
file_put_contents($tmpPath, $json);

$loaded = json_decode((string) file_get_contents($tmpPath), true);
if (!is_array($loaded)) {
    throw new RuntimeException('Unable to decode JSON payload.');
}

$tzid = (string) ($loaded['tzid'] ?? 'UTC');
$tz = new DateTimeZone($tzid);

$dtStartRaw = (string) ($loaded['dtStart'] ?? '');
$rrule = (string) ($loaded['rrule'] ?? '');

$dtStart = new DateTimeImmutable($dtStartRaw, $tz);

$rDates = [];
foreach (($loaded['rDates'] ?? []) as $v) {
    $rDates[] = new DateTimeImmutable((string) $v, $tz);
}

$exDates = [];
foreach (($loaded['exDates'] ?? []) as $v) {
    $exDates[] = new DateTimeImmutable((string) $v, $tz);
}

$expr = (new RRuleCompiler())->compile($dtStart, $rrule, $rDates, $exDates);

$candidates = [
    new DateTimeImmutable('2025-01-01 09:00:00', $tz),
    new DateTimeImmutable('2025-01-02 09:00:00', $tz),
    new DateTimeImmutable('2025-01-03 09:00:00', $tz),
    new DateTimeImmutable('2025-01-04 09:00:00', $tz),
    new DateTimeImmutable('2025-01-05 09:00:00', $tz),
    new DateTimeImmutable('2025-01-10 09:00:00', $tz),
];

echo "Persisted JSON: " . $tmpPath . PHP_EOL;
echo "TZID:          " . $tzid . PHP_EOL;
echo "DTSTART:       " . $dtStart->format(DateTimeImmutable::ATOM) . PHP_EOL;
echo "RRULE:         " . $rrule . PHP_EOL;
echo "EXDATE:        " . implode(', ', array_map(fn (DateTimeImmutable $d) => $d->format(DateTimeImmutable::ATOM), $exDates)) . PHP_EOL;
echo "RDATE:         " . implode(', ', array_map(fn (DateTimeImmutable $d) => $d->format(DateTimeImmutable::ATOM), $rDates)) . PHP_EOL;
echo PHP_EOL;

foreach ($candidates as $dt) {
    $included = $expr->includes($dt) ? 'yes' : 'no';
    echo $dt->format(DateTimeImmutable::ATOM) . " => " . $included . PHP_EOL;
}
