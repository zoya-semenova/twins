import ImprovementService from '@/services/Improvement/Improvement.service'
import { SET_SLIDER, SET_HERO, SET_LONG_GRID, SET_ZONING } from '@/store/Improvement/mutations'

export const GET_SLIDER = 'GET_SLIDER'
export const GET_HERO = 'GET_HERO'
export const GET_LONG_GRID = 'GET_LONG_GRID'
export const GET_ZONING = 'GET_ZONING'

export default {
  async [GET_SLIDER] ({ commit }) {
    const data = await ImprovementService.getSlider()
    commit(SET_SLIDER, data.slider)
  },
  async [GET_HERO] ({ commit }) {
    const data = await ImprovementService.getHero()
    commit(SET_HERO, data.topBlock)
  },
  async [GET_LONG_GRID] ({ commit }) {
    const data = await ImprovementService.getLongGrid()
    commit(SET_LONG_GRID, data.imagesBlock)
  },
  async [GET_ZONING] ({ commit }) {
    const data = await ImprovementService.getZoning()
    commit(SET_ZONING, data.plan)
  }
}
