import { Service } from '@/services/Service.class'
import FeedbackModel from '@/services/Feedback/Models/Feedback.model'

class CommonService extends Service {
  constructor () {
    super()
    this.namespace = 'feedback'
  }

  async sendFeedback (payload) {
    const url = ''
    const data = await this.post(url, payload)
    return FeedbackModel.checkValue(data)
  }
}

export default new CommonService()
