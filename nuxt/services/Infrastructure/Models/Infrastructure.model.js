import Model from '@phoenix-cg/model'
import * as strategies from '@phoenix-cg/model/strategies'

const strArray = strategies.arrayStrategy.of(strategies.stringStrategy)
const numArray = strategies.arrayStrategy.of(strategies.numberStrategy)

const coordinates = strArray
const properties = new Model({
  hintContent: strategies.stringStrategy,
  type: strategies.stringStrategy,
  iconContent: strategies.stringStrategy
})

const optionsItem = new Model({
  iconLayout: strategies.stringStrategy,
  iconFillColor: strategies.stringStrategy,
  iconImageHref: strategies.stringStrategy,
  iconImageSize: numArray,
  iconImageOffset: numArray
})

const geometry = new Model({
  type: strategies.stringStrategy,
  coordinates
})
const featuresItem = new Model({
  id: strategies.numberStrategy,
  categoryId: strategies.numberStrategy,
  category: strategies.stringStrategy,
  type: strategies.stringStrategy,
  geometry,
  properties,
  options: optionsItem
})
const objectList = new Model({
  type: strategies.stringStrategy,
  features: strategies.arrayStrategy.of(featuresItem)
})

const coords = strategies.arrayStrategy.of(strategies.numberStrategy)

export default new Model({
  infrastructure: new Model({
    objectList,
    options: new Model({
      center: coords,
      zoom: strategies.numberStrategy
    })
  })
}, 'InfrastructureModel')
