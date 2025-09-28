import { SET_DEFAULT, SET_HERO, SET_LONG_GRID } from '@/store/Finishing/mutations'
import FinishingService from '@/services/Finishing/Finishing.service'

export const GET_DEFAULT = 'GET_DEFAULT'
export const GET_HERO = 'GET_HERO'
export const GET_LONG_GRID = 'GET_LONG_GRID'

export default {
  async [GET_DEFAULT] ({ commit }) {
    const data = await FinishingService.getDefault()
    commit(SET_DEFAULT, data.default)
  },
  async [GET_HERO] ({ commit }) {
    const data = await FinishingService.getHero()
    commit(SET_HERO, data.topBlock)
  },
  async [GET_LONG_GRID] ({ commit }) {
    const data = await FinishingService.getLongGrid()
    commit(SET_LONG_GRID, data.imagesBlock)
  }
}
