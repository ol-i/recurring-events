import type { DateTime } from 'luxon'
import type { TemporalExpression } from '../temporalExpression.js'
import {
  dayDifference,
  hourDifference,
  minuteDifference,
  monthDifference,
  secondDifference,
  weekDifference,
  yearDifference,
} from '../util/dateUtil.js'

export type Frequency =
  | 'SECONDLY'
  | 'MINUTELY'
  | 'HOURLY'
  | 'DAILY'
  | 'WEEKLY'
  | 'MONTHLY'
  | 'YEARLY'

export class FrequencyExpression implements TemporalExpression {
  static readonly SECONDLY: Frequency = 'SECONDLY'
  static readonly MINUTELY: Frequency = 'MINUTELY'
  static readonly HOURLY: Frequency = 'HOURLY'
  static readonly DAILY: Frequency = 'DAILY'
  static readonly WEEKLY: Frequency = 'WEEKLY'
  static readonly MONTHLY: Frequency = 'MONTHLY'
  static readonly YEARLY: Frequency = 'YEARLY'

  private readonly start: DateTime
  private readonly frequency: Frequency
  private readonly interval: number

  constructor(start: DateTime, frequency: string, interval = 1) {
    const f = frequency.toUpperCase() as Frequency
    const allowed: readonly Frequency[] = [
      'SECONDLY',
      'MINUTELY',
      'HOURLY',
      'DAILY',
      'WEEKLY',
      'MONTHLY',
      'YEARLY',
    ]

    if (!allowed.includes(f)) {
      throw new Error('Invalid frequency argument.')
    }
    if (!Number.isInteger(interval) || interval < 1) {
      throw new Error('Interval must be a positive integer.')
    }

    this.start = start
    this.frequency = f
    this.interval = interval
  }

  includes(date: DateTime): boolean {
    if (date.toMillis() < this.start.toMillis()) {
      return false
    }

    const diff = (() => {
      switch (this.frequency) {
        case 'YEARLY':
          return yearDifference(this.start, date)
        case 'MONTHLY':
          return monthDifference(this.start, date)
        case 'WEEKLY':
          return weekDifference(this.start, date)
        case 'DAILY':
          return dayDifference(this.start, date)
        case 'HOURLY':
          return hourDifference(this.start, date)
        case 'MINUTELY':
          return minuteDifference(this.start, date)
        case 'SECONDLY':
          return secondDifference(this.start, date)
      }
    })()

    return diff % this.interval === 0
  }
}
