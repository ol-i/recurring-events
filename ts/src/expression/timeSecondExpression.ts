import type { DateTime } from 'luxon'
import type { TemporalExpression } from '../temporalExpression.js'

export class TimeSecondExpression implements TemporalExpression {
  constructor(private readonly second: number) {
    // RFC 5545 allows 0..60, but JS DateTime typically only has 0..59.
    if (!Number.isInteger(second) || second < 0 || second > 60) {
      throw new Error('Second must be in range 0..60.')
    }
  }

  includes(date: DateTime): boolean {
    return date.second === this.second
  }
}
