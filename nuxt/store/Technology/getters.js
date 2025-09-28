export const SLIDER = 'SLIDER'
export const HERO = 'HERO'
export const LONG_GRID = 'LONG_GRID'
export const IMAGES_GRID = 'IMAGES_GRID'

export default {
  [SLIDER]: state => state.slider,
  [HERO]: state => state.hero,
  [LONG_GRID]: state => state.longGrid,
  [IMAGES_GRID]: state => state.imagesGrid
}
