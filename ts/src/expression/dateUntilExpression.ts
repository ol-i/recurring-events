import type { DateTime } from 'luxon'
import type { TemporalExpression } from '../temporalExpression.js'

export class DateUntilExpression implements TemporalExpression {
  constructor(private readonly until: DateTime) {}

  includes(date: DateTime): boolean {
    return date.toMillis() <= this.until.toMillis()
  }
}
