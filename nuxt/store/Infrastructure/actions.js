import InfrastructureService from '@/services/Infrastructure/Infrastructure.service'
import { SET_SLIDER, SET_IMAGES_GRID, SET_HERO, SET_LONG_GRID, SET_MAP_DATA } from '@/store/Infrastructure/mutations'

export const GET_IMAGES_GRID = 'GET_IMAGES_GRID'
export const GET_SLIDER = 'GET_SLIDER'
export const GET_HERO = 'GET_HERO'
export const GET_LONG_GRID = 'GET_LONG_GRID'
export const GET_MAP_DATA = 'GET_MAP_DATA'

export default {
  async [GET_IMAGES_GRID] ({ commit }) {
    const data = await InfrastructureService.getWalkingDistance()
    commit(SET_IMAGES_GRID, data.walkingDistance)
  },
  async [GET_SLIDER] ({ commit }) {
    const data = await InfrastructureService.getSlider()
    commit(SET_SLIDER, data.slider)
  },
  async [GET_HERO] ({ commit }) {
    const data = await InfrastructureService.getHero()
    commit(SET_HERO, data.topBlock)
  },
  async [GET_LONG_GRID] ({ commit }) {
    const data = await InfrastructureService.getLongGrid()
    commit(SET_LONG_GRID, data.imagesBlock)
  },
  async [GET_MAP_DATA] ({ commit }) {
    const data = await InfrastructureService.getMap()
    commit(SET_MAP_DATA, data.infrastructure)
  }
}
