import Model from '@phoenix-cg/model'
import * as strategies from '@phoenix-cg/model/strategies'
import { VisualInfo } from './Visual.model'

const idTitle = {
  _id: strategies.stringStrategy,
  title: strategies.stringStrategy
}

const complex = {
  _id: strategies.stringStrategy,
  title: strategies.stringStrategy,
  seoTitle: strategies.stringStrategy
}

const idNameTitle = {
  _id: strategies.stringStrategy,
  _name: strategies.stringStrategy,
  title: strategies.stringStrategy
}

export const price = {
  currency: strategies.stringStrategy,
  value: strategies.stringStrategy,
  valueOld: strategies.stringStrategy
}

const streets = {
  top: strategies.nullOr(strategies.stringStrategy),
  right: strategies.nullOr(strategies.stringStrategy),
  bottom: strategies.nullOr(strategies.stringStrategy),
  left: strategies.nullOr(strategies.stringStrategy)
}

const turn = {
  _id: strategies.stringStrategy,
  title: strategies.stringStrategy,
  num: strategies.stringStrategy,
  ready: strategies.stringStrategy,
  link: strategies.stringStrategy
}

const images = {
  _id: strategies.stringStrategy,
  image: strategies.stringStrategy,
  _name: strategies.stringStrategy,
  title: strategies.stringStrategy,
  alt: strategies.stringStrategy
}

const paginate = {
  remainderValue: strategies.numberStrategy
}

const characteristic = {
  _id: strategies.stringStrategy,
  value: strategies.stringStrategy,
  name: strategies.stringStrategy
}

const list = {
  _id: strategies.stringStrategy,
  number: strategies.stringStrategy,
  area: strategies.stringStrategy,
  price: strategies.arrayStrategy.of(new Model(price)),
  room: new Model(idTitle),
  _status: new Model(idNameTitle),
  _type: new Model(idNameTitle),
  flatType: new Model(idNameTitle),
  link: strategies.stringStrategy,
  linkPdf: strategies.stringStrategy,
  angle: strategies.stringStrategy,
  active: strategies.booleanStrategy,
  _order: strategies.numberStrategy,
  street: new Model(streets),
  floor: new Model(idTitle),
  section: new Model(idTitle),
  turn: new Model(turn),
  images: strategies.arrayStrategy.of(new Model(images)),
  visualInfo: VisualInfo,
  optionalProps: new Model(),
  characteristics: strategies.arrayStrategy.of(new Model(characteristic)),
  complex: new Model(complex)
}

export default new Model({
  list: strategies.arrayStrategy.of(new Model(list)),
  paginate: new Model(paginate)
}, 'PremiseList')
