import Model from '@phoenix-cg/model'
import * as strategies from '@phoenix-cg/model/strategies'

const status = {
  _id: strategies.stringStrategy,
  _name: strategies.stringStrategy
}

export default new Model({
  free: new Model(status),
  sold: new Model(status),
  reserved: new Model(status)
}, 'PremiseStatusListModel')
