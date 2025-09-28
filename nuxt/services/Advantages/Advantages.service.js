import { Service } from '../Service.class'
import AdvantagesListModel from './Models/AdvantagesList.model'

class AdvantagesService extends Service {
  namespace = 'api/advantages'

  async getAdvantagesList () {
    const url = 'list'
    const data = await this.get(url)
    return AdvantagesListModel.checkValue(data)
  }
}

export default new AdvantagesService()
