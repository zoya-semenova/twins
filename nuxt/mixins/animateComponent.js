import { lazyComponent } from './lazyComponent'
export const animateComponent = {
  props: {
    isAnimate: {
      type: Boolean,
      default: false
    }
  },
  mixins: [lazyComponent],
  data () {
    return {
      animate: false,
      lazyComponentMethod: 'handleAnimate',
      lazyComponentObserverConfig: {
        rootMargin: '0px 0px 0px 0px',
        threshold: 0.4
      }
    }
  },
  computed: {
    pose () {
      return this.animate ? 'visible' : 'hidden'
    }
  },
  methods: {
    clientCreated () {
      !this.isAnimate && this.handleAnimate()
    },
    handleAnimate () {
      this.animate = true
    }
  }
}
