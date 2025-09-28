import MopService from '@/services/Mop/Mop.service'
import { SET_HERO, SET_IMAGES_GRID } from '@/store/Mop/mutations'

export const GET_HERO = 'GET_HERO'
export const GET_IMAGES_GRID = 'GET_IMAGES_GRID'

export default {
  async [GET_HERO] ({ commit }) {
    const data = await MopService.getHero()
    commit(SET_HERO, data.topBlock)
  },
  async [GET_IMAGES_GRID] ({ commit }) {
    const data = await MopService.getImagesGrid()
    commit(SET_IMAGES_GRID, data.textBlock)
  }
}
