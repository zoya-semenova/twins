import WalkingDistanceModel from './Models/WalkingDistance.model'
import InfrastructureModel from './Models/Infrastructure.model'
import SliderModel from '@/services/Common/Models/SeoSlider.model'
import SeoHeroModel from '@/services/Common/Models/SeoHero.model'
import LongGrid from '@/services/Common/Models/LongGrid.model'
import { Service } from '@/services/Service.class'

class InfrastructureService extends Service {
  constructor () {
    super()
    this.namespace = 'api/infrastructure'
  }

  async getWalkingDistance () {
    const url = 'walking-distance'
    const data = await this.get(url)
    return WalkingDistanceModel.checkValue(data)
  }

  async getSlider () {
    const url = 'slider'
    const data = await this.get(url)
    return SliderModel.checkValue(data)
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

  async getMap () {
    const url = 'infrastructure'
    const data = await this.get(url)
    return InfrastructureModel.checkValue(data)
  }
}

export default new InfrastructureService()
