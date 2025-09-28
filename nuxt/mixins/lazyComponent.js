/*
  lazyComponent mixin: load component data by calling method defined in [lazyComponentMethod] when component appears in viewport
*/

export const lazyComponent = {
  data () {
    return {
      lazyComponentMethod: 'getData',
      lazyComponentNotIntersectingMehtod: 'resetData',
      lazyComponentObserverConfig: {
        rootMargin: '0px 0px 400px 0px',
        threshold: 0.2
      },
      useTimeout: true,
      disconnect: true
    }
  },
  methods: {
    clientMounted () {
      this.initObserver()
    },
    getData () {},
    initObserver () {
      const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            if (this.useTimeout) {
              setTimeout(() => {
                this[this.lazyComponentMethod]()
              }, 50)
            } else {
              this[this.lazyComponentMethod]()
            }
            this.disconnect && observer.disconnect()
          } else {
            this[this.lazyComponentNotIntersectingMehtod]()
          }
        })
      }, this.lazyComponentObserverConfig)
      observer.observe(this.$el)
    },
    resetData () {}
  }
}
