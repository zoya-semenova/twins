import Model from '@phoenix-cg/model'
import * as strategies from '@phoenix-cg/model/strategies'

const link = new Model({
  description: strategies.stringStrategy,
  text: strategies.stringStrategy,
  title: strategies.stringStrategy,
  url: strategies.stringStrategy
})

const field = {
  data: strategies.arrayStrategy.any,
  title: strategies.stringStrategy,
  _name: strategies.stringStrategy,
  _type: strategies.stringStrategy,
  value: strategies.arrayStrategy.any,
  _fieldProps: strategies.anyStrategy
}

const seo = new Model({
  h1: strategies.stringStrategy,
  text: strategies.stringStrategy
})

export const Fields = new Model({
  count: strategies.numberStrategy,
  field: strategies.arrayStrategy.of(new Model(field)),
  link,
  seo
}, 'FilterFieldsModel')
