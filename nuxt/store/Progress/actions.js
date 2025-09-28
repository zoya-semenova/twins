import { SET_PROGRESS } from './mutations'
import ProgressService from '@/services/Progress/Progress.service'

export const GET_PROGRESS_LIST = 'GET_PROGRESS_LIST'

export default {
  async [GET_PROGRESS_LIST] ({ commit }) {
    const { list } = await ProgressService.getProgressList()
    commit(SET_PROGRESS, list)
  }
}
