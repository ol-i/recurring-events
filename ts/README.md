# recurring-events (TypeScript)

Recurring events core with a **Fowler-style Temporal Expression** API.

This package mirrors the PHP version in this repo (PHP namespace `RecurringEvents`): a small recurring-events core based on Martin Fowler’s “Recurring Events for Calendars” pattern language.

## Positioning (what this is / isn’t)

- **Primary API:** composable `TemporalExpression`s (predicates) with set operations (union/intersection/difference).
- **RFC 5545 support:** a minimal adapter that compiles a supported RRULE subset into an expression tree.
- If you mainly want an “expand RRULE into occurrences” engine, there are established libraries. See the repo research notes:
    - [`recurrence-packages-research.md`](../recurrence-packages-research.md)
    - [`fowler-temporal-expression-research.md`](../fowler-temporal-expression-research.md)

## Key concepts

- Core: composable `TemporalExpression`s (`includes(dt): boolean`)
- Adapter: minimal RFC 5545 RRULE compiler that produces an expression tree

Timezone note:
- This TypeScript version uses Luxon `DateTime` for timezone/DST correctness.

## Install (local)

- `npm install`

## Run tests

- `npm test`

## Run examples

- `node examples/rrule.mjs`
- `node examples/persist_rrule_json.mjs`

Note: examples import from `dist`, so run `npm run build` first.

## Quick example: Temporal Expressions

```ts
import { DateTime } from 'luxon'
import { IntersectionExpression, DayOfWeekExpression, TimeHourExpression } from 'recurring-events'

// Monday AND hour == 10
const expr = new IntersectionExpression([
    new DayOfWeekExpression(1),
    new TimeHourExpression(10),
])

const dt = DateTime.fromISO('2025-12-22T10:00:00', { zone: 'Europe/Berlin' })
console.log(expr.includes(dt)) // true
```

## Quick example: RRULE adapter

```ts
import { DateTime } from 'luxon'
import { RRuleCompiler } from 'recurring-events'

const dtStart = DateTime.fromISO('2025-01-01T09:00:00', { zone: 'Europe/Berlin' })
const expr = new RRuleCompiler().compile(dtStart, 'FREQ=DAILY;INTERVAL=2;COUNT=3')

console.log(expr.includes(DateTime.fromISO('2025-01-03T09:00:00', { zone: 'Europe/Berlin' }))) // true
```

## License

MIT – see [LICENSE](../LICENSE).
