import Model, { arrayStrategy, stringStrategy } from '@phoenix-cg/model'

const advantagesItem = new Model({
  id: stringStrategy,
  title: stringStrategy,
  text: stringStrategy,
  icon: stringStrategy
})

export default new Model({
  advantages: arrayStrategy.of(advantagesItem)
}, 'AdvantagesListModel')
