import Model, { arrayStrategy, numberStrategy, stringStrategy } from '@phoenix-cg/model'
import { Visual } from './Visual.model'

const premiseModel = new Model({
  _count: numberStrategy,
  _type: stringStrategy,
  title: stringStrategy,
  link: stringStrategy,
  desc: stringStrategy,
  emptyDesc: stringStrategy,
  image: stringStrategy,
  order: numberStrategy
})

const complex = new Model({
  _id: stringStrategy,
  title: stringStrategy,
  premise: arrayStrategy.of(premiseModel),
  visual: Visual
})

export default new Model({
  complex: arrayStrategy.of(complex)
}, 'ComplexModel')
