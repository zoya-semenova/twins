import Model from '@phoenix-cg/model'
import * as strategies from '@phoenix-cg/model/strategies'

export default new Model({
  meta: strategies.stringStrategy,
  metrics: strategies.stringStrategy
}, 'MetaModel')
