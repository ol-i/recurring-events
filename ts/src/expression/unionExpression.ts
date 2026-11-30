import type { DateTime } from 'luxon'
import type { TemporalExpression } from '../temporalExpression.js'

export class UnionExpression implements TemporalExpression {
  constructor(private readonly expressions: readonly TemporalExpression[]) {
    if (expressions.length === 0) {
      throw new Error('Expected at least one expression.')
    }
  }

  includes(date: DateTime): boolean {
    return this.expressions.some((e) => e.includes(date))
  }
}
