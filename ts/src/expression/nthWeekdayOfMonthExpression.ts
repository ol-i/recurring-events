import type { DateTime } from 'luxon'
import type { TemporalExpression } from '../temporalExpression.js'

// ISO weekday: Mon=1..Sun=7
export class NthWeekdayOfMonthExpression implements TemporalExpression {
  constructor(
    private readonly weekday: number,
    private readonly ordinal: number,
  ) {
    if (!Number.isInteger(weekday) || weekday < 1 || weekday > 7) {
      throw new Error('Weekday must be in range 1..7 (ISO).')
    }
    if (!Number.isInteger(ordinal) || ordinal === 0 || ordinal < -5 || ordinal > 5) {
      throw new Error('Ordinal must be in range -5..-1 or 1..5.')
    }
  }

  includes(date: DateTime): boolean {
    if (date.weekday !== this.weekday) {
      return false
    }

    const firstDay = date.startOf('month')
    const lastDay = date.endOf('month')

    if (this.ordinal > 0) {
      const firstWanted = firstDay.plus({ days: (7 + this.weekday - firstDay.weekday) % 7 })
      const target = firstWanted.plus({ days: (this.ordinal - 1) * 7 })
      return target.hasSame(date, 'day')
    }

    const lastWanted = lastDay.minus({ days: (7 + lastDay.weekday - this.weekday) % 7 })
    const target = lastWanted.minus({ days: (Math.abs(this.ordinal) - 1) * 7 })
    return target.hasSame(date, 'day')
  }
}
