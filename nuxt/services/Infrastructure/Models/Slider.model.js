import Model from '@phoenix-cg/model'
import * as strategies from '@phoenix-cg/model/strategies'

const sliderItem = new Model({
  id: strategies.numberStrategy,
  title: strategies.stringStrategy,
  image: strategies.stringStrategy
})

export default new Model({
  slider: strategies.arrayStrategy.of(sliderItem)
})
