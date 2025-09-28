import TechnologyService from '@/services/Technology/Technology.service'
import { SET_SLIDER, SET_HERO, SET_LONG_GRID, SET_IMAGES_GRID } from '@/store/Technology/mutations'

export const GET_SLIDER = 'GET_SLIDER'
export const GET_HERO = 'GET_HERO'
export const GET_LONG_GRID = 'GET_LONG_GRID'
export const GET_IMAGES_GRID = 'GET_IMAGES_GRID'

export default {
  async [GET_SLIDER] ({ commit }) {
    const data = await TechnologyService.getSlider()
    commit(SET_SLIDER, data.slider)
  },
  async [GET_HERO] ({ commit }) {
    const data = await TechnologyService.getHero()
    commit(SET_HERO, data.topBlock)
  },
  async [GET_LONG_GRID] ({ commit }) {
    const data = await TechnologyService.getLongGrid()
    commit(SET_LONG_GRID, data.imagesBlock)
  },
  async [GET_IMAGES_GRID] ({ commit }) {
    const data = await TechnologyService.getImagesGrid()
    commit(SET_IMAGES_GRID, data.textBlock)
  }
}
