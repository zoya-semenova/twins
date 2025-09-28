import { SET_DOCS } from '@/store/Docs/mutations'
import DocsService from '@/services/Docs/Docs.service'

export const GET_DOCS = 'GET_DOCS'

export default {
  async [GET_DOCS] ({ commit }) {
    const data = await DocsService.getDocs()
    commit(SET_DOCS, data.docs)
  }
}
