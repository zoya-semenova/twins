import { easing } from 'popmotion'
const { cubicBezier } = easing

export const revealYUp = ({
  delay = 0,
  delayChildren = 0,
  staggerChildren = 0,
  duration = 2500,
  beforeChildren = false,
  afterChildren = false
}) => ({
  visible: {
    opacity: 1,
    translateY: 0,
    transition: {
      default: {
        ease: cubicBezier(0.5, 0, 0, 1),
        duration
      }
    },
    delay,
    delayChildren,
    staggerChildren,
    beforeChildren,
    afterChildren
  },
  hidden: {
    opacity: 0,
    translateY: 50
  }
})
