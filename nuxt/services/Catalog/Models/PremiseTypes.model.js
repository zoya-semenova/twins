import Model from '@phoenix-cg/model'
import * as strategies from '@phoenix-cg/model/strategies'

const type = {
  title: strategies.stringStrategy,
  _id: strategies.stringStrategy,
  _name: strategies.stringStrategy
}

export default new Model({
  commerce: new Model(type),
  flat: new Model(type),
  parking: new Model(type),
  storerooms: new Model(type)
}, 'PremiseTypesModel')
