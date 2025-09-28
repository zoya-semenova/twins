import IndexModel from './Models/Index.model'
import { Service } from '@/services/Service.class'

class AboutService extends Service {
  constructor () {
    super()
    this.namespace = 'api/about'
  }

  async getIndex () {
    const url = 'index'
    const data = await this.get(url)
    return IndexModel.checkValue(data)
  }
}

export default new AboutService()
