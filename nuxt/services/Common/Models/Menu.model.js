import Model from '@phoenix-cg/model'
import * as strategies from '@phoenix-cg/model/strategies'

const subItems = {
  id: {
    required: true,
    strategy: strategies.stringStrategy
  },
  title: strategies.stringStrategy,
  link: strategies.stringStrategy,
  active: strategies.booleanStrategy,
  appointment: strategies.stringStrategy,
  external: strategies.booleanStrategy,
  section_module: strategies.stringStrategy,
  section_order: strategies.stringStrategy,
  section_parent_id: strategies.stringStrategy
}

const menuListModel = {
  id: {
    required: true,
    strategy: strategies.stringStrategy
  },
  title: strategies.stringStrategy,
  link: strategies.stringStrategy,
  active: strategies.booleanStrategy,
  subItems: strategies.arrayStrategy.of(new Model(subItems)),
  appointment: strategies.stringStrategy,
  external: strategies.booleanStrategy,
  section_module: strategies.stringStrategy,
  section_order: strategies.stringStrategy,
  section_parent_id: strategies.stringStrategy
}

export default new Model({
  list: strategies.arrayStrategy.of(new Model(menuListModel)),
  phone: strategies.stringStrategy
}, 'MenuModel')
