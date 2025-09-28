import Model, { arrayStrategy, stringStrategy } from '@phoenix-cg/model'

const image = new Model({
  id: stringStrategy,
  image: stringStrategy
})

const album = new Model({
  id: stringStrategy,
  title: stringStrategy,
  images: arrayStrategy.of(image)
})

export default new Model({
  album
}, 'ProgressAlbumModel')
