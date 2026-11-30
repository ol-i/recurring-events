import type { DateTime } from 'luxon'

export interface TemporalExpression {
  includes(date: DateTime): boolean
}
