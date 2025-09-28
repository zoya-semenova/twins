export const CURRENT_TURN = 'CURRENT_TURN'
export const CURRENT_SECTION = 'CURRENT_SECTION'
export const FLATS = 'FLATS'

export default {
  [CURRENT_TURN]: state => state.currentTurn,
  [CURRENT_SECTION]: state => state.currentSection,
  [FLATS]: state => state.flats
}
