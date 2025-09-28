import LinksModel from './Models/Links.model'
import ContactsModel from './Models/Contacts.model'
import SocialModel from './Models/Social.model'
import BannerModel from './Models/Banner.model'
import MassMediaModel from './Models/MassMedia.model'
import { Service } from '@/services/Service.class'
import MenuModel from '@/services/Common/Models/Menu.model'

class CommonService extends Service {
  async getMenu (path) {
    const payload = new URLSearchParams()
    payload.append('name', 'menu')
    path = "http://localhost:80/news/"
    const data = await this.post(path, payload)
    return MenuModel.checkValue(data)
  }

  async getLinks () {
    const url = 'settings/api/links'
    const data = await this.get(url)
    return LinksModel.checkValue(data)
  }

  async getContacts () {
    const url = '/api/contacts/contacts'
    const data = await this.get(url)
    return ContactsModel.checkValue(data)
  }

  async getSocial () {
    const url = '/api/contacts/social/'
    const data = await this.get(url)
    return SocialModel.checkValue(data)
  }

  async getBanner () {
    const url = '/api/banner/show/'
    const data = await this.get(url)
    return BannerModel.checkValue(data)
  }

  async getMassMedia (params) {
    const url = 'api/media/list'
    const data = await this.get(url, { params })
    return MassMediaModel.checkValue(data)
  }
}

export default new CommonService()
