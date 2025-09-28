import SliderModel from '@/services/Common/Models/SeoSlider.model'
import SeoHeroModel from '@/services/Common/Models/SeoHero.model'
import LongGrid from '@/services/Common/Models/LongGrid.model'
import ImagesGridModel from '@/services/Technology/Models/ImagesGrid.model'
import { Service } from '@/services/Service.class'

class TechnologyService extends Service {
  constructor () {
    super()
    this.namespace = 'api/technology'
  }

  async getHero () {
    const url = 'top-block'
    const data = await this.get(url)
    return SeoHeroModel.checkValue(data)
  }

  async getImagesGrid () {
    const url = 'text-block'
    const data = await this.get(url)
    return ImagesGridModel.checkValue(data)
  }

  async getSlider () {
    const url = 'slider'
    const data = await this.get(url)
    return SliderModel.checkValue(data)
  }

  async getLongGrid () {
    const url = 'images-block'
    const data = await this.get(url)
    return LongGrid.checkValue(data)
  }
}

export default new TechnologyService()
