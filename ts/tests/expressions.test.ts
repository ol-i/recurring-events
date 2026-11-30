import { describe, it, expect } from 'vitest'
import { DateTime } from 'luxon'
import { DayOfMonthExpression } from '../src/expression/dayOfMonthExpression.js'
import { DayOfWeekExpression } from '../src/expression/dayOfWeekExpression.js'
import { DayOfYearExpression } from '../src/expression/dayOfYearExpression.js'
import { DateUntilExpression } from '../src/expression/dateUntilExpression.js'
import { DifferenceExpression } from '../src/expression/differenceExpression.js'
import { FrequencyExpression } from '../src/expression/frequencyExpression.js'
import { IntersectionExpression } from '../src/expression/intersectionExpression.js'
import { MonthExpression } from '../src/expression/monthExpression.js'
import { NthWeekdayOfMonthExpression } from '../src/expression/nthWeekdayOfMonthExpression.js'
import { TimeHourExpression } from '../src/expression/timeHourExpression.js'
import { TimeMinuteExpression } from '../src/expression/timeMinuteExpression.js'
import { TimeSecondExpression } from '../src/expression/timeSecondExpression.js'
import { UnionExpression } from '../src/expression/unionExpression.js'

const dt = (s: string) => DateTime.fromISO(s, { zone: 'Europe/Berlin' })

describe('DayOfMonthExpression', () => {
  it('matches positive days', () => {
    expect(new DayOfMonthExpression(1).includes(dt('2025-02-01T10:00:00'))).toBe(true)
    expect(new DayOfMonthExpression(2).includes(dt('2025-02-01T10:00:00'))).toBe(false)
  })

  it('matches negative days from end of month', () => {
    expect(new DayOfMonthExpression(-1).includes(dt('2025-02-28T10:00:00'))).toBe(true)
    expect(new DayOfMonthExpression(-2).includes(dt('2025-02-27T10:00:00'))).toBe(true)
    expect(new DayOfMonthExpression(-1).includes(dt('2024-02-29T10:00:00'))).toBe(true)
  })

  it('rejects invalid days', () => {
    expect(() => new DayOfMonthExpression(0)).toThrow()
    expect(() => new DayOfMonthExpression(32)).toThrow()
    expect(() => new DayOfMonthExpression(-32)).toThrow()
  })
})

describe('DayOfWeekExpression', () => {
  it('matches single and multiple ISO weekdays', () => {
    const monday = dt('2025-01-06T10:00:00')
    const tuesday = dt('2025-01-07T10:00:00')
    expect(new DayOfWeekExpression([1]).includes(monday)).toBe(true)
    expect(new DayOfWeekExpression([1]).includes(tuesday)).toBe(false)
    expect(new DayOfWeekExpression([2, 7]).includes(tuesday)).toBe(true)
  })

  it('rejects invalid input', () => {
    expect(() => new DayOfWeekExpression([])).toThrow()
    expect(() => new DayOfWeekExpression([0])).toThrow()
    expect(() => new DayOfWeekExpression([8])).toThrow()
  })
})

describe('DayOfYearExpression', () => {
  it('matches positive and negative days of year', () => {
    expect(new DayOfYearExpression(1).includes(dt('2025-01-01T00:00:00'))).toBe(true)
    expect(new DayOfYearExpression(-1).includes(dt('2025-12-31T23:59:59'))).toBe(true)
    expect(new DayOfYearExpression(366).includes(dt('2024-12-31T23:59:59'))).toBe(true)
    expect(new DayOfYearExpression(-1).includes(dt('2024-12-31T23:59:59'))).toBe(true)
  })

  it('rejects invalid days', () => {
    expect(() => new DayOfYearExpression(0)).toThrow()
    expect(() => new DayOfYearExpression(367)).toThrow()
  })
})

describe('DateUntilExpression', () => {
  it('is inclusive of the until date', () => {
    const until = dt('2025-01-02T00:00:00')
    expect(new DateUntilExpression(until).includes(until)).toBe(true)
    expect(new DateUntilExpression(until).includes(dt('2025-01-03T00:00:00'))).toBe(false)
  })
})

describe('MonthExpression', () => {
  it('matches the given month', () => {
    expect(new MonthExpression(4).includes(dt('2025-04-10T10:00:00'))).toBe(true)
    expect(new MonthExpression(4).includes(dt('2025-01-10T10:00:00'))).toBe(false)
  })

  it('rejects invalid months', () => {
    expect(() => new MonthExpression(0)).toThrow()
    expect(() => new MonthExpression(13)).toThrow()
  })
})

describe('TimeHourExpression', () => {
  it('matches the given hour', () => {
    expect(new TimeHourExpression(10).includes(dt('2025-01-01T10:15:00'))).toBe(true)
    expect(new TimeHourExpression(11).includes(dt('2025-01-01T10:15:00'))).toBe(false)
  })

  it('rejects invalid hours', () => {
    expect(() => new TimeHourExpression(24)).toThrow()
  })
})

describe('TimeMinuteExpression', () => {
  it('matches the given minute', () => {
    expect(new TimeMinuteExpression(15).includes(dt('2025-01-01T10:15:00'))).toBe(true)
    expect(new TimeMinuteExpression(16).includes(dt('2025-01-01T10:15:00'))).toBe(false)
  })

  it('rejects invalid minutes', () => {
    expect(() => new TimeMinuteExpression(60)).toThrow()
  })
})

describe('TimeSecondExpression', () => {
  it('matches the given second', () => {
    expect(new TimeSecondExpression(30).includes(dt('2025-01-01T10:15:30'))).toBe(true)
    expect(new TimeSecondExpression(31).includes(dt('2025-01-01T10:15:30'))).toBe(false)
  })

  it('rejects invalid seconds', () => {
    expect(() => new TimeSecondExpression(61)).toThrow()
  })
})

describe('NthWeekdayOfMonthExpression', () => {
  it('matches the second Monday of January 2025', () => {
    const expr = new NthWeekdayOfMonthExpression(1, 2)
    expect(expr.includes(dt('2025-01-13T10:00:00'))).toBe(true)
    expect(expr.includes(dt('2025-01-06T10:00:00'))).toBe(false)
  })

  it('matches the last Friday of February 2025', () => {
    const expr = new NthWeekdayOfMonthExpression(5, -1)
    expect(expr.includes(dt('2025-02-28T10:00:00'))).toBe(true)
    expect(expr.includes(dt('2025-02-21T10:00:00'))).toBe(false)
  })

  it('rejects invalid input', () => {
    expect(() => new NthWeekdayOfMonthExpression(0, 1)).toThrow()
    expect(() => new NthWeekdayOfMonthExpression(1, 0)).toThrow()
    expect(() => new NthWeekdayOfMonthExpression(1, 6)).toThrow()
  })
})

describe('FrequencyExpression', () => {
  it('matches daily intervals', () => {
    const start = dt('2025-01-01T10:00:00')
    const expr = new FrequencyExpression(start, 'DAILY', 2)
    expect(expr.includes(start)).toBe(true)
    expect(expr.includes(start.plus({ days: 1 }))).toBe(false)
    expect(expr.includes(start.plus({ days: 2 }))).toBe(true)
  })

  it('matches monthly intervals', () => {
    const start = dt('2025-01-15T10:00:00')
    const expr = new FrequencyExpression(start, 'MONTHLY', 3)
    expect(expr.includes(start)).toBe(true)
    expect(expr.includes(start.plus({ months: 2 }))).toBe(false)
    expect(expr.includes(start.plus({ months: 3 }))).toBe(true)
  })

  it('rejects dates before the start', () => {
    const start = dt('2025-01-01T10:00:00')
    expect(new FrequencyExpression(start, 'DAILY', 1).includes(start.minus({ days: 1 }))).toBe(false)
  })

  it('rejects invalid frequency or interval', () => {
    const start = dt('2025-01-01T10:00:00')
    expect(() => new FrequencyExpression(start, 'HOURLY2')).toThrow()
    expect(() => new FrequencyExpression(start, 'DAILY', 0)).toThrow()
  })
})

describe('Set expressions', () => {
  const monday = dt('2025-01-06T10:00:00')
  const tuesday = dt('2025-01-07T10:00:00')
  const mon = new DayOfWeekExpression([1])
  const tue = new DayOfWeekExpression([2])

  it('union matches if any expression matches', () => {
    const union = new UnionExpression([mon, tue])
    expect(union.includes(monday)).toBe(true)
    expect(union.includes(tuesday)).toBe(true)
    expect(union.includes(dt('2025-01-08T10:00:00'))).toBe(false)
  })

  it('intersection matches only if all expressions match', () => {
    const intersection = new IntersectionExpression([mon, tue])
    expect(intersection.includes(monday)).toBe(false)
    expect(new IntersectionExpression([mon]).includes(monday)).toBe(true)
  })

  it('difference matches if included and not excluded', () => {
    const diff = new DifferenceExpression(new DayOfWeekExpression([1, 2]), tue)
    expect(diff.includes(monday)).toBe(true)
    expect(diff.includes(tuesday)).toBe(false)
  })

  it('rejects empty union/intersection', () => {
    expect(() => new UnionExpression([])).toThrow()
    expect(() => new IntersectionExpression([])).toThrow()
  })
})
