import Model, { arrayStrategy, stringStrategy, booleanStrategy } from '@phoenix-cg/model'

const tab = new Model({
  _id: stringStrategy,
  title: stringStrategy,
  desc: stringStrategy,
  active: booleanStrategy,
  _disabled: booleanStrategy
})

export default new Model({
  mortgage: arrayStrategy.of(tab)
}, 'TabsModel')
