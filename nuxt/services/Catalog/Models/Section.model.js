import Model from '@phoenix-cg/model'
import * as strategies from '@phoenix-cg/model/strategies'
import { Streets } from './Streets.model'
import { Floor } from './Floor.model'

const section = new Model({
  _id: {
    required: true,
    strategy: strategies.stringStrategy
  },
  title: strategies.stringStrategy,
  street: Streets,
  active: strategies.booleanStrategy,
  angle: strategies.stringStrategy,
  turn: new Model({
    _id: strategies.stringStrategy,
    title: strategies.stringStrategy,
    ready: strategies.stringStrategy
  }),
  optionalProps: strategies.anyStrategy,
  floor: strategies.arrayStrategy.of(Floor)
})

export default new Model({
  section: strategies.arrayStrategy.of(section)
}, 'SectionModel')
