import { Service } from '../Service.class'
import MetaModel from './Models/Meta.model'

class MetaService extends Service {
  async getMeta (path, params) {
    const payload = new URLSearchParams()
    payload.append('name', 'menu')
    const data = await this.post(path, payload, { params })
    return MetaModel.checkValue(data)
  }
}

export default new MetaService()
