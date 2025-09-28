import { SET_SEO_TEXT } from './mutations'
import SeoService from '@/services/Seo/Seo.service'

export const GET_SEO_TEXT = 'GET_SEO_TEXT'

export default {
  async [GET_SEO_TEXT] ({ commit }) {
    const { text } = await SeoService.getSeoText()
    commit(SET_SEO_TEXT, text)
  }
}
