import Model from '@phoenix-cg/model'
import * as strategies from '@phoenix-cg/model/strategies'

const Themes = new Model({
  winter: strategies.booleanStrategy
})

export default new Model({
  themes: Themes
})
