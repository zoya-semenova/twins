import SeoHeroModel from '@/services/Common/Models/SeoHero.model'
import ImagesGridModel from '@/services/Mop/Models/ImagesGrid.model'
import { Service } from '@/services/Service.class'

class MopService extends Service {
  constructor () {
    super()
    this.namespace = 'api/mop'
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
}

export default new MopService()
