import Model from '@phoenix-cg/model'
import * as strategies from '@phoenix-cg/model/strategies'

const work = {
  day: strategies.stringStrategy,
  time: strategies.stringStrategy
}

const email = new Model({
  _id: strategies.stringStrategy,
  title: strategies.stringStrategy,
  email: strategies.stringStrategy
})

const offices = {
  img: strategies.stringStrategy,
  title: strategies.stringStrategy,
  address: strategies.stringStrategy,
  shedule: strategies.stringStrategy,
  email: strategies.arrayStrategy.of(email),
  phone: strategies.arrayStrategy.any,
  linkMap: strategies.stringStrategy,
  work: strategies.arrayStrategy.of(new Model(work)),
  _id: strategies.stringStrategy,
  street: strategies.stringStrategy
}

export default new Model({
  offices: strategies.arrayStrategy.of(new Model(offices))
}, 'ContactsModel')
