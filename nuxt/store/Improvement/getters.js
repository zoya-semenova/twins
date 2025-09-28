export const SLIDER = 'SLIDER'
export const HERO = 'HERO'
export const LONG_GRID = 'LONG_GRID'
export const ZONING = 'ZONING'

export default {
  [SLIDER]: state => state.slider,
  [HERO]: state => state.hero,
  [LONG_GRID]: state => state.longGrid,
  [ZONING]: state => state.zoning
}
