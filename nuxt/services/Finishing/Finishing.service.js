import DefaultModel from './Models/Default.model'
import SeoHeroModel from '@/services/Common/Models/SeoHero.model'
import LongGrid from '@/services/Common/Models/LongGrid.model'
import { Service } from '@/services/Service.class'

class FinishingService extends Service {
  constructor () {
    super()
    this.namespace = 'api/finishing'
  }

  async getHero () {
    const url = 'top-block'
    const data = await this.get(url)
    return SeoHeroModel.checkValue(data)
  }

  async getLongGrid () {
    const url = 'images-block'
    const data = await this.get(url)
    return LongGrid.checkValue(data)
  }

  async getDefault () {
    const url = 'default'
    const data = await this.get(url)
    return DefaultModel.checkValue(data)
  }
}

export default new FinishingService()
