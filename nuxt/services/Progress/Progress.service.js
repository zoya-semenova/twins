import { Service } from '../Service.class'
import AlbumListModel from './Models/AlbumList.model'
import AlbumModel from './Models/AlbumModel'

class ProgressService extends Service {
  namespace = 'api/progress'

  async getProgressList () {
    const url = 'list'
    const data = await this.get(url)
    return AlbumListModel.checkValue(data)
  }

  async getProgressAlbum (params) {
    const url = 'show'
    const data = await this.get(url, { params })
    return AlbumModel.checkValue(data)
  }
}

export default new ProgressService()
