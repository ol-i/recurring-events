import type { DateTime } from 'luxon'
import type { TemporalExpression } from '../temporalExpression.js'

export class DifferenceExpression implements TemporalExpression {
  constructor(
    private readonly includeExpr: TemporalExpression,
    private readonly excludeExpr: TemporalExpression,
  ) {}

  includes(date: DateTime): boolean {
    return this.includeExpr.includes(date) && !this.excludeExpr.includes(date)
  }
}
