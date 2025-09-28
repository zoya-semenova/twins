import Model, { arrayStrategy, stringStrategy } from '@phoenix-cg/model'

const textItem = new Model({
  id: stringStrategy,
  title: stringStrategy,
  text: stringStrategy,
  img: stringStrategy
})

export default new Model({
  text: arrayStrategy.of(textItem)
}, 'SeoTextModel')
