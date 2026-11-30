# recurring-events/recurring-events (PHP)

Recurring events and schedules with a **Fowler-style Temporal Expression core**.

This package provides a small recurring-events core based on Martin Fowler’s “Recurring Events for Calendars” pattern language:

- `Schedule` facade (`isOccurring()`, `dates()`, `nextOccurrence()`)
- `TemporalExpression` interface (`includes(DateTimeInterface $date): bool`)
- Simple expressions and set expressions (union / intersection / difference)
- A minimal RFC 5545-style “recurrence set” helper (RRULE-ish base expression + RDATE - EXDATE)

This library intentionally keeps the RFC 5545/iCalendar surface area small: the core is Fowler-style temporal expressions, and the RFC layer is an adapter that compiles a supported RRULE subset into an expression tree.

## Positioning (what this is / isn’t)

- **Primary API:** Temporal Expressions (predicates) + set composition. You can model complex schedules without enumerating occurrences.
- **RFC 5545 support:** the RFC layer is an adapter/compiler, not a full iCalendar engine.
- If you mainly want an “expand RRULE into a list of occurrences” engine, there are mature libraries in the ecosystem. See the repo research notes:
    - [`recurrence-packages-research.md`](../recurrence-packages-research.md)
    - [`fowler-temporal-expression-research.md`](../fowler-temporal-expression-research.md)

## Install (local)

From this folder:

- `composer install`

## Key concepts

- `TemporalExpression`: answers “does this include this date/time?” via `includes(DateTimeInterface $date): bool`.
- Expressions are immutable and composable:
    - Set operations: `UnionExpression` (OR), `IntersectionExpression` (AND), `DifferenceExpression` (A AND NOT B)
    - Common building blocks: day-of-week/month/year, month ranges, time-of-day ranges, nth weekday of month, etc.
- `Schedule`: a small façade that maps an event key (string) to expressions via `ScheduleElement`.

Timezone note:
- All checks use the timezone of the `DateTimeInterface` you pass in.
- `Schedule::dates()` and `Schedule::nextOccurrence()` operate at *day granularity* (midnight in the queried timezone). If you need time-of-day occurrences, query expressions directly or use the RFC adapter with `BYHOUR`/`BYMINUTE`.

## Run tests

- `composer test`

## Run a tiny example

- `php examples/rrule.php`
- `php examples/rrule_exdate.php`
- `php examples/rrule_bysecond.php`
- `php examples/persist_rrule_json.php`

## Quick example

```php
use RecurringEvents\DateRange;
use RecurringEvents\Schedule;
use RecurringEvents\ScheduleElement;
use RecurringEvents\Expression\NthWeekdayOfMonthExpression;

$schedule = new Schedule([
    new ScheduleElement('street-cleaning', new NthWeekdayOfMonthExpression(1, 1)), // 1st Monday
    new ScheduleElement('street-cleaning', new NthWeekdayOfMonthExpression(1, 3)), // 3rd Monday
]);

$range = new DateRange(
    new DateTimeImmutable('2026-04-01', new DateTimeZone('UTC')),
    new DateTimeImmutable('2026-04-30', new DateTimeZone('UTC'))
);

$occurrences = $schedule->dates('street-cleaning', $range);
```

## Example: composing expressions (AND/OR/NOT)

```php
use DateTimeImmutable;
use DateTimeZone;
use RecurringEvents\Expression\DayOfWeekRangeExpression;
use RecurringEvents\Expression\HourRangeExpression;
use RecurringEvents\Expression\IntersectionExpression;

$tz = new DateTimeZone('Europe/Berlin');

// Weekdays (Mon..Fri) AND business hours (09:00..17:59)
$businessTime = new IntersectionExpression([
        new DayOfWeekRangeExpression(1, 5),
        new HourRangeExpression(9, 17),
]);

$d1 = new DateTimeImmutable('2025-12-22 10:00:00', $tz); // Mon
$d2 = new DateTimeImmutable('2025-12-22 20:00:00', $tz); // Mon

var_dump($businessTime->includes($d1)); // true
var_dump($businessTime->includes($d2)); // false
```

## RFC 5545 adapter: compile RRULE -> TemporalExpression

The adapter compiles a supported RRULE subset into a `TemporalExpression`, then wraps it in a `RecurrenceSet` to apply RDATE/EXDATE semantics.

```php
use DateTimeImmutable;
use DateTimeZone;
use RecurringEvents\Rfc5545\RRuleCompiler;

$tz = new DateTimeZone('Europe/Berlin');
$dtStart = new DateTimeImmutable('2025-01-01 09:00:00', $tz);

$expr = (new RRuleCompiler())->compile(
        $dtStart,
        'FREQ=DAILY;INTERVAL=2;UNTIL=20250106T080000Z'
);

var_dump($expr->includes(new DateTimeImmutable('2025-01-03 09:00:00', $tz))); // true
var_dump($expr->includes(new DateTimeImmutable('2025-01-02 09:00:00', $tz))); // false
```

### Supported RRULE fields (current)

- `FREQ` (required): `SECONDLY`, `MINUTELY`, `HOURLY`, `DAILY`, `WEEKLY`, `MONTHLY`, `YEARLY`
- `INTERVAL`
- `UNTIL` (date or date-time, including UTC `...Z`)
- `COUNT` (with safety limits)
- `BYMONTH`, `BYMONTHDAY`, `BYYEARDAY`
- `BYDAY`:
    - non-ordinal weekday lists like `BYDAY=MO,WE,FR`
    - ordinal BYDAY for monthly rules like `FREQ=MONTHLY;BYDAY=1FR` (uses `NthWeekdayOfMonthExpression`)
- `BYHOUR`, `BYMINUTE`, `BYSECOND`

### Not supported / limitations

- `COUNT` is supported, but evaluated via a safe bounded scan (max `COUNT=10000`) and requires `DTSTART` to match the rule filters.
- `COUNT` and `UNTIL` together are rejected (per RFC 5545).
- `BYSETPOS`, `BYWEEKNO` are not implemented.
- The compiler is designed as a *minimal* adapter: it does not try to fully emulate every RFC 5545 edge-case.

### Precision (date vs date-time)

`RecurrenceSet` can operate either at `date` precision (`Y-m-d`) or `date-time` precision (`Y-m-dTH:i:sZ` in UTC). The RRULE compiler automatically chooses `date-time` precision when:

- `DTSTART` has a non-midnight time, or
- the rule uses `BYHOUR`/`BYMINUTE`/`BYSECOND`.


## License

MIT – see [LICENSE](../LICENSE).
