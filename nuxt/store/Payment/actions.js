import { SET_PAYMENT, SET_HERO } from './mutations'
import PaymentService from '@/services/Payment/Payment.service'

export const GET_PAYMENT = 'GET_PAYMENT'
export const GET_HERO = 'GET_HERO'

export default {
  async [GET_PAYMENT] ({ commit }) {
    const { payment } = await PaymentService.getPayment()
    commit(SET_PAYMENT, payment)
  },
  async [GET_HERO] ({ commit }) {
    const data = await PaymentService.getHero()
    commit(SET_HERO, data.topBlock)
  }
}
