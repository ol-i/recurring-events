<?php

declare(strict_types=1);

use RecurringEvents\Rfc5545\RRuleCompiler;

require __DIR__ . '/../vendor/autoload.php';

$tz = new \DateTimeZone('Europe/Berlin');

$dtStart = new \DateTimeImmutable('2025-01-01 09:00:00', $tz);
$rrule = 'FREQ=DAILY;INTERVAL=2;UNTIL=20250106T080000Z';

$expr = (new RRuleCompiler())->compile($dtStart, $rrule);

$candidates = [
    new \DateTimeImmutable('2025-01-01 09:00:00', $tz),
    new \DateTimeImmutable('2025-01-02 09:00:00', $tz),
    new \DateTimeImmutable('2025-01-03 09:00:00', $tz),
    new \DateTimeImmutable('2025-01-05 09:00:00', $tz),
];

echo "DTSTART: " . $dtStart->format(\DateTimeImmutable::ATOM) . PHP_EOL;
echo "RRULE:   " . $rrule . PHP_EOL;
echo PHP_EOL;

foreach ($candidates as $dt) {
    $included = $expr->includes($dt) ? 'yes' : 'no';
    echo $dt->format(\DateTimeImmutable::ATOM) . " => " . $included . PHP_EOL;
}
