export const SET_DEFAULT = 'SET_DEFAULT'
export const SET_TOP_BLOCK = 'SET_TOP_BLOCK'
export const SET_HERO = 'SET_HERO'
export const SET_LONG_GRID = 'SET_LONG_GRID'

export default {
  [SET_DEFAULT]: (state, data) => {
    state.default = data
  },
  [SET_HERO]: (state, data) => {
    state.hero = data
  },
  [SET_LONG_GRID]: (state, data) => {
    state.longGrid = data
  }
}
