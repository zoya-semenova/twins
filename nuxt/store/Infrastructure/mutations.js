export const SET_IMAGES_GRID = 'SET_IMAGES_GRID'
export const SET_SLIDER = 'SET_SLIDER'
export const SET_HERO = 'SET_HERO'
export const SET_LONG_GRID = 'SET_LONG_GRID'
export const SET_MAP_DATA = 'SET_MAP_DATA'

export default {
  [SET_IMAGES_GRID]: (state, data) => {
    state.imagesGrid = data
  },
  [SET_SLIDER]: (state, data) => {
    state.slider = data
  },
  [SET_HERO]: (state, data) => {
    state.hero = data
  },
  [SET_LONG_GRID]: (state, data) => {
    state.longGrid = data
  },
  [SET_MAP_DATA] (state, data) {
    const {
      options,
      objectList
    } = data
    state.mapOptions = options
    state.objectList = objectList
  }

}
