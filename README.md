# Recurring Events (Fowler-style)

This repo contains a recurring-events implementation based on Martin Fowler's "Recurring Events for Calendars" pattern language:

- **PHP library:** [`php/`](./php) (package `recurring-events/recurring-events`, namespace `RecurringEvents`)
- **TypeScript library:** [`ts/`](./ts) (package `recurring-events`)

Core idea: represent recurrence rules as composable **Temporal Expressions** (`includes(date)` predicates) with set operations (union/intersection/difference).

## RFC 5545 (iCalendar) Bridge

The **RFC 5545 adapter** compiles a supported RRULE subset (plus RDATE/EXDATE) into the expression tree, so iCalendar recurrence rules can be evaluated with the same predicate-based core. See the [PHP README](./php/README.md#rfc-5545-adapter-compile-rrule---temporalexpression) for the supported RRULE fields and semantics.

Project meta:
- [`CONTRIBUTING.md`](./CONTRIBUTING.md)
- [`CHANGELOG.md`](./CHANGELOG.md)

## VS Code Dev Container

If you do not have PHP or Node.js installed locally, open the repository in a
[VS Code Dev Container](https://code.visualstudio.com/docs/devcontainers/containers).
The container (PHP 8.3 + Node.js 20) installs the Composer and npm
dependencies and runs both test suites on first start.

## License

MIT – see [LICENSE](./LICENSE).
