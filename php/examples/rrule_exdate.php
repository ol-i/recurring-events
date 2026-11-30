<?php

declare(strict_types=1);

use RecurringEvents\Rfc5545\RRuleCompiler;

require __DIR__ . '/../vendor/autoload.php';

$tz = new \DateTimeZone('Europe/Berlin');

$dtStart = new \DateTimeImmutable('2025-01-01 09:00:00', $tz);
$rrule = 'FREQ=DAILY;COUNT=5';

$exDates = [
    // Exclude the 3rd occurrence
    new \DateTimeImmutable('2025-01-03 09:00:00', $tz),
];

$rDates = [
    // Add an extra occurrence outside the RRULE
    new \DateTimeImmutable('2025-01-10 09:00:00', $tz),
];

$expr = (new RRuleCompiler())->compile($dtStart, $rrule, $rDates, $exDates);

$candidates = [
    new \DateTimeImmutable('2025-01-01 09:00:00', $tz),
    new \DateTimeImmutable('2025-01-02 09:00:00', $tz),
    new \DateTimeImmutable('2025-01-03 09:00:00', $tz),
    new \DateTimeImmutable('2025-01-04 09:00:00', $tz),
    new \DateTimeImmutable('2025-01-05 09:00:00', $tz),
    new \DateTimeImmutable('2025-01-06 09:00:00', $tz),
    new \DateTimeImmutable('2025-01-10 09:00:00', $tz),
];

echo "DTSTART: " . $dtStart->format(\DateTimeImmutable::ATOM) . PHP_EOL;
echo "RRULE:   " . $rrule . PHP_EOL;
echo "EXDATE:  2025-01-03T09:00:00" . PHP_EOL;
echo "RDATE:   2025-01-10T09:00:00" . PHP_EOL;
echo PHP_EOL;

foreach ($candidates as $dt) {
    $included = $expr->includes($dt) ? 'yes' : 'no';
    echo $dt->format(\DateTimeImmutable::ATOM) . " => " . $included . PHP_EOL;
}
