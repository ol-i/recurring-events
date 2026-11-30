<?php

declare(strict_types=1);

use RecurringEvents\Rfc5545\RRuleCompiler;

require __DIR__ . '/../vendor/autoload.php';

$tz = new DateTimeZone('Europe/Berlin');
$dtStart = new DateTimeImmutable('2025-01-01 09:00:00', $tz);

$expr = (new RRuleCompiler())->compile(
    $dtStart,
    'FREQ=MINUTELY;BYSECOND=0,30;COUNT=3'
);

$candidates = [
    new DateTimeImmutable('2025-01-01 09:00:00', $tz),
    new DateTimeImmutable('2025-01-01 09:00:30', $tz),
    new DateTimeImmutable('2025-01-01 09:01:00', $tz),
    new DateTimeImmutable('2025-01-01 09:01:30', $tz),
];

echo "DTSTART: " . $dtStart->format(DATE_ATOM) . PHP_EOL;
echo "RRULE:   FREQ=MINUTELY;BYSECOND=0,30;COUNT=3" . PHP_EOL;
echo PHP_EOL;

foreach ($candidates as $dt) {
    echo $dt->format(DATE_ATOM) . ' => ' . ($expr->includes($dt) ? 'yes' : 'no') . PHP_EOL;
}
