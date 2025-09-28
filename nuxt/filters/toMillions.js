export const toMillions = (value) => {
  let millions = +(value / 1000000).toFixed(2)
  millions = millions.toString()
    .replace('.00', '')
    .replace('.', ',')
  return `${millions} млн.`
}
