import Model from '@phoenix-cg/model'
import * as strategies from '@phoenix-cg/model/strategies'

const object = new Model({
  id: strategies.stringStrategy,
  title: strategies.stringStrategy
})

const plan = new Model({
  title: strategies.stringStrategy,
  image: strategies.stringStrategy,
  objects: strategies.arrayStrategy.of(object)
})

export default new Model({
  plan
})
