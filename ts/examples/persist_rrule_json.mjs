import os from 'node:os'
import path from 'node:path'
import { readFile, writeFile } from 'node:fs/promises'

import { DateTime } from 'luxon'
import { RRuleCompiler } from '../dist/index.js'

// Minimal persistence demo:
// Persist DTSTART + TZID + RRULE + (optional) RDATE/EXDATE as JSON, then load and compile.

const payload = {
  tzid: 'Europe/Berlin',
  dtStart: '2025-01-01T09:00:00',
  rrule: 'FREQ=DAILY;COUNT=5',
  rDates: ['2025-01-10T09:00:00'],
  exDates: ['2025-01-03T09:00:00'],
}

const tmpPath = path.join(os.tmpdir(), 'recurring-events-rule.json')
await writeFile(tmpPath, JSON.stringify(payload, null, 2), 'utf8')

const loaded = JSON.parse(await readFile(tmpPath, 'utf8'))

const tz = loaded.tzid ?? 'UTC'
const dtStart = DateTime.fromISO(loaded.dtStart, { zone: tz })
const rrule = loaded.rrule

const rDates = (loaded.rDates ?? []).map((iso) => DateTime.fromISO(iso, { zone: tz }))
const exDates = (loaded.exDates ?? []).map((iso) => DateTime.fromISO(iso, { zone: tz }))

const expr = new RRuleCompiler().compile(dtStart, rrule, rDates, exDates)

const candidates = [
  DateTime.fromISO('2025-01-01T09:00:00', { zone: tz }),
  DateTime.fromISO('2025-01-02T09:00:00', { zone: tz }),
  DateTime.fromISO('2025-01-03T09:00:00', { zone: tz }),
  DateTime.fromISO('2025-01-04T09:00:00', { zone: tz }),
  DateTime.fromISO('2025-01-05T09:00:00', { zone: tz }),
  DateTime.fromISO('2025-01-10T09:00:00', { zone: tz }),
]

console.log('Persisted JSON:', tmpPath)
console.log('TZID:          ', tz)
console.log('DTSTART:       ', dtStart.toISO())
console.log('RRULE:         ', rrule)
console.log('EXDATE:        ', exDates.map((d) => d.toISO()).join(', '))
console.log('RDATE:         ', rDates.map((d) => d.toISO()).join(', '))
console.log('')

for (const dt of candidates) {
  console.log(dt.toISO(), '=>', expr.includes(dt) ? 'yes' : 'no')
}
