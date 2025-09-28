import Model, { arrayStrategy, numberStrategy, stringStrategy } from '@phoenix-cg/model'

const album = new Model({
  id: stringStrategy,
  title: stringStrategy,
  count: numberStrategy,
  image: stringStrategy
})

export default new Model({
  list: arrayStrategy.of(album)
}, 'ProgressAlbumListModel')
