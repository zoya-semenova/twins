import { Service } from '../Service.class'
import SeoTextModel from './Models/SeoText.model'

class SeoService extends Service {
  namespace = 'api/seo'

  async getSeoText () {
    const url = 'seo-text'
    const data = await this.get(url)
    return SeoTextModel.checkValue(data)
  }
}

export default new SeoService()
