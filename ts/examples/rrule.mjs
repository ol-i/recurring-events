import { DateTime } from 'luxon'
import { RRuleCompiler } from '../dist/index.js'

const tz = 'Europe/Berlin'

const dtStart = DateTime.fromISO('2025-01-01T09:00:00', { zone: tz })
const rrule = 'FREQ=DAILY;INTERVAL=2;UNTIL=20250106T080000Z'

const expr = new RRuleCompiler().compile(dtStart, rrule)

const candidates = [
  DateTime.fromISO('2025-01-01T09:00:00', { zone: tz }),
  DateTime.fromISO('2025-01-02T09:00:00', { zone: tz }),
  DateTime.fromISO('2025-01-03T09:00:00', { zone: tz }),
  DateTime.fromISO('2025-01-05T09:00:00', { zone: tz }),
]

console.log('DTSTART:', dtStart.toISO())
console.log('RRULE:  ', rrule)
console.log('')

for (const dt of candidates) {
  console.log(dt.toISO(), '=>', expr.includes(dt) ? 'yes' : 'no')
}
