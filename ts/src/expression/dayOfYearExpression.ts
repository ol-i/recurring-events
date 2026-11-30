import type { DateTime } from 'luxon'
import type { TemporalExpression } from '../temporalExpression.js'

export class DayOfYearExpression implements TemporalExpression {
  constructor(private readonly dayOfYear: number) {
    if (!Number.isInteger(dayOfYear) || dayOfYear === 0 || dayOfYear < -366 || dayOfYear > 366) {
      throw new Error('Day of year must be in range -366..-1 or 1..366.')
    }
  }

  includes(date: DateTime): boolean {
    const doy = date.ordinal

    if (this.dayOfYear > 0) {
      return doy === this.dayOfYear
    }

    const daysInYear = date.endOf('year').ordinal
    const target = daysInYear + this.dayOfYear + 1
    return doy === target
  }
}
