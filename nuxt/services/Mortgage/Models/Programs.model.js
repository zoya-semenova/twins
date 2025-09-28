import Model, {
  numberStrategy,
  stringStrategy,
  arrayStrategy
} from '@phoenix-cg/model'

const bank = new Model({
  logo: stringStrategy,
  title: stringStrategy
})

const paginate = new Model({
  remainderValue: numberStrategy
})

const item = new Model({
  _id: stringStrategy,
  title: stringStrategy,
  desc: stringStrategy,
  bank,
  rate: numberStrategy,
  term: numberStrategy,
  initialFee: numberStrategy,
  creditAmount: numberStrategy,
  payment: numberStrategy
})

export default new Model({
  mortgage: arrayStrategy.of(item),
  paginate
}, 'ProgramsModel')
