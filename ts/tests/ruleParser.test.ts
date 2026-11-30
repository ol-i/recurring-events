import { describe, it, expect } from 'vitest'
import { RRuleParser } from '../src/rfc5545/ruleParser.js'

const parser = new RRuleParser()

describe('RRuleParser', () => {
  it('parses a minimal daily rule', () => {
    const rule = parser.parse('FREQ=DAILY')
    expect(rule.freq).toBe('DAILY')
    expect(rule.interval).toBe(1)
    expect(rule.count).toBeNull()
    expect(rule.untilRaw).toBeNull()
  })

  it('strips the RRULE: prefix', () => {
    const rule = parser.parse('RRULE:FREQ=WEEKLY;INTERVAL=2')
    expect(rule.freq).toBe('WEEKLY')
    expect(rule.interval).toBe(2)
  })

  it('parses UNTIL and COUNT', () => {
    const until = parser.parse('FREQ=DAILY;UNTIL=20251231T235959Z')
    expect(until.untilRaw).toBe('20251231T235959Z')

    const count = parser.parse('FREQ=DAILY;COUNT=10')
    expect(count.count).toBe(10)
  })

  it('parses BY* lists', () => {
    const rule = parser.parse('FREQ=MONTHLY;BYMONTH=1,6;BYMONTHDAY=1,15;BYDAY=MO,FR')
    expect(rule.byMonth).toEqual([1, 6])
    expect(rule.byMonthDay).toEqual([1, 15])
    expect(rule.byDay).toEqual(['MO', 'FR'])
  })

  it('parses ordinal BYDAY values', () => {
    const rule = parser.parse('FREQ=MONTHLY;BYDAY=2MO,-1FR')
    expect(rule.byDay).toEqual(['2MO', '-1FR'])
  })

  it('rejects empty rules and missing FREQ', () => {
    expect(() => parser.parse('')).toThrow()
    expect(() => parser.parse('INTERVAL=2')).toThrow()
  })

  it('rejects malformed parts', () => {
    expect(() => parser.parse('FREQ=DAILY;BROKEN')).toThrow()
  })
})
