export const SET_CURRENT_TURN = 'SET_CURRENT_TURN'
export const SET_CURRENT_SECTION = 'SET_CURRENT_SECTION'
export const SET_FLATS = 'SET_FLATS'

export default {
  [SET_CURRENT_TURN]: (state, turn) => {
    state.currentTurn = turn
  },
  [SET_CURRENT_SECTION]: (state, section) => {
    state.currentSection = section
  },
  [SET_FLATS]: (state, flats) => {
    state.flats = flats
  }
}
