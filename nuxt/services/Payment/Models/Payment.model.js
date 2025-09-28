import Model, { arrayStrategy, stringStrategy } from '@phoenix-cg/model'

const paymentItem = new Model({
  id: stringStrategy,
  title: stringStrategy,
  text: stringStrategy,
  icon: stringStrategy,
  image: stringStrategy
})

export default new Model({
  payment: arrayStrategy.of(paymentItem)
}, 'PaymentModel')
