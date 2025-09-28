import Model from '@phoenix-cg/model'
import * as strategies from '@phoenix-cg/model/strategies'

export default new Model({
  banner: new Model({
    _id: strategies.stringStrategy,
    text: strategies.stringStrategy,
    title: strategies.stringStrategy,
    subTitle: strategies.stringStrategy,
    btnTitle: strategies.stringStrategy,
    showBanner: strategies.booleanStrategy
  })
}, 'Banner')
