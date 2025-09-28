import TabsModel from './Models/Tabs.model'
import ProgramsModel from './Models/Programs.model'
import { Fields } from '@/services/Catalog/Models/Fields.model'
import { Service } from '@/services/Service.class'

class MortgageService extends Service {
  constructor () {
    super()
    this.namespace = 'api/mortgage'
  }

  async getFields (params = {}) {
    const url = 'filter-fields'
    const data = await this.get(url, { params })
    const fields = Fields.checkValue(data)
    fields.field = fields.field.filter(field => field._name !== 'initialFee')
    return fields
  }

  async getTabs (params = {}) {
    const url = 'tabs'
    const data = await this.get(url, { params })
    return TabsModel.checkValue(data)
  }

  async getPrograms (params = {}) {
    const url = 'list'
    const data = await this.get(url, { params })
    return ProgramsModel.checkValue(data)
  }
}

export default new MortgageService()
