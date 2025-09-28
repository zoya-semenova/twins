import { SET_ADVANTAGES } from './mutations'
import AdvantagesService from '@/services/Advantages/Advantages.service'

export const GET_ADVANTAGES = 'GET_ADVANTAGES'

export default {
  async [GET_ADVANTAGES] ({ commit }) {
    const { advantages } = await AdvantagesService.getAdvantagesList()
    commit(SET_ADVANTAGES, advantages)
  }
}
