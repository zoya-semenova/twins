import Model from '@phoenix-cg/model'
import * as strategies from '@phoenix-cg/model/strategies'

const docsItem = new Model({
  text: strategies.stringStrategy,
  link: strategies.stringStrategy,
  image: strategies.stringStrategy,
  fileTitle: strategies.stringStrategy,
  file: strategies.stringStrategy
})

export default new Model({
  docs: docsItem
})
