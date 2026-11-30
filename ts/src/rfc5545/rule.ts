export class RRule {
  readonly freq: string
  interval = 1
  untilRaw: string | null = null
  count: number | null = null

  byMonth: number[] = []
  byMonthDay: number[] = []
  byYearDay: number[] = []
  byDay: string[] = []
  byHour: number[] = []
  byMinute: number[] = []
  bySecond: number[] = []

  wkst = 'MO'

  constructor(freq: string) {
    this.freq = freq.toUpperCase()
  }
}
