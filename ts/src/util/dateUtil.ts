import type { DateTime } from 'luxon'

export type Precision = 'date' | 'date-time'

export function toDateKey(date: DateTime): string {
  return date.toFormat('yyyy-LL-dd')
}

export function toDateTimeKey(date: DateTime): string {
  return date.toUTC().toFormat("yyyy-LL-dd'T'HH:mm:ss'Z'")
}

export function dayDifference(a: DateTime, b: DateTime): number {
  return Math.abs(julianDay(a) - julianDay(b))
}

export function weekDifference(a: DateTime, b: DateTime): number {
  return Math.floor(julianDay(b) / 7) - Math.floor(julianDay(a) / 7)
}

export function monthDifference(a: DateTime, b: DateTime): number {
  return Math.abs((b.year - a.year) * 12 + (b.month - a.month))
}

export function yearDifference(a: DateTime, b: DateTime): number {
  return Math.abs(b.year - a.year)
}

export function hourDifference(a: DateTime, b: DateTime): number {
  const idxA = julianDay(a) * 24 + a.hour
  const idxB = julianDay(b) * 24 + b.hour
  return Math.abs(idxB - idxA)
}

export function minuteDifference(a: DateTime, b: DateTime): number {
  const idxA = (julianDay(a) * 24 + a.hour) * 60 + a.minute
  const idxB = (julianDay(b) * 24 + b.hour) * 60 + b.minute
  return Math.abs(idxB - idxA)
}

export function secondDifference(a: DateTime, b: DateTime): number {
  const idxA = ((julianDay(a) * 24 + a.hour) * 60 + a.minute) * 60 + a.second
  const idxB = ((julianDay(b) * 24 + b.hour) * 60 + b.minute) * 60 + b.second
  return Math.abs(idxB - idxA)
}

function julianDay(date: DateTime): number {
  const y = date.year
  const m = date.month
  const d = date.day

  // Julian Day Number (JDN) algorithm for Gregorian dates.
  const a = Math.floor((14 - m) / 12)
  const y2 = y + 4800 - a
  const m2 = m + 12 * a - 3

  return (
    d +
    Math.floor((153 * m2 + 2) / 5) +
    365 * y2 +
    Math.floor(y2 / 4) -
    Math.floor(y2 / 100) +
    Math.floor(y2 / 400) -
    32045
  )
}
