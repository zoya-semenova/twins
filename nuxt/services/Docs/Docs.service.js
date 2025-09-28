import DocsModel from './Models/Docs.model'
import { Service } from '@/services/Service.class'

class DocsService extends Service {
  constructor () {
    super()
    this.namespace = 'api/docs'
  }

  async getDocs () {
    const url = 'show'
    const data = await this.get(url)
    return DocsModel.checkValue(data)
  }
}

export default new DocsService()
