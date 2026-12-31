import { describe, test, expect } from 'vitest'
import { calcTaxIncluded } from './price'

describe('税込みの計算', () => {
  test('1000円は、1100円になる', () => {
    expect(calcTaxIncluded(1000)).toBe(1100)
  })

  test('100円で税8%なら、108円になる', () => {
    expect(calcTaxIncluded(100, 0.08)).toBe(108)
  })

  test('0円は、0円のまま', () => {
    expect(calcTaxIncluded(0)).toBe(0)
  })
})
