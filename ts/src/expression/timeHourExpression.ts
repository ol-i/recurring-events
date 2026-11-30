import type { DateTime } from 'luxon'
import type { TemporalExpression } from '../temporalExpression.js'

export class TimeHourExpression implements TemporalExpression {
  constructor(private readonly hour: number) {
    if (!Number.isInteger(hour) || hour < 0 || hour > 23) {
      throw new Error('Hour must be in range 0..23.')
    }
  }

  includes(date: DateTime): boolean {
    return date.hour === this.hour
  }
}
