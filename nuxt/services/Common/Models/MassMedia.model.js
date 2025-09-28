import Model, { arrayStrategy, numberStrategy, stringStrategy } from '@phoenix-cg/model'

export const newsItem = new Model({
  _id: stringStrategy,
  title: stringStrategy,
  date: stringStrategy,
  link: stringStrategy,
  preview: stringStrategy,
  source: stringStrategy
})

const paginate = new Model({
  remainderValue: numberStrategy
})

export default new Model({
  list: arrayStrategy.of(newsItem),
  paginate
}, 'MassMediaModel')
