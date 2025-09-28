import { Service } from '../Service.class'
import ComplexModel from './Models/Complex.model'
import { Fields } from './Models/Fields.model'
import PremiseListModel from './Models/PremiseList.model'
import PremiseStatusListModel from './Models/PremiseStatusList.model'
import PremiseTypesModel from './Models/PremiseTypes.model'
import SortModel from './Models/Sort.model'
import TurnModel from './Models/Turn.model'
import SectionModel from './Models/Section.model'

class CatalogService extends Service {
  namespace = 'api/catalog'

  async getFields (params = {}) {
    const url = 'flats-field'
    const data = await this.get(url, { params })
    return Fields.checkValue(data)
  }

  async getPremiseTypes () {
    const url = 'type'
    const data = await this.get(url)
    return PremiseTypesModel.checkValue(data)
  }

  async getPremiseStatusList () {
    const url = 'status'
    const data = await this.get(url)
    return PremiseStatusListModel.checkValue(data)
  }

  async getSortList () {
    const url = 'sort-field'
    const data = await this.get(url)
    return SortModel.checkValue(data)
  }

  async getPremises (params = {}) {
    const url = 'list'
    const data = await this.get(url, { params })
    return PremiseListModel.checkValue(data)
  }

  async getTurns (params = {}) {
    const url = 'turn'
    const data = await this.get(url, { params })
    return TurnModel.checkValue(data)
  }

  async getSections (params = {}) {
    const url = 'section'
    const data = await this.get(url, { params })
    return SectionModel.checkValue(data)
  }

  async getComplex (params = {}) {
    const url = 'complex'
    const data = await this.get(url, { params })
    return ComplexModel.checkValue(data)
  }
}

export default new CatalogService()
