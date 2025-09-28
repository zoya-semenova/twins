export const SET_SLIDER = 'SET_SLIDER'
export const SET_HERO = 'SET_HERO'
export const SET_LONG_GRID = 'SET_LONG_GRID'
export const SET_ZONING = 'SET_ZONING'

export default {
  [SET_SLIDER]: (state, data) => {
    state.slider = data
  },
  [SET_HERO]: (state, data) => {
    state.hero = data
  },
  [SET_LONG_GRID]: (state, data) => {
    state.longGrid = data
  },
  [SET_ZONING]: (state, data) => {
    state.zoning = data
  }
}
