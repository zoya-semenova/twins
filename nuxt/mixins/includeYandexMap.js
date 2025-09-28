export const includeYandexMap = {
  data () {
    return {
      ymaps: null
    }
  },
  mounted () {
    if (!this.ymaps && window.ymaps) { // fix route back to page
      this.setYmaps(window.ymaps)
    } else {
      window.yandexMapLoaded = () => {
        this.setYmaps(window.ymaps)
      }
    }
    this.initObserver()
  },
  methods: {
    setYmaps (ymaps) {
      this.ymaps = ymaps
    },
    initObserver () {
      const observer = new IntersectionObserver(entries => {
        const entry = entries[0]
        if (entry.isIntersecting) {
          this.includeYandexMap()
          observer.unobserve(entry.target)
        }
      }, {
        rootMargin: '100px',
        threshold: 0
      })

      observer.observe(this.$el)
    },
    includeYandexMap () {
      const elementId = 'yandex-map-script'
      let scriptEl = document.getElementById(elementId)
      if (scriptEl) { return }

      scriptEl = document.createElement('script')
      scriptEl.setAttribute('id', elementId)
      scriptEl.setAttribute('src', 'https://api-maps.yandex.ru/2.1/?lang=ru_RU&onload=yandexMapLoaded')
      document.body.appendChild(scriptEl)
    }
  }
}
