import SliderModel from '@/services/Common/Models/SeoSlider.model'
import ZoningModel from '@/services/Improvement/Models/Zoning.model'
import SeoHeroModel from '@/services/Common/Models/SeoHero.model'
import LongGrid from '@/services/Common/Models/LongGrid.model'
import { Service } from '@/services/Service.class'

class ImprovementService extends Service {
  constructor () {
    super()
    this.namespace = 'api/improvement'
  }

  async getHero () {
    const url = 'top-block'
    const data = await this.get(url)
    return SeoHeroModel.checkValue(data)
  }

  async getSlider () {
    const url = 'slider'
    const data = await this.get(url)
    return SliderModel.checkValue(data)
  }

  async getZoning () {
    const url = 'plan'
    const data = await this.get(url)
    return ZoningModel.checkValue(data)
  }

  async getLongGrid () {
    const url = 'images-block'
    const data = await this.get(url)
    return LongGrid.checkValue(data)
  }
}

export default new ImprovementService()
