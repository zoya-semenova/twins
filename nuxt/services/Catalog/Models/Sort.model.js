import Model from '@phoenix-cg/model'
import * as strategies from '@phoenix-cg/model/strategies'

const sortItem = new Model({
  id: strategies.stringStrategy,
  title: strategies.stringStrategy,
  value: new Model({
    field: strategies.stringStrategy,
    value: strategies.stringStrategy
  })
})

export default new Model({
  sort: strategies.arrayStrategy.of(sortItem)
}, 'SortListModel')
