import Model from '@phoenix-cg/model'
import * as strategies from '@phoenix-cg/model/strategies'

const imageItem = new Model({
  id: strategies.numberStrategy,
  title: strategies.stringStrategy,
  image: strategies.stringStrategy
})

const defaultItem = new Model({
  title: strategies.stringStrategy,
  text: strategies.stringStrategy,
  images: strategies.arrayStrategy.of(imageItem)
})

export default new Model({
  default: defaultItem
})
