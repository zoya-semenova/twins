export const DEFAULT = 'DEFAULT'
export const HERO = 'HERO'
export const LONG_GRID = 'LONG_GRID'

export default {
  [DEFAULT]: state => state.default,
  [HERO]: state => state.hero,
  [LONG_GRID]: state => state.longGrid
}
