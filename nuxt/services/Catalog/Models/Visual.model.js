import Model from '@phoenix-cg/model'
import * as strategies from '@phoenix-cg/model/strategies'

const visualImg = {
  img: strategies.stringStrategy,
  title: strategies.stringStrategy,
  viewBox: strategies.stringStrategy,
  _name: strategies.stringStrategy
}

export const Visual = new Model({
  desktop: strategies.arrayStrategy.of(new Model(visualImg)),
  mobile: strategies.arrayStrategy.of(new Model(visualImg))
})

const visualPath = {
  path: strategies.stringStrategy,
  _name: strategies.stringStrategy
}

export const VisualInfo = new Model({
  desktop: strategies.arrayStrategy.of(new Model(visualPath)),
  mobile: strategies.arrayStrategy.of(new Model(visualPath))
})
