import Model from '@phoenix-cg/model'
import * as strategies from '@phoenix-cg/model/strategies'

export default new Model({
  success: strategies.booleanStrategy,
  error: strategies.anyStrategy,
  ok: strategies.booleanStrategy
})
