import type { DateTime } from 'luxon'
import type { TemporalExpression } from '../temporalExpression.js'

export class MonthExpression implements TemporalExpression {
  constructor(private readonly month: number) {
    if (!Number.isInteger(month) || month < 1 || month > 12) {
      throw new Error('Month must be in range 1..12.')
    }
  }

  includes(date: DateTime): boolean {
    return date.month === this.month
  }
}
