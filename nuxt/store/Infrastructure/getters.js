export const IMAGES_GRID = 'IMAGES_GRID'
export const SLIDER = 'SLIDER'
export const HERO = 'HERO'
export const LONG_GRID = 'LONG_GRID'
export const MAP_OPTIONS = 'MAP_OPTIONS'
export const OBJECT_LIST = 'OBJECT_LIST'

export default {
  [IMAGES_GRID]: state => state.imagesGrid,
  [LONG_GRID]: state => state.longGrid,
  [SLIDER]: state => state.slider,
  [HERO]: state => state.hero,
  [MAP_OPTIONS]: state => state.mapOptions,
  [OBJECT_LIST]: state => state.objectList
}
