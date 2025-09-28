import { toArea, toCurrency, toPrice } from '@/filters'

export const getPremiseDescTemplate = ({ title, area, price }) => {
  return `
  <p class="__bold">
    ${title}
  </p>
  <p>
    Площадь ${toArea(area)}
  </p>
  <p>
    Цена ${toCurrency(toPrice(price))}
  </p>
`
}
