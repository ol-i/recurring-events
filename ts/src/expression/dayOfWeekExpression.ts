import type { DateTime } from 'luxon'
import type { TemporalExpression } from '../temporalExpression.js'

// ISO weekday: Mon=1..Sun=7
export class DayOfWeekExpression implements TemporalExpression {
  private readonly weekdays: readonly number[]

  constructor(weekdays: readonly number[]) {
    if (weekdays.length === 0) {
      throw new Error('Expected at least one weekday.')
    }
    for (const d of weekdays) {
      if (!Number.isInteger(d) || d < 1 || d > 7) {
        throw new Error('Weekday must be in range 1..7 (ISO).')
      }
    }
    this.weekdays = weekdays
  }

  includes(date: DateTime): boolean {
    return this.weekdays.includes(date.weekday)
  }
}
