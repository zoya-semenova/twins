import Model from '@phoenix-cg/model'
import * as strategies from '@phoenix-cg/model/strategies'

const area = {
  max: strategies.stringStrategy,
  min: strategies.stringStrategy
}

const priceValue = {
  max: strategies.numberStrategy,
  min: strategies.numberStrategy
}

const price = {
  currency: strategies.stringStrategy,
  value: new Model(priceValue)
}

const links = {
  visual: strategies.stringStrategy,
  filter: strategies.stringStrategy,
  chess: strategies.stringStrategy
}

const imgs = {
  _id: strategies.stringStrategy,
  image: strategies.stringStrategy,
  _name: strategies.stringStrategy
}

const list = {
  count: strategies.numberStrategy,
  _id: strategies.stringStrategy,
  room: strategies.stringStrategy,
  title: strategies.stringStrategy,
  area: new Model(area),
  price: strategies.arrayStrategy.of(new Model(price)),
  images: strategies.arrayStrategy.of(new Model(imgs)),
  optionalProps: strategies.anyStrategy,
  link: new Model(links)
}

export const Premise = new Model({
  count: strategies.numberStrategy,
  _id: strategies.stringStrategy,
  _type: strategies.stringStrategy,
  list: strategies.arrayStrategy.of(new Model(list)),
  link: strategies.stringStrategy
})
