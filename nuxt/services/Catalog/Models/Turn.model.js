import Model from '@phoenix-cg/model'
import * as strategies from '@phoenix-cg/model/strategies'
import { Premise } from './Premise.model'
import { VisualInfo } from './Visual.model'

const visualCoord = new Model({
  x: strategies.numberStrategy,
  y: strategies.numberStrategy
})

const optionalProps = new Model({
  visualImagePosition: new Model({
    topLeft: visualCoord,
    bottomRight: visualCoord
  }),
  visualDesc: strategies.stringStrategy
})

const turn = new Model({
  _id: strategies.stringStrategy,
  title: strategies.stringStrategy,
  ready: strategies.stringStrategy,
  num: strategies.stringStrategy,
  link: strategies.stringStrategy,
  active: strategies.booleanStrategy,
  optionalProps,
  premise: strategies.arrayStrategy.of(Premise),
  visualInfo: VisualInfo
})

export default new Model({
  turn: strategies.arrayStrategy.of(turn)
}, 'TurnModel')
