import { easing } from 'popmotion'
const { cubicBezier } = easing

export const fadeIn = ({ delay = 0, duration = 2500, staggerChildren = 0, delayChildren = 0 }) => ({
  visible: {
    opacity: 1,
    transition: {
      default: {
        ease: cubicBezier(0.5, 0, 0, 1),
        duration
      }
    },
    delay,
    delayChildren,
    staggerChildren
  },
  hidden: {
    opacity: 0
  }
})
