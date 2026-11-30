import { DateTime } from 'luxon'
import { describe, expect, test } from 'vitest'
import { RRuleCompiler } from '../src/rfc5545/ruleCompiler.js'

describe('RRuleCompiler', () => {
  test('daily interval and until', () => {
    const tz = 'Europe/Berlin'
    const dtStart = DateTime.fromISO('2025-01-01T09:00:00', { zone: tz })

    const expr = new RRuleCompiler().compile(dtStart, 'FREQ=DAILY;INTERVAL=2;UNTIL=20250106T080000Z')

    expect(expr.includes(DateTime.fromISO('2025-01-01T09:00:00', { zone: tz }))).toBe(true)
    expect(expr.includes(DateTime.fromISO('2025-01-02T09:00:00', { zone: tz }))).toBe(false)
    expect(expr.includes(DateTime.fromISO('2025-01-03T09:00:00', { zone: tz }))).toBe(true)
  })

  test('monthly ordinal BYDAY', () => {
    const tz = 'Europe/Berlin'
    const dtStart = DateTime.fromISO('2025-01-01T09:00:00', { zone: tz })

    const expr = new RRuleCompiler().compile(dtStart, 'FREQ=MONTHLY;BYDAY=1FR')

    expect(expr.includes(DateTime.fromISO('2025-01-03T09:00:00', { zone: tz }))).toBe(true)
    expect(expr.includes(DateTime.fromISO('2025-02-07T09:00:00', { zone: tz }))).toBe(true)
    expect(expr.includes(DateTime.fromISO('2025-02-14T09:00:00', { zone: tz }))).toBe(false)
  })

  test('COUNT limits occurrences', () => {
    const tz = 'Europe/Berlin'
    const dtStart = DateTime.fromISO('2025-01-01T09:00:00', { zone: tz })

    const expr = new RRuleCompiler().compile(dtStart, 'FREQ=DAILY;INTERVAL=2;COUNT=3')

    expect(expr.includes(DateTime.fromISO('2025-01-01T09:00:00', { zone: tz }))).toBe(true)
    expect(expr.includes(DateTime.fromISO('2025-01-03T09:00:00', { zone: tz }))).toBe(true)
    expect(expr.includes(DateTime.fromISO('2025-01-05T09:00:00', { zone: tz }))).toBe(true)
    expect(expr.includes(DateTime.fromISO('2025-01-07T09:00:00', { zone: tz }))).toBe(false)
  })

  test('COUNT and UNTIL together throws', () => {
    const tz = 'Europe/Berlin'
    const dtStart = DateTime.fromISO('2025-01-01T09:00:00', { zone: tz })

    expect(() => new RRuleCompiler().compile(dtStart, 'FREQ=DAILY;COUNT=3;UNTIL=20250106T080000Z')).toThrow()
  })

  test('BYSECOND with COUNT', () => {
    const tz = 'Europe/Berlin'
    const dtStart = DateTime.fromISO('2025-01-01T09:00:00', { zone: tz })

    const expr = new RRuleCompiler().compile(dtStart, 'FREQ=MINUTELY;BYSECOND=0,30;COUNT=3')

    expect(expr.includes(DateTime.fromISO('2025-01-01T09:00:00', { zone: tz }))).toBe(true)
    expect(expr.includes(DateTime.fromISO('2025-01-01T09:00:30', { zone: tz }))).toBe(true)
    expect(expr.includes(DateTime.fromISO('2025-01-01T09:01:00', { zone: tz }))).toBe(true)
    expect(expr.includes(DateTime.fromISO('2025-01-01T09:01:30', { zone: tz }))).toBe(false)
  })
})
