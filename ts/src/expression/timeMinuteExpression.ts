import type { DateTime } from 'luxon'
import type { TemporalExpression } from '../temporalExpression.js'

export class TimeMinuteExpression implements TemporalExpression {
  constructor(private readonly minute: number) {
    if (!Number.isInteger(minute) || minute < 0 || minute > 59) {
      throw new Error('Minute must be in range 0..59.')
    }
  }

  includes(date: DateTime): boolean {
    return date.minute === this.minute
  }
}
