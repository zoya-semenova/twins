import Model from '@phoenix-cg/model'
import * as strategies from '@phoenix-cg/model/strategies'
import { Visual, VisualInfo } from './Visual.model'
import { Premise } from './Premise.model'

export const Floor = new Model({
  _id: {
    required: true,
    strategy: strategies.stringStrategy
  },
  title: strategies.stringStrategy,
  link: strategies.stringStrategy,
  active: strategies.booleanStrategy,
  visual: Visual,
  visualInfo: VisualInfo,
  optionalProps: strategies.anyStrategy,
  premise: strategies.arrayStrategy.of(Premise)
})
