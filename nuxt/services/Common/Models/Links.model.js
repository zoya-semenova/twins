import Model from '@phoenix-cg/model'
import * as strategies from '@phoenix-cg/model/strategies'

export default new Model({
  politics: strategies.stringStrategy,
  complexPresentation: strategies.stringStrategy
}, 'LinksModel')
