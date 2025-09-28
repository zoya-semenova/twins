export const SET_PAYMENT = 'SET_PAYMENT'
export const SET_HERO = 'SET_HERO'

export default {
  [SET_PAYMENT]: (state, payment) => {
    state.payment = payment
  },
  [SET_HERO]: (state, data) => {
    state.hero = data
  }
}
