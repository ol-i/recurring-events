import type { DateTime } from 'luxon'
import type { TemporalExpression } from '../temporalExpression.js'

export class DayOfMonthExpression implements TemporalExpression {
  constructor(private readonly day: number) {
    if (!Number.isInteger(day) || day === 0 || day < -31 || day > 31) {
      throw new Error('Day of month must be in range -31..-1 or 1..31.')
    }
  }

  includes(date: DateTime): boolean {
    if (this.day > 0) {
      return date.day === this.day
    }

    // Negative means offset from end of month: -1 is last day
    const last = date.endOf('month').day
    const target = last + this.day + 1
    return date.day === target
  }
}
