import { DateTime } from 'luxon'
import type { TemporalExpression } from '../temporalExpression.js'
import { IntersectionExpression } from '../expression/intersectionExpression.js'
import { UnionExpression } from '../expression/unionExpression.js'
import { FrequencyExpression } from '../expression/frequencyExpression.js'
import { DateUntilExpression } from '../expression/dateUntilExpression.js'
import { MonthExpression } from '../expression/monthExpression.js'
import { DayOfMonthExpression } from '../expression/dayOfMonthExpression.js'
import { DayOfYearExpression } from '../expression/dayOfYearExpression.js'
import { DayOfWeekExpression } from '../expression/dayOfWeekExpression.js'
import { NthWeekdayOfMonthExpression } from '../expression/nthWeekdayOfMonthExpression.js'
import { TimeHourExpression } from '../expression/timeHourExpression.js'
import { TimeMinuteExpression } from '../expression/timeMinuteExpression.js'
import { TimeSecondExpression } from '../expression/timeSecondExpression.js'
import { RecurrenceSet } from './recurrenceSet.js'
import { RRuleParser } from './ruleParser.js'
import { RRule } from './rule.js'

export class RRuleCompiler {
  compile(
    dtStart: DateTime,
    rrule: string,
    rDates: readonly DateTime[] = [],
    exDates: readonly DateTime[] = [],
  ): TemporalExpression {
    if (!dtStart.isValid) {
      throw new Error('DTSTART must be a valid Luxon DateTime.')
    }

    const rule = new RRuleParser().parse(rrule)

    if (rule.count !== null && rule.untilRaw !== null) {
      throw new Error('RRULE must not contain both COUNT and UNTIL.')
    }
    if (rule.count !== null && rule.count < 1) {
      throw new Error('RRULE COUNT must be a positive integer.')
    }

    let expr: TemporalExpression = new FrequencyExpression(dtStart, rule.freq, rule.interval)
    const filters: TemporalExpression[] = []

    if (rule.untilRaw !== null) {
      filters.push(new DateUntilExpression(parseUntil(rule.untilRaw, dtStart)))
    }

    if (rule.byMonth.length > 0) {
      filters.push(unionOfInts(rule.byMonth, (m) => new MonthExpression(m)))
    }

    if (rule.byMonthDay.length > 0) {
      filters.push(unionOfInts(rule.byMonthDay, (d) => new DayOfMonthExpression(d)))
    }

    if (rule.byYearDay.length > 0) {
      filters.push(unionOfInts(rule.byYearDay, (d) => new DayOfYearExpression(d)))
    }

    if (rule.byDay.length > 0) {
      filters.push(compileByDay(rule))
    }

    if (rule.byHour.length > 0) {
      filters.push(unionOfInts(rule.byHour, (h) => new TimeHourExpression(h)))
    }

    if (rule.byMinute.length > 0) {
      filters.push(unionOfInts(rule.byMinute, (m) => new TimeMinuteExpression(m)))
    }

    if (rule.bySecond.length > 0) {
      filters.push(unionOfInts(rule.bySecond, (s) => new TimeSecondExpression(s)))
    }

    if (filters.length > 0) {
      expr = new IntersectionExpression([expr, ...filters])
    }

    if (rule.count !== null) {
      const until = computeUntilForCount(dtStart, expr, rule)
      expr = new IntersectionExpression([expr, new DateUntilExpression(until)])
    }

    const precision =
      rule.byHour.length > 0 ||
      rule.byMinute.length > 0 ||
      rule.bySecond.length > 0 ||
      (dtStart.hour !== 0 || dtStart.minute !== 0 || dtStart.second !== 0)
        ? 'date-time'
        : 'date'

    return new RecurrenceSet(expr, rDates, exDates, precision)
  }
}

function unionOfInts(values: readonly number[], factory: (v: number) => TemporalExpression): TemporalExpression {
  const exprs = values.map(factory)
  if (exprs.length === 0) {
    throw new Error('Expected at least one expression.')
  }
  return exprs.length === 1 ? exprs[0]! : new UnionExpression(exprs)
}

function unionOfExpressions(exprs: readonly TemporalExpression[]): TemporalExpression {
  if (exprs.length === 0) {
    throw new Error('Expected at least one expression.')
  }
  return exprs.length === 1 ? exprs[0]! : new UnionExpression(exprs)
}

function compileByDay(rule: RRule): TemporalExpression {
  const hasOrdinal = rule.byDay.some((v) => /^[+-]?\d+/.test(v))

  if (hasOrdinal) {
    if (rule.freq !== 'MONTHLY') {
      throw new Error('Ordinal BYDAY is only supported for FREQ=MONTHLY.')
    }

    const exprs: TemporalExpression[] = []
    for (const v of rule.byDay) {
      const m = /^([+-]?\d+)?(SU|MO|TU|WE|TH|FR|SA)$/.exec(v)
      if (!m) {
        throw new Error(`Invalid BYDAY value: ${v}`)
      }

      const ord = m[1] ? Number.parseInt(m[1], 10) : null
      const weekdayToken = m[2]
      if (!weekdayToken) {
        throw new Error(`Invalid BYDAY weekday token: ${v}`)
      }
      const weekday = weekdayTokenToIso(weekdayToken)

      if (ord === null) {
        throw new Error('Mixed ordinal and non-ordinal BYDAY is not supported.')
      }

      exprs.push(new NthWeekdayOfMonthExpression(weekday, ord))
    }

    return unionOfExpressions(exprs)
  }

  const weekdays: number[] = []
  for (const v of rule.byDay) {
    const m = /^(SU|MO|TU|WE|TH|FR|SA)$/.exec(v)
    if (!m) {
      throw new Error(`Invalid BYDAY value: ${v}`)
    }
    const weekdayToken = m[1]
    if (!weekdayToken) {
      throw new Error(`Invalid BYDAY weekday token: ${v}`)
    }
    weekdays.push(weekdayTokenToIso(weekdayToken))
  }

  return new DayOfWeekExpression(weekdays)
}

function weekdayTokenToIso(token: string): number {
  switch (token) {
    case 'MO':
      return 1
    case 'TU':
      return 2
    case 'WE':
      return 3
    case 'TH':
      return 4
    case 'FR':
      return 5
    case 'SA':
      return 6
    case 'SU':
      return 7
    default:
      throw new Error(`Invalid weekday token: ${token}`)
  }
}

function parseUntil(until: string, dtStart: DateTime): DateTime {
  const u = until.trim()
  if (u.length === 0) {
    throw new Error('UNTIL must not be empty.')
  }

  const zone = dtStart.zoneName ?? 'UTC'

  // DATE
  if (!u.includes('T')) {
    const dt = DateTime.fromFormat(u, 'yyyyLLdd', { zone })
    if (!dt.isValid) {
      throw new Error(`Invalid UNTIL date: ${until}`)
    }
    return dt.set({ hour: 23, minute: 59, second: 59 })
  }

  // UTC DATE-TIME
  if (u.endsWith('Z')) {
    const dt = DateTime.fromFormat(u, "yyyyLLdd'T'HHmmss'Z'", { zone: 'UTC' })
    if (!dt.isValid) {
      throw new Error(`Invalid UNTIL UTC date-time: ${until}`)
    }
    return dt
  }

  // Local time
  const dt = DateTime.fromFormat(u, "yyyyLLdd'T'HHmmss", { zone })
  if (!dt.isValid) {
    throw new Error(`Invalid UNTIL local date-time: ${until}`)
  }
  return dt
}

function computeUntilForCount(dtStart: DateTime, exprWithoutCount: TemporalExpression, rule: RRule): DateTime {
  const count = rule.count
  if (count === null) {
    throw new Error('Expected COUNT to be set.')
  }
  if (count > 10000) {
    throw new Error('RRULE COUNT is too large for this compiler (max 10000).')
  }

  if (!exprWithoutCount.includes(dtStart)) {
    throw new Error('DTSTART does not match the RRULE filters; COUNT evaluation is undefined.')
  }

  const step = countScanStep(rule)
  let occurrences = 0
  let cursor = dtStart

  const maxIterations = 2_000_000
  const maxEnd = dtStart.plus({ years: 200 })

  for (let i = 0; i < maxIterations; i++) {
    if (exprWithoutCount.includes(cursor)) {
      occurrences++
      if (occurrences === count) {
        return cursor
      }
    }

    cursor = cursor.plus(step)
    if (cursor.toMillis() > maxEnd.toMillis()) {
      break
    }
  }

  throw new Error('Unable to evaluate RRULE COUNT within safety limits.')
}

function countScanStep(rule: RRule): { seconds?: number; minutes?: number; hours?: number; days?: number } {
  if (rule.bySecond.length > 0 || rule.freq === 'SECONDLY') {
    return { seconds: 1 }
  }

  if (rule.freq === 'MINUTELY' || rule.byMinute.length > 0) {
    return { minutes: 1 }
  }

  if (rule.freq === 'HOURLY' || rule.byHour.length > 0) {
    return { hours: 1 }
  }

  return { days: 1 }
}
