import PaymentModel from './Models/Payment.model'
import SeoHeroModel from '@/services/Common/Models/SeoHero.model'
import { Service } from '@/services/Service.class'

class PaymentService extends Service {
  constructor () {
    super()
    this.namespace = 'api/payment'
  }

  async getPayment () {
    const url = 'list'
    const data = await this.get(url)
    return PaymentModel.checkValue(data)
  }

  async getHero () {
    const url = 'top-block'
    const data = await this.get(url)
    return SeoHeroModel.checkValue(data)
  }
}

export default new PaymentService()
