import Model from '@phoenix-cg/model'
import * as strategies from '@phoenix-cg/model/strategies'

const img = new Model({
  id: strategies.numberStrategy,
  icon: strategies.stringStrategy,
  image: strategies.stringStrategy,
  text: strategies.stringStrategy,
  title: strategies.stringStrategy
})

export default new Model({
  imagesBlock: strategies.arrayStrategy.of(img)
})
