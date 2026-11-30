import type { DateTime } from 'luxon'
import type { TemporalExpression } from '../temporalExpression.js'
import { toDateKey, toDateTimeKey, type Precision } from '../util/dateUtil.js'

// Minimal recurrence set:
// (base OR RDATEs) AND NOT EXDATEs
export class RecurrenceSet implements TemporalExpression {
  private readonly rDates: ReadonlySet<string>
  private readonly exDates: ReadonlySet<string>
  private readonly precision: Precision

  constructor(
    private readonly base: TemporalExpression,
    rDates: readonly DateTime[] = [],
    exDates: readonly DateTime[] = [],
    precision: Precision = 'date',
  ) {
    this.precision = precision === 'date-time' ? 'date-time' : 'date'
    this.rDates = new Set(rDates.map((d) => (this.precision === 'date-time' ? toDateTimeKey(d) : toDateKey(d))))
    this.exDates = new Set(exDates.map((d) => (this.precision === 'date-time' ? toDateTimeKey(d) : toDateKey(d))))
  }

  includes(date: DateTime): boolean {
    const key = this.precision === 'date-time' ? toDateTimeKey(date) : toDateKey(date)

    if (this.exDates.has(key)) {
      return false
    }

    return this.base.includes(date) || this.rDates.has(key)
  }
}
