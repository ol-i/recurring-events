import { RRule } from './rule.js'

export class RRuleParser {
  parse(rrule: string): RRule {
    let ruleText = rrule.trim()
    if (ruleText.length === 0) {
      throw new Error('RRULE must not be empty.')
    }

    if (ruleText.toUpperCase().startsWith('RRULE:')) {
      ruleText = ruleText.slice(6)
    }

    const parts = ruleText.split(';').map((p) => p.trim()).filter(Boolean)
    const kv = new Map<string, string>()

    for (const part of parts) {
      const idx = part.indexOf('=')
      if (idx === -1) {
        throw new Error(`Invalid RRULE part: ${part}`)
      }
      const name = part.slice(0, idx).trim().toUpperCase()
      const value = part.slice(idx + 1).trim()
      kv.set(name, value)
    }

    const freq = kv.get('FREQ')
    if (!freq) {
      throw new Error('RRULE must include FREQ.')
    }

    const rule = new RRule(freq)

    if (kv.has('INTERVAL')) {
      const i = Number.parseInt(kv.get('INTERVAL') ?? '1', 10)
      rule.interval = Number.isFinite(i) && i >= 1 ? i : 1
    }

    if (kv.has('UNTIL')) {
      rule.untilRaw = kv.get('UNTIL') ?? null
    }

    if (kv.has('COUNT')) {
      const c = Number.parseInt(kv.get('COUNT') ?? '', 10)
      rule.count = Number.isFinite(c) ? c : null
    }

    if (kv.has('WKST')) {
      rule.wkst = (kv.get('WKST') ?? 'MO').toUpperCase()
    }

    rule.byMonth = parseIntList(kv.get('BYMONTH'))
    rule.byMonthDay = parseIntList(kv.get('BYMONTHDAY'))
    rule.byYearDay = parseIntList(kv.get('BYYEARDAY'))
    rule.byHour = parseIntList(kv.get('BYHOUR'))
    rule.byMinute = parseIntList(kv.get('BYMINUTE'))
    rule.bySecond = parseIntList(kv.get('BYSECOND'))

    if (kv.has('BYDAY')) {
      rule.byDay = parseStringList(kv.get('BYDAY') ?? '')
    }

    return rule
  }
}

function parseIntList(value: string | undefined): number[] {
  if (!value || value.trim() === '') {
    return []
  }
  const out: number[] = []
  for (const raw of value.split(',')) {
    const v = raw.trim()
    if (!v) continue
    out.push(Number.parseInt(v, 10))
  }
  return out
}

function parseStringList(value: string): string[] {
  const out: string[] = []
  for (const raw of value.split(',')) {
    const v = raw.trim().toUpperCase()
    if (!v) continue
    out.push(v)
  }
  return out
}
