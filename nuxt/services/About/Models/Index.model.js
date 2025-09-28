import Model from '@phoenix-cg/model'
import * as strategies from '@phoenix-cg/model/strategies'

const aboutItem = new Model({
  id: strategies.numberStrategy,
  title: strategies.stringStrategy,
  text: strategies.stringStrategy,
  image: strategies.stringStrategy
})

export default new Model({
  about: aboutItem
})
