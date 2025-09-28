import Model from '@phoenix-cg/model'
import { nullOr, stringStrategy } from '@phoenix-cg/model/strategies'

export const Streets = new Model({
  top: nullOr(stringStrategy),
  right: nullOr(stringStrategy),
  bottom: nullOr(stringStrategy),
  left: nullOr(stringStrategy)
})
