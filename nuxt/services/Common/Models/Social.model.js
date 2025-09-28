import Model from '@phoenix-cg/model'
import * as strategies from '@phoenix-cg/model/strategies'

const social = new Model({
  id: strategies.stringStrategy,
  title: strategies.stringStrategy,
  link: strategies.stringStrategy,
  iconDark: strategies.stringStrategy,
  iconLight: strategies.stringStrategy
})

export default new Model({
  social: strategies.arrayStrategy.of(social)
}, 'SocialModel')
